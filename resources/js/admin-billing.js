/**
 * ==========================================================================
 * QARVEXA Arena Hub — Form Paket Harga
 * --------------------------------------------------------------------------
 * Mengatur form "Tambah / Edit Paket Harga" di halaman Billing & Paket Rental.
 *
 * Pendekatan: satu form yang dipakai dua mode. Mode tambah mengirim POST ke
 * route store, mode edit mengisi @method('PUT') lalu mengirim ke route update.
 * Jadi tidak ada duplikasi markup antara kedua form. Pola ini sengaja sama
 * dengan admin-units.js supaya konsisten di seluruh halaman admin.
 *
 * Ditambah dua hal yang spesifik untuk harga:
 * 1. Nama paket dicadangkan otomatis dari jenis tarif + durasi selama admin
 *    belum mengetik nama sendiri.
 * 2. Pratinjau "hemat" dihitung di browser dari tarif per jam tipe konsol
 *    yang dipilih, supaya admin tidak perlu menyimpan dulu untuk melihat
 *    apakah paketnya memang lebih murah.
 * ==========================================================================
 */

const FORM = {
    form: '[data-plan-form]',
    method: '[data-plan-method]',
    title: '[data-plan-form-title]',
    subtitle: '[data-plan-form-subtitle]',
    submit: '[data-plan-submit]',
    submitLabel: '[data-plan-submit-label]',
    cancel: '[data-plan-form-cancel]',
    openButtons: '[data-plan-form-open]',
    editButtons: '[data-plan-edit]',

    fields: {
        console_type_id: 'console_type_id',
        name: 'name',
        billing_mode: 'billing_mode',
        duration_minutes: 'duration_minutes',
        price: 'price',
        description: 'description',
        is_active: 'is_active',
    },

    console: '[data-plan-console]',
    mode: '[data-plan-mode]',
    duration: '[data-plan-duration]',
    price: '[data-plan-price]',
    name: '[data-plan-name]',
    active: '[data-plan-active]',

    savingsWrap: '[data-plan-savings-wrap]',
    savingsLabel: '[data-plan-savings-label]',
    savingsValue: '[data-plan-savings-value]',
};

const config = window.QARVEXA_BILLING_DATA ?? {};
const hourlyRates = config.hourlyRates ?? {};
const labels = config.labels ?? {};

function applyTemplate(template, replacements) {
    return Object.entries(replacements).reduce(
        (result, [key, value]) => result.replaceAll(`:${key}`, value),
        template,
    );
}

/**
 * Bangun URL update dari template yang sudah dipasih Blade.
 */
function updateUrlFor(id) {
    return String(config.updateUrlTemplate ?? '').replace('__ID__', id);
}

/**
 * Nama paket cadangan saat mode atau durasi berubah, mis. "Paket 2 Jam".
 */
function suggestedName() {
    const mode = document.querySelector(FORM.mode)?.value;
    const minutes = Number(document.querySelector(FORM.duration)?.value ?? 0);

    if (!minutes) {
        return '';
    }

    const duration = minutes % 60 === 0
        ? `${Math.trunc(minutes / 60)} ${labels.hourUnit ?? 'Jam'}`
        : `${minutes} ${labels.minuteUnit ?? 'Menit'}`;

    return mode === 'package'
        ? `${labels.packagePrefix ?? 'Paket'} ${duration}`
        : `${labels.hourlyPrefix ?? 'Tarif per'} ${duration}`;
}

/**
 * Buang semua karakter non-angka dari input harga, jadi "28.000" dan
 * "28 000" sama-sama tersimpan sebagai 28000.
 */
function cleanPrice(value) {
    return String(value ?? '').replace(/\D/g, '');
}

/**
 * Tarif per jam milik tipe konsol yang sedang dipilih di form.
 */
function selectedHourlyRate() {
    const consoleTypeId = document.querySelector(FORM.console)?.value;

    return Number(hourlyRates[consoleTypeId] ?? 0) || null;
}

/**
 * Hitung pratinjau hemat paket. disembunyikan untuk tarif per jam, atau saat
 * paket ternyata lebih mahal dari dijemur per jam.
 */
function refreshSavings() {
    const wrap = document.querySelector(FORM.savingsWrap);

    if (!wrap) {
        return;
    }

    const hourly = selectedHourlyRate();
    const minutes = Number(document.querySelector(FORM.duration)?.value ?? 0);
    const price = Number(cleanPrice(document.querySelector(FORM.price)?.value)) || 0;

    const isPackage = document.querySelector(FORM.mode)?.value === 'package';
    const baseline = hourly && minutes ? hourly * Math.trunc(minutes / 60) : 0;
    const savings = baseline - price;

    if (!isPackage || !baseline || savings <= 0) {
        wrap.hidden = true;
        return;
    }

    const label = document.querySelector(FORM.savingsLabel);
    const value = document.querySelector(FORM.savingsValue);

    if (label) {
        label.textContent = applyTemplate(
            labels.savingsLabel ?? 'Lebih hemat Rp :amount dari tarif per jam',
            { amount: formatRupiah(savings) },
        );
    }

    if (value) {
        value.textContent = applyTemplate(
            labels.savingsPercent ?? 'Hemat :percent%',
            { percent: Math.round((savings / baseline) * 100) },
        );
    }

    wrap.hidden = false;
}

function formatRupiah(amount) {
    return String(Math.round(amount)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function form() {
    return document.querySelector(FORM.form);
}

function toggleCancelButton(show) {
    document.querySelector(FORM.cancel)?.classList.toggle('hidden', !show);
}

/**
 * Kembalikan form ke mode tambah (kondisi awal halaman).
 */
function resetToCreateMode() {
    const element = form();

    if (!element) {
        return;
    }

    element.action = config.storeUrl ?? element.action;
    element.reset();

    const method = element.querySelector(FORM.method);
    if (method) {
        method.value = '';
    }

    const title = element.querySelector(FORM.title);
    if (title) {
        title.textContent = labels.createTitle ?? 'Tambah Paket Harga';
    }

    const subtitle = element.querySelector(FORM.subtitle);
    if (subtitle) {
        subtitle.textContent = labels.createSubtitle ?? 'Berlaku untuk semua unit bertipe konsol yang dipilih';
    }

    const submitLabel = element.querySelector(FORM.submitLabel);
    if (submitLabel) {
        submitLabel.textContent = labels.createSubmit ?? 'Simpan Paket';
    }

    const active = element.querySelector(FORM.active);
    if (active) {
        active.checked = true;
    }

    toggleCancelButton(false);
    refreshSavings();
}

/**
 * Mode edit: isi field dari data paket, arahkan action ke route update.
 */
function fillEditMode(plan) {
    const element = form();

    if (!element || !plan) {
        return;
    }

    element.action = updateUrlFor(plan.id);

    const method = element.querySelector(FORM.method);
    if (method) {
        method.value = 'PUT';
    }

    Object.entries(FORM.fields).forEach(([key, selector]) => {
        const field = element.querySelector(`[name="${selector}"]`);

        if (!field) {
            return;
        }

        if (field.type === 'checkbox') {
            field.checked = Boolean(plan[key]);
        } else {
            field.value = plan[key] ?? '';
        }
    });

    const title = element.querySelector(FORM.title);
    if (title) {
        title.textContent = applyTemplate(labels.editTitle ?? 'Edit :name', { name: plan.name });
    }

    const subtitle = element.querySelector(FORM.subtitle);
    if (subtitle) {
        subtitle.textContent = labels.editSubtitle ?? 'Perubahan langsung berlaku untuk semua unit tipe ini';
    }

    const submitLabel = element.querySelector(FORM.submitLabel);
    if (submitLabel) {
        submitLabel.textContent = labels.editSubmit ?? 'Simpan Perubahan';
    }

    toggleCancelButton(true);
    refreshSavings();
    element.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function init() {
    const element = form();

    if (!element) {
        return;
    }

    document.querySelectorAll(FORM.openButtons).forEach((button) => {
        button.addEventListener('click', () => {
            resetToCreateMode();
            element.scrollIntoView({ behavior: 'smooth', block: 'center' });
            element.querySelector('[name="console_type_id"]')?.focus();
        });
    });

    document.querySelectorAll(FORM.editButtons).forEach((button) => {
        button.addEventListener('click', () => {
            try {
                fillEditMode(JSON.parse(button.dataset.plan));
            } catch {
                resetToCreateMode();
            }
        });
    });

    element.querySelector(FORM.cancel)?.addEventListener('click', resetToCreateMode);

    /*
     * Nama paket mengikuti mode & durasi selama field-nya belum disentuh admin,
     * supaya isian tidak terbaca "Paket 60 Menit" untuk tarif per jam.
     */
    const nameField = element.querySelector(FORM.name);
    let nameTouched = nameField ? nameField.value.trim().length > 0 : false;

    nameField?.addEventListener('input', () => {
        nameTouched = nameField.value.trim().length > 0;
    });

    [FORM.mode, FORM.duration].forEach((selector) => {
        element.querySelector(selector)?.addEventListener('input', () => {
            if (!nameTouched && nameField) {
                nameField.value = suggestedName();
            }

            refreshSavings();
        });
    });

    element.querySelector(FORM.console)?.addEventListener('change', refreshSavings);

    /* Harga dibersihkan saat admin selesai mengetik, bukan tiap ketikan,
       supaya angka yang tampil tetap enak dibaca. */
    element.querySelector(FORM.price)?.addEventListener('blur', (event) => {
        event.target.value = cleanPrice(event.target.value);
        refreshSavings();
    });

    element.querySelector(FORM.price)?.addEventListener('input', refreshSavings);

    refreshSavings();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}