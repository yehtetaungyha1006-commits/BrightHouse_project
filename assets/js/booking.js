/* The Bright House Koh Phi Phi - คำนวณราคาและจำนวนคืนในฟอร์มจองแบบทันที (ฝั่ง client) */
(function () {
    'use strict';

    const forms = document.querySelectorAll('[data-booking-form]');
    if (!forms.length) return;

    const money = new Intl.NumberFormat('th-TH');

    function daysBetween(checkIn, checkOut) {
        if (!checkIn || !checkOut) return 0;
        const inDate = new Date(checkIn + 'T00:00:00');
        const outDate = new Date(checkOut + 'T00:00:00');
        const diff = Math.round((outDate - inDate) / 86400000);
        return diff > 0 ? diff : 0;
    }

    forms.forEach(function (form) {
        const roomSelect = form.querySelector('[name="room_id"]');
        const checkIn = form.querySelector('[name="check_in"]');
        const checkOut = form.querySelector('[name="check_out"]');
        const roomsBooked = form.querySelector('[name="rooms_booked"]');
        const guests = form.querySelector('[name="guests"]');
        const nightsEl = form.querySelector('[data-nights]');
        const totalEl = form.querySelector('[data-total]');
        const capacityHint = form.querySelector('[data-capacity-hint]');

        if (!roomSelect || !checkIn || !checkOut) return;

        function recalc() {
            const option = roomSelect.options[roomSelect.selectedIndex];
            const price = parseFloat(option?.dataset.price || '0');
            const capacity = parseInt(option?.dataset.capacity || '0', 10);
            const rooms = Math.max(1, parseInt(roomsBooked?.value || '1', 10) || 1);
            const nights = daysBetween(checkIn.value, checkOut.value);
            const total = nights * price * rooms;

            if (nightsEl) nightsEl.textContent = nights;
            if (totalEl) totalEl.textContent = money.format(total);
            if (capacityHint && capacity > 0) {
                capacityHint.textContent = 'รองรับได้สูงสุด ' + (capacity * rooms) + ' ท่าน (สำหรับ ' + rooms + ' ห้อง)';
                if (guests) guests.max = String(capacity * rooms);
            }
        }

        [roomSelect, checkIn, checkOut, roomsBooked].forEach(function (el) {
            if (el) el.addEventListener('change', recalc);
        });
        if (roomsBooked) roomsBooked.addEventListener('input', recalc);
        recalc();
    });
})();
