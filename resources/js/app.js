import Chart from 'chart.js/auto';

window.Chart = Chart;

function initializeAutoDismissToasts() {
    document.querySelectorAll('[data-auto-dismiss]').forEach((toast) => {
        if (toast.dataset.autoDismissInitialized) {
            return;
        }

        const dismissButton = toast.querySelector('[data-toast-dismiss]');
        const delay = Number(toast.dataset.autoDismiss);

        if (!dismissButton || !Number.isFinite(delay) || delay <= 0) {
            return;
        }

        toast.dataset.autoDismissInitialized = 'true';
        window.setTimeout(() => dismissButton.click(), delay);
    });
}

document.addEventListener('DOMContentLoaded', initializeAutoDismissToasts);
document.addEventListener('livewire:navigated', initializeAutoDismissToasts);

document.addEventListener('click', (event) => {
    if (event.target instanceof Element && event.target.closest('[data-print]')) {
        window.print();
    }
});

