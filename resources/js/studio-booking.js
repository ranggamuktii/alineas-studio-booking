const pad = value => String(value).padStart(2, '0');
const rupiah = new Intl.NumberFormat('id-ID');
const monthNames = Array.from({ length: 12 }, (_, i) =>
    new Date(2000, i, 1).toLocaleDateString('id-ID', { month: 'long' })
);

const readJson = async url => {
    const response = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!response.ok) throw new Error('Jadwal belum dapat dimuat.');
    return response.json();
};

export default function studioBooking(options) {
    const initialDate = options.previousDate >= options.today ? options.previousDate : options.today;
    const [year, month] = initialDate.split('-').map(Number);

    return {
        monthNames, year, month: month - 1, pax: options.pax,
        date: '', time: '', slots: [], locks: [], calendarStatus: {},
        loading: false, busy: false, submitting: false, problem: '',
        sessionId: options.sessionId, timer: null, slotsRequest: 0,

        init() {
            this.loadCalendar();
            if (options.previousDate === initialDate) this.selectDate(Number(initialDate.slice(8)));
            this.onSlotChange = event => {
                if (event.date === this.date) this.loadSlots();
                if (event.date?.startsWith(this.monthKey)) this.loadCalendar();
            };
            this.channel = window.Echo?.channel('alineas.calendar');
            for (const event of ['.SlotLocked', '.SlotUnlocked', '.BookingPaid']) {
                this.channel?.listen(event, this.onSlotChange);
            }
        },
        destroy() {
            clearTimeout(this.timer);
            for (const event of ['.SlotLocked', '.SlotUnlocked', '.BookingPaid']) {
                this.channel?.stopListening(event, this.onSlotChange);
            }
        },
        get monthKey() { return this.year + '-' + pad(this.month + 1); },
        get atFirstMonth() { return this.monthKey <= options.today.slice(0, 7); },
        get daysInMonth() { return new Date(this.year, this.month + 1, 0).getDate(); },
        get blankDays() { return (new Date(this.year, this.month, 1).getDay() + 6) % 7; },
        get summaryDate() {
            return this.date && new Date(this.date + 'T12:00:00').toLocaleDateString('id-ID', { dateStyle: 'long' });
        },
        get price() {
            return 'Rp ' + rupiah.format(options.base + Math.max(0, this.pax - options.included) * options.extra);
        },
        isPastDate(day) { return this.monthKey + '-' + pad(day) < options.today; },
        isToday(day) { return this.monthKey + '-' + pad(day) === options.today; },
        isSelected(day) { return this.monthKey + '-' + pad(day) === this.date; },
        changeMonth(delta) {
            const next = new Date(this.year, this.month + delta, 1);
            this.year = next.getFullYear();
            this.month = next.getMonth();
            this.calendarStatus = {};
            this.loadCalendar();
        },
        async loadCalendar() {
            const key = this.monthKey;
            try {
                const data = await readJson(options.calendarUrl + '?' + new URLSearchParams({ year: this.year, month: this.month }));
                if (key === this.monthKey) this.calendarStatus = data;
            } catch {
                // Daily availability can still be checked by selecting a date.
            }
        },
        async selectDate(day) {
            if (this.busy) return;
            const next = this.monthKey + '-' + pad(day);
            if (this.date !== next && this.time) {
                this.busy = true;
                try {
                    await this.post(options.unlockUrl, { session_id: this.sessionId });
                } catch {
                    this.problem = 'Pilihan jam belum bisa dilepas. Silakan coba lagi.';
                    return;
                } finally { this.busy = false; }
            }
            if (this.date !== next) {
                this.time = '';
                clearTimeout(this.timer);
            }
            this.date = next;
            this.slots = [];
            this.loadSlots();
        },
        async loadSlots() {
            const request = ++this.slotsRequest;
            this.loading = true;
            const query = '?' + new URLSearchParams({ date: this.date });
            try {
                const [slots, locks] = await Promise.all([
                    readJson(options.slotsUrl + query), readJson(options.locksUrl + query)
                ]);
                if (request !== this.slotsRequest) return;
                this.slots = slots;
                this.locks = locks.filter(lock => lock.session_id !== this.sessionId);
                this.problem = '';
                if (this.time && (!slots.some(slot => slot.time === this.time && slot.is_available) || this.heldByOther(this.time))) {
                    this.time = '';
                    this.problem = 'Jam ini sudah diambil. Silakan pilih jam lain.';
                }
            } catch {
                if (request === this.slotsRequest) {
                    this.slots = [];
                    this.time = '';
                    this.problem = 'Jadwal belum dapat dimuat. Periksa koneksi lalu coba lagi.';
                }
            } finally {
                if (request === this.slotsRequest) this.loading = false;
            }
        },
        heldByOther(time) {
            const minutes = value => Number(value.slice(0, 2)) * 60 + Number(value.slice(3, 5));
            const start = minutes(time);
            return this.locks.some(lock => minutes(lock.time) < start + options.duration && minutes(lock.time) + 30 > start);
        },
        async post(url, body) {
            const response = await fetch(url, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.$root.elements._token.value },
                body: JSON.stringify(body)
            });
            if (!response.ok) throw new Error(response.status === 409 ? 'Jam ini baru dipilih pemesan lain.' : 'Gagal memperbarui jadwal. Silakan coba lagi.');
        },
        releaseOnExit() {
            if (this.submitting || !this.time) return;
            const data = new FormData();
            data.set('_token', this.$root.elements._token.value);
            data.set('session_id', this.sessionId);
            navigator.sendBeacon(options.unlockUrl, data);
        },
        async chooseTime(time) {
            if (this.busy) return;
            this.busy = true;
            this.problem = '';
            try {
                await this.post(options.lockUrl, { package_id: options.packageId, date: this.date, time, session_id: this.sessionId });
                this.time = time;
                clearTimeout(this.timer);
                this.timer = setTimeout(() => {
                    this.time = '';
                    this.problem = 'Pilihan jam telah kedaluwarsa. Pilih jam kembali untuk melanjutkan.';
                }, 300000);
            } catch (error) {
                await this.loadSlots();
                this.problem = error.message;
            } finally { this.busy = false; }
        },
        submit(event) {
            if (!this.time || this.busy || this.submitting) event.preventDefault();
            else this.submitting = true;
        },
    };
}
