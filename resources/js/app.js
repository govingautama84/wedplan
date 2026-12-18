import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });

    // Auto-hide toast notifications
    const toast = document.getElementById('wedplan-toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 350);
        }, 4500);
    }
});

window.openModal = (id) => {
    const el = document.getElementById(id);
    if (el) {
        el.classList.remove('hidden');
        el.classList.add('flex');
        createIcons({ icons });
    }
};

window.closeModal = (id) => {
    const el = document.getElementById(id);
    if (el) {
        el.classList.add('hidden');
        el.classList.remove('flex');
    }
};

window.toggleSidebar = () => {
    const sidebar = document.getElementById('wedplan-sidebar');
    const backdrop = document.getElementById('wedplan-sidebar-backdrop');
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
};
