import './bootstrap';
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.store('deleteModal', {
        open: false,
        title: 'Delete Item',
        message: '',
        action: '',
        openModal(title, message, action) {
            this.title = title;
            this.message = message;
            this.action = action;
            this.open = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.open = false;
            document.body.style.overflow = '';
        },
    });
});

window.Alpine = Alpine;
Alpine.start();

function applyTheme() {
    const theme = document.documentElement.dataset.theme;
    if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
}

async function loadCharts() {
    if (window.Chart) {
        return window.Chart;
    }

    const { default: Chart } = await import('chart.js/auto');
    window.Chart = Chart;

    return Chart;
}

document.addEventListener('DOMContentLoaded', () => {
    applyTheme();

    if (document.querySelector('[data-charts]')) {
        loadCharts().then(() => {
            document.dispatchEvent(new Event('charts:ready'));
        });
    }
});

window.initChartsWhenReady = (callback) => {
    if (window.Chart) {
        callback();
        return;
    }

    document.addEventListener('charts:ready', callback, { once: true });
};
