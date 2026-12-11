import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


const bookingForm = document.querySelector('.request-form');
if (bookingForm) {
    const { date, total_pax: pax } = bookingForm.elements;
    const times = [...bookingForm.querySelectorAll('input[name="time"]')];
    const pad = n => String(n).padStart(2, '0');
    const iso = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;
    const jakartaNow = () => new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));

    // Grey out hours that have already passed when today is picked.
    const markPastTimes = () => {
        const now = jakartaNow();
        const today = iso(now.getFullYear(), now.getMonth(), now.getDate());
        const current = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
        for (const input of times) {
            input.disabled = date.value === today && input.value <= current;
            if (input.disabled) input.checked = false;
        }
    };

    // Custom calendar popover.
    const trigger = bookingForm.querySelector('.date-trigger');
    const text = bookingForm.querySelector('.date-text');
    const cal = bookingForm.querySelector('.cal');
    const grid = cal.querySelector('.cal-grid');
    const title = cal.querySelector('.cal-title');
    const min = date.dataset.min;
    let view = new Date((date.value || min) + 'T12:00:00');
    view.setDate(1);

    const render = () => {
        const y = view.getFullYear(), m = view.getMonth();
        title.textContent = view.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        cal.querySelector('[data-month="-1"]').disabled = iso(y, m, 1) <= min.slice(0, 8) + '01';
        const blanks = (new Date(y, m, 1).getDay() + 6) % 7;
        const days = new Date(y, m + 1, 0).getDate();
        grid.replaceChildren(...Array.from({ length: blanks }, () => document.createElement('span')));
        for (let d = 1; d <= days; d++) {
            const value = iso(y, m, d);
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = d;
            button.dataset.date = value;
            button.disabled = value < min;
            if (value === min) button.classList.add('is-today');
            if (value === date.value) button.setAttribute('aria-pressed', 'true');
            grid.append(button);
        }
    };
    const setText = () => {
        text.textContent = date.value
            ? new Date(date.value + 'T12:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
            : 'Pilih tanggal';
        trigger.classList.toggle('has-value', Boolean(date.value));
    };
    const open = () => { render(); cal.hidden = false; trigger.setAttribute('aria-expanded', 'true'); };
    const close = () => { cal.hidden = true; trigger.setAttribute('aria-expanded', 'false'); };

    trigger.addEventListener('click', () => (cal.hidden ? open() : close()));
    cal.querySelectorAll('[data-month]').forEach(button => button.addEventListener('click', () => {
        view.setMonth(view.getMonth() + Number(button.dataset.month));
        render();
    }));
    grid.addEventListener('click', event => {
        const day = event.target.closest('button[data-date]');
        if (!day || day.disabled) return;
        date.value = day.dataset.date;
        setText();
        markPastTimes();
        close();
        trigger.focus();
    });
    document.addEventListener('click', event => {
        if (!cal.hidden && !event.target.closest('.date-field')) close();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !cal.hidden) { close(); trigger.focus(); }
    });

    bookingForm.addEventListener('submit', event => {
        if (date.value) return;
        event.preventDefault();
        trigger.scrollIntoView({ behavior: 'smooth', block: 'center' });
        open();
    });

    bookingForm.querySelectorAll('[data-step]').forEach(button => button.addEventListener('click', () => {
        pax.value = Math.min(100, Math.max(1, (Number(pax.value) || 1) + Number(button.dataset.step)));
    }));

    setText();
    markPastTimes();
}
