import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


document.querySelector('.package-switch [aria-current]')?.scrollIntoView({ inline: 'center', block: 'nearest' });

const bookingForm = document.querySelector('.request-form');
if (bookingForm) {
    const date = bookingForm.elements.date;
    const pax = bookingForm.elements.total_pax;
    const times = [...bookingForm.querySelectorAll('input[name="time"]')];
    const strip = bookingForm.querySelector('.date-strip');
    const monthTabs = bookingForm.querySelector('.month-tabs');
    const picker = bookingForm.querySelector('.date-picker');
    const summary = bookingForm.querySelector('.booking-summary');
    const error = bookingForm.querySelector('.booking-error');
    const pad = n => String(n).padStart(2, '0');
    const iso = d => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    const jakartaNow = () => new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
    const fmt = (d, o) => d.toLocaleDateString('id-ID', o);

    // Date strip: the next year, swipeable, with month tabs to jump ahead.
    const start = new Date(date.dataset.min + 'T12:00:00');
    for (let i = 0; i < 365; i++) {
        const d = new Date(start);
        d.setDate(start.getDate() + i);
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'date-chip';
        button.dataset.date = iso(d);
        button.setAttribute('role', 'radio');
        button.setAttribute('aria-label', fmt(d, { dateStyle: 'full' }));
        button.innerHTML = `<small>${i === 0 ? 'Hari ini' : i === 1 ? 'Besok' : fmt(d, { weekday: 'short' })}</small><strong>${d.getDate()}</strong><small>${fmt(d, { month: 'short' })}</small>`;
        if (d.getDay() === 0 || d.getDay() === 6) button.classList.add('is-weekend');
        strip.append(button);
    }
    const chips = [...strip.children];
    const months = [...new Set(chips.map(chip => chip.dataset.date.slice(0, 7)))];
    months.forEach((month, index) => {
        const tab = document.createElement('button');
        tab.type = 'button';
        tab.dataset.month = month;
        const d = new Date(month + '-01T12:00:00');
        tab.textContent = fmt(d, { month: 'short' }) + (index && month.endsWith('-01') ? ' ' + String(d.getFullYear()).slice(2) : '');
        tab.addEventListener('click', () => {
            const first = chips.find(chip => chip.dataset.date.startsWith(month));
            strip.scrollTo({ left: first.offsetLeft - strip.offsetLeft - (strip.clientWidth > 500 ? 0 : 16), behavior: 'smooth' });
        });
        monthTabs.append(tab);
    });
    const tabs = [...monthTabs.children];
    const updateMonth = () => {
        const first = chips.find(chip => chip.offsetLeft - strip.offsetLeft + chip.offsetWidth > strip.scrollLeft + 24) || chips[0];
        const month = first.dataset.date.slice(0, 7);
        tabs.forEach(tab => {
            const active = tab.dataset.month === month;
            if (active && tab.getAttribute('aria-current') !== 'true') tab.scrollIntoView({ inline: 'nearest', block: 'nearest' });
            tab.setAttribute('aria-current', String(active));
        });
    };
    const selectDate = value => {
        const chip = chips.find(c => c.dataset.date === value);
        if (!chip) return;
        date.value = value;
        refresh();
        strip.scrollTo({ left: chip.offsetLeft - strip.offsetLeft - strip.clientWidth / 2 + chip.offsetWidth / 2, behavior: 'smooth' });
    };
    picker.addEventListener('change', () => selectDate(picker.value));
    picker.max = chips.at(-1).dataset.date;
    picker.closest('label').addEventListener('click', event => {
        if (event.target === picker) return;
        event.preventDefault();
        try { picker.showPicker(); } catch { picker.focus(); picker.click(); }
    });
    // Let a regular mouse wheel move the strip sideways on desktop.
    strip.addEventListener('wheel', event => {
        if (Math.abs(event.deltaY) <= Math.abs(event.deltaX)) return;
        const max = strip.scrollWidth - strip.clientWidth;
        if ((event.deltaY < 0 && strip.scrollLeft <= 0) || (event.deltaY > 0 && strip.scrollLeft >= max)) return;
        event.preventDefault();
        strip.scrollLeft += event.deltaY;
    }, { passive: false });
    strip.addEventListener('scroll', () => requestAnimationFrame(updateMonth), { passive: true });
    strip.addEventListener('click', event => {
        const chip = event.target.closest('.date-chip');
        if (!chip) return;
        selectDate(chip.dataset.date);
    });

    const refresh = () => {
        const now = jakartaNow();
        const current = pad(now.getHours()) + ':' + pad(now.getMinutes());
        for (const input of times) {
            input.disabled = date.value === iso(now) && input.value <= current;
            if (input.disabled) input.checked = false;
        }
        chips.forEach(chip => chip.setAttribute('aria-checked', String(chip.dataset.date === date.value)));
        const time = times.find(input => input.checked)?.value;
        const day = date.value && fmt(new Date(date.value + 'T12:00:00'), { weekday: 'long', day: 'numeric', month: 'long' });
        summary.textContent = day && time ? `${day} · ${time} WIB` : day ? `${day} · tinggal pilih jam` : 'Pilih tanggal & jam dulu ya';
        summary.classList.toggle('is-ready', Boolean(day && time));
        const name = bookingForm.elements.customer_name.value.trim().length > 1;
        const phone = bookingForm.elements.customer_phone.value.replace(/\D/g, '').length >= 8;
        const done = { date: Boolean(day), time: Boolean(time), contact: name && phone };
        bookingForm.querySelectorAll('[data-step-for]').forEach(section => section.classList.toggle('is-done', done[section.dataset.stepFor]));
        if (Object.values(done).every(Boolean)) error.hidden = true;
        return done;
    };

    times.forEach(input => input.addEventListener('change', () => {
        refresh();
        if (window.matchMedia('(max-width: 720px)').matches) {
            bookingForm.querySelector('[data-step-for="contact"]').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }));
    bookingForm.addEventListener('input', refresh);

    bookingForm.querySelectorAll('[data-step]').forEach(button => button.addEventListener('click', () => {
        pax.value = Math.min(100, Math.max(1, (Number(pax.value) || 1) + Number(button.dataset.step)));
    }));

    bookingForm.addEventListener('submit', event => {
        const done = refresh();
        const missing = ['date', 'time'].find(step => !done[step]);
        if (!missing) return;
        event.preventDefault();
        error.textContent = missing === 'date' ? 'Pilih tanggal foto dulu ya.' : 'Pilih jam foto dulu ya.';
        error.hidden = false;
        const section = bookingForm.querySelector(`[data-step-for="${missing}"]`);
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        section.classList.remove('needs-attention');
        void section.offsetWidth;
        section.classList.add('needs-attention');
    });

    refresh();
    strip.querySelector('[aria-checked="true"]')?.scrollIntoView({ inline: 'center', block: 'nearest' });
    updateMonth();
}
