/**
 * ==========================================================================
 * QARVEXA Arena Hub — Admin Dashboard
 * --------------------------------------------------------------------------
 * Semua interaksi ringan pada konsol operasional:
 *   1. Buka / tutup sidebar pada layar kecil
 *   2. Filter kartu stasiun berdasarkan tipe unit
 *   3. Ganti shift operasional (Siang / Malam)
 *   4. Hitung mundur durasi bermain + sinkronkan progress bar
 *   5. Jam lokal pada header
 *
 * Seluruh atribut pengelolaan per-element memakai prefix "data-" agar view
 * Blade tetap bersih dan tidak perlu menyuntikkan UUID atau ID hard-coded.
 * ==========================================================================
 */

const SELECTORS = {
    sidebar: '[data-sidebar]',
    sidebarToggle: '[data-sidebar-toggle]',
    sidebarScrim: '[data-sidebar-scrim]',
    shiftButtons: '[data-shift]',
    shiftLabel: '[data-shift-label]',
    filters: '[data-station-filter]',
    stations: '[data-station]',
    clock: '[data-clock]',
};

/* --------------------------------------------------------------------------
 * Sidebar (mobile)
 * -------------------------------------------------------------------------- */
function setSidebar(open) {
    const sidebar = document.querySelector(SELECTORS.sidebar);
    const scrim = document.querySelector(SELECTORS.sidebarScrim);

    if (!sidebar) {
        return;
    }

    sidebar.classList.toggle('is-open', open);
    document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);

    if (scrim) {
        scrim.classList.toggle('hidden', !open);
    }
}

function initSidebar() {
    document.querySelectorAll(SELECTORS.sidebarToggle).forEach((button) => {
        button.addEventListener('click', () => {
            const sidebar = document.querySelector(SELECTORS.sidebar);

            setSidebar(!sidebar?.classList.contains('is-open'));
        });
    });

    /* Geser sidebar dengan swipe horizontal (mobile). */
    let startX = 0;
    let startY = 0;
    let tracking = false;

    document.addEventListener('touchstart', (event) => {
        if (window.innerWidth >= 1024) {
            return;
        }

        const touch = event.touches[0];

        startX = touch.clientX;
        startY = touch.clientY;
        tracking = true;
    }, { passive: true });

    document.addEventListener('touchend', (event) => {
        if (!tracking || window.innerWidth >= 1024) {
            tracking = false;

            return;
        }

        tracking = false;

        const sidebar = document.querySelector(SELECTORS.sidebar);
        const deltaX = event.changedTouches[0].clientX - startX;
        const deltaY = Math.abs(event.changedTouches[0].clientY - startY);

        /* Abaikan gerakan vertikal (scroll halaman). */
        if (Math.abs(deltaX) < 60 || deltaY > Math.abs(deltaX)) {
            return;
        }

        const isOpen = sidebar?.classList.contains('is-open');

        /* Swipe ke kiri menutup, swipe ke kanan membuka dari tepi. */
        setSidebar(deltaX > 0 ? !isOpen && startX < 40 : false);
    }, { passive: true });

    document.querySelector(SELECTORS.sidebarScrim)?.addEventListener('click', () => setSidebar(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setSidebar(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            setSidebar(false);
        }
    });
}

/* --------------------------------------------------------------------------
 * Filter stasiun
 * -------------------------------------------------------------------------- */
function initStationFilter() {
    const buttons = [...document.querySelectorAll(SELECTORS.filters)];
    const stations = [...document.querySelectorAll(SELECTORS.stations)];

    if (buttons.length === 0 || stations.length === 0) {
        return;
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const wanted = button.dataset.stationFilter;

            buttons.forEach((item) => item.classList.toggle('filter-chip--active', item === button));

            stations.forEach((station) => {
                const group = station.dataset.group ?? 'all';
                station.hidden = wanted !== 'all' && group !== wanted;
            });
        });
    });
}

/* --------------------------------------------------------------------------
 * Shift operasional
 * -------------------------------------------------------------------------- */
function initShiftSwitcher() {
    const buttons = [...document.querySelectorAll(SELECTORS.shiftButtons)];
    const label = document.querySelector(SELECTORS.shiftLabel);

    if (buttons.length === 0) {
        return;
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            buttons.forEach((item) => item.classList.toggle('shift-chip--active', item === button));

            if (label && button.dataset.shiftLabel) {
                label.textContent = button.dataset.shiftLabel;
            }
        });
    });
}

/* --------------------------------------------------------------------------
 * Timer Treatment
 * -------------------------------------------------------------------------- */
const pad = (value) => String(value).padStart(2, '0');

function formatDuration(totalSeconds) {
    const total = Math.max(0, Math.floor(Number(totalSeconds) || 0));
    const hours = Math.floor(total / 3600);
    const minutes = Math.floor((total % 3600) / 60);
    const seconds = total % 60;

    return `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
}

function initCountdown() {
    const timers = [...document.querySelectorAll('[data-countdown]')];

    if (timers.length === 0) {
        return;
    }

    const tickers = timers.map((timer) => {
        const remaining = Math.max(0, Math.floor(Number(timer.dataset.seconds ?? 0) || 0));

        return {
            element: timer,
            bar: document.querySelector(`[data-progress-for="${timer.dataset.countdown}"]`),
            /* Total durasi asli dari server, bukan sisa waktu. Kalau sisa waktu
               yang dipakai jadi pembagi, bar akan mulai dari 0% dan naik ke
               100% — arahnya terbalik. */
            total: Math.max(1, Math.floor(Number(timer.dataset.total ?? remaining) || remaining)),
            remaining,
        };
    });

    window.setInterval(() => {
        tickers.forEach((ticker) => {
            if (ticker.remaining <= 0) {
                return;
            }

            ticker.remaining -= 1;

            ticker.element.textContent = formatDuration(ticker.remaining);

            if (ticker.bar) {
                ticker.bar.style.width = `${Math.max((ticker.remaining / ticker.total) * 100, 0)}%`;
            }

            if (ticker.remaining === 0) {
                ticker.element.textContent = '00:00:00';
            }
        });
    }, 1000);
}

/* --------------------------------------------------------------------------
 * Jam header
 * -------------------------------------------------------------------------- */
function initClock() {
    const clock = document.querySelector(SELECTORS.clock);

    if (!clock) {
        return;
    }

    const host = clock.closest('[data-admin-clock]') || clock;
    const localeTag = host.dataset.locale === 'en' ? 'en-US' : 'id-ID';
    const timeZone = host.dataset.timezone || 'Asia/Jakarta';
    const timeZoneLabel = host.dataset.timezoneLabel || 'WIB';
    const hour12 = host.dataset.timeFormat === '12';

    const formatter = new Intl.DateTimeFormat(localeTag, {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12,
        timeZone,
    });

    const render = () => {
        clock.textContent = `${formatter.format(new Date())} ${timeZoneLabel}`;
    };

    render();
    window.setInterval(render, 1000);
}

/* --------------------------------------------------------------------------
 * Pratinjau tema (halaman Pengaturan Sistem)
 * -------------------------------------------------------------------------- */
function initThemePreview() {
    const select = document.querySelector('[data-theme-select]');

    if (! select) {
        return;
    }

    const applyTheme = () => {
        const root = document.documentElement;
        const value = select.value;

        ['theme-light', 'theme-dark', 'theme-sky', 'theme-sunset', 'theme-mint']
            .forEach((name) => root.classList.remove(name));

        if (value === 'dark') {
            root.classList.add('theme-dark');
        } else {
            root.classList.add('theme-light', `theme-${value}`);
        }
    };

    select.addEventListener('change', applyTheme);
}

/* --------------------------------------------------------------------------
 * Init
 * -------------------------------------------------------------------------- */
function init() {
    initSidebar();
    initStationFilter();
    initShiftSwitcher();
    initCountdown();
    initClock();
    initThemePreview();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
