<div class="flex justify-between items-center mb-6 px-2">
    <button type="button" aria-label="Bulan sebelumnya" :disabled="atFirstMonth" @click="changeMonth(-1)"
        class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition"><svg
            class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 19l-7-7 7-7"></path>
        </svg></button>
    <h2 class="text-md lg:text-xl font-bold text-gray-800"
        x-text="monthNames[month] + ' ' + year"></h2>
    <button type="button" aria-label="Bulan berikutnya" @click="changeMonth(1)"
        class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition"><svg
            class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5l7 7-7 7"></path>
        </svg></button>
</div>


<div class="grid grid-cols-7 mb-2">
    <template x-for="day in ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']">
        <div class="text-center text-xs font-semibold text-gray-400 py-1" x-text="day">
        </div>
    </template>
</div>


<div class="grid grid-cols-7 gap-1">
    <template x-for="blank in blankDays">
        <div class="h-10"></div>
    </template>
    <template x-for="day in daysInMonth">
        <div class="h-10">
            <button type="button" :aria-label="day + ' ' + monthNames[month] + ' ' + year" :aria-pressed="isSelected(day)" @click="selectDate(day)"
                :disabled="isPastDate(day) || calendarStatus[day] === 'full'"
                :class="{
                    'bg-red-600 text-white shadow-md': isSelected(day),
                    'bg-gray-100 text-gray-300 cursor-not-allowed decoration-slice line-through': calendarStatus[
                        day] === 'full',
                    'text-gray-700 hover:bg-red-50 hover:text-red-600': !isSelected(day) &&
                        !isToday(day) && !isPastDate(day) && calendarStatus[
                            day] !== 'full',
                    'text-red-600 font-bold border border-red-500': isToday(day) && !
                        isSelected(day),
                    'text-gray-300 cursor-not-allowed': isPastDate(day)
                }"
                class="w-full h-full rounded-xl text-sm font-medium transition-all duration-200 flex flex-col items-center justify-center relative group">
                <span x-text="day"></span>
                <span x-show="calendarStatus[day] === 'partial' && !isSelected(day)"
                    class="absolute bottom-1 w-1 h-1 bg-yellow-400 rounded-full shadow-sm"></span>
            </button>
        </div>
    </template>
</div>


<div
    class="mt-6 border-t border-gray-200 pt-4 flex flex-wrap justify-center gap-4 text-xs text-gray-400">
    <div class="flex items-center gap-1"><span
            class="w-2 h-2 rounded-full bg-red-600"></span> Dipilih</div>
    <div class="flex items-center gap-1"><span
            class="w-2 h-2 rounded-full border border-red-600"></span> Hari Ini</div>
    <div class="flex items-center gap-1"><span
            class="w-2 h-2 rounded-full bg-yellow-400"></span> Terisi Sebagian</div>
    <div class="flex items-center gap-1"><span class="text-gray-300 line-through">1</span>
        Penuh/Tutup</div>
</div>
