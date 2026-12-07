/**
 * ==========================================================================
 * QARVEXA Arena Hub — Form Unit PS
 * --------------------------------------------------------------------------
 * Mengatur form "Tambah / Edit Unit" di halaman Kelola Stasiun & Unit PS.
 *
 * Pendekatan: satu form yang dipakai dua mode. Mode tambah mengirim POST ke
 * route store, mode edit menyembunyikan @method('PUT') lalu mengirim ke route
 * update. Jadi tidak ada duplikasi markup antara kedua form.
 *
 * Dipisah dari admin-dashboard.js supaya script dashboard tetap ringan.
 * ==========================================================================
 */

const FORM = {
    form: '[data-unit-form]',
    method: '[data-unit-method]',
    title: '[data-unit-form-title]',
    subtitle: '[data-unit-form-subtitle]',
    submit: '[data-unit-submit]',
    submitLabel: '[data-unit-submit-label]',
    cancel: '[data-unit-form-cancel]',
    openButtons: '[data-unit-form-open]',
    editButtons: '[data-unit-edit]',

    fields: {
        station_code: 'station_code',
        seat_label: 'seat_label',
        console_type_id: 'console_type_id',
        display_id: 'display_id',
        status: 'status',
        notes: 'notes',
        is_private: 'is_private',
    },
};

const config = window.QARVEXA_FORM_DATA ?? {};
const labels = config.labels ?? {};

/**
 * Kembalikan form ke mode tambah (kondisi awal halaman).
 */
function resetToCreateMode() {
    const form = document.querySelector(FORM.form);

    if (!form) {
        return;
    }

    form.action = config.storeUrl ?? form.action;
    form.reset();

    const method = form.querySelector(FORM.method);
    if (method) {
        method.value = '';
    }

    const title = form.querySelector(FORM.title);
    if (title) {
        title.textContent = labels.createTitle ?? 'Tambah Unit PS';
    }

    const subtitle = form.querySelector(FORM.subtitle);
    if (subtitle) {
        subtitle.textContent = labels.createSubtitle ?? 'Unit baru langsung aktif di dashboard operasional';
    }

    const submitLabel = form.querySelector(FORM.submitLabel);
    if (submitLabel) {
        submitLabel.textContent = labels.createSubmit ?? 'Simpan Unit';
    }

    form.querySelector('[name="is_private"][type="checkbox"]').checked = true;

    toggleCancelButton(false);
}

/**
 * Mode edit: isi field dari data unit, arahkan action ke route update.
 */
function fillEditMode(unit) {
    const form = document.querySelector(FORM.form);

    if (!form || !unit) {
        return;
    }

    form.action = `${config.updateUrl}/${unit.id}`;

    const method = form.querySelector(FORM.method);
    if (method) {
        method.value = 'PUT';
    }

    Object.entries(FORM.fields).forEach(([key, selector]) => {
        const field = form.querySelector(`[name="${selector}"]`);

        if (!field) {
            return;
        }

        if (field.type === 'checkbox') {
            field.checked = Boolean(unit[key]);
        } else {
            field.value = unit[key] ?? '';
        }
    });

    const title = form.querySelector(FORM.title);
    if (title) {
        title.textContent = `${labels.editPrefix ?? 'Edit Unit'} ${unit.station_code}`;
    }

    const subtitle = form.querySelector(FORM.subtitle);
    if (subtitle) {
        subtitle.textContent = labels.editSubtitle ?? 'Perubahan langsung berlaku di dashboard';
    }

    const submitLabel = form.querySelector(FORM.submitLabel);
    if (submitLabel) {
        submitLabel.textContent = labels.editSubmit ?? 'Simpan Perubahan';
    }

    toggleCancelButton(true);
    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function toggleCancelButton(show) {
    const cancel = document.querySelector(FORM.cancel);

    if (cancel) {
        cancel.classList.toggle('hidden', !show);
    }
}

function init() {
    const form = document.querySelector(FORM.form);

    if (!form) {
        return;
    }

    document.querySelectorAll(FORM.openButtons).forEach((button) => {
        button.addEventListener('click', () => {
            resetToCreateMode();
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            form.querySelector('[name="station_code"]')?.focus();
        });
    });

    document.querySelectorAll(FORM.editButtons).forEach((button) => {
        button.addEventListener('click', () => {
            try {
                fillEditMode(JSON.parse(button.dataset.unit));
            } catch {
                resetToCreateMode();
            }
        });
    });

    form.querySelector(FORM.cancel)?.addEventListener('click', resetToCreateMode);

    /* Normalisasi kode unit saat admin selesai mengetik, supaya "-01" lowercase
       tetap tersimpan kapital sesuai aturan validasi. */
    form.querySelector('[name="station_code"]')?.addEventListener('blur', (event) => {
        event.target.value = event.target.value.toUpperCase().trim();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
