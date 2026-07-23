// Theme preference: 'system' (default) | 'light' | 'dark'.
// The initial state is applied by an inline script in <head> to avoid a flash;
// this wires up the cycle button and keeps 'system' in sync with the OS.
const STORAGE_KEY = 'avtmx-theme';
const ORDER = ['system', 'light', 'dark'];
const LABEL = { system: 'Sistema', light: 'Claro', dark: 'Oscuro' };
const mql = window.matchMedia('(prefers-color-scheme: dark)');

function storedPref() {
    const v = localStorage.getItem(STORAGE_KEY);
    return ORDER.includes(v) ? v : 'system';
}

function resolve(pref) {
    if (pref === 'system') return mql.matches ? 'dark' : 'light';
    return pref;
}

export function applyPref(pref) {
    const theme = resolve(pref);
    const root = document.documentElement;
    root.classList.toggle('dark', theme === 'dark');
    root.classList.toggle('light', theme === 'light');
    root.dataset.theme = theme; // resolved (light|dark)
    root.dataset.themePref = pref; // preference (system|light|dark)
}

function updateButtons() {
    const pref = storedPref();
    const label = `Tema: ${LABEL[pref]} (clic para cambiar)`;
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.setAttribute('aria-label', label);
        btn.setAttribute('title', label);
    });
}

export function initTheme() {
    applyPref(storedPref());

    // Follow the OS live while the preference is 'system'.
    mql.addEventListener('change', () => {
        if (storedPref() === 'system') applyPref('system');
    });

    document.addEventListener('DOMContentLoaded', () => {
        updateButtons();
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const next = ORDER[(ORDER.indexOf(storedPref()) + 1) % ORDER.length];
                localStorage.setItem(STORAGE_KEY, next);
                applyPref(next);
                updateButtons();
            });
        });
    });
}
