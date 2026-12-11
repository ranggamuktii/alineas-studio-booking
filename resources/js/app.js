import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


const bookingForm = document.querySelector('.request-form');
if (bookingForm) {
    const { date, total_pax: pax } = bookingForm.elements;
    const times = [...bookingForm.querySelectorAll('input[name="time"]')];

    // Grey out hours that have already passed when today is picked.
    const markPastTimes = () => {
        const now = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
        const pad = n => String(n).padStart(2, '0');
        const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
        const current = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
        for (const input of times) {
            input.disabled = date.value === today && input.value <= current;
            if (input.disabled) input.checked = false;
        }
    };
    date.addEventListener('change', markPastTimes);
    markPastTimes();

    bookingForm.querySelectorAll('[data-step]').forEach(button => button.addEventListener('click', () => {
        pax.value = Math.min(100, Math.max(1, (Number(pax.value) || 1) + Number(button.dataset.step)));
    }));
}
