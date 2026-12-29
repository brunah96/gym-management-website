document.addEventListener('DOMContentLoaded', () => {
    setInterval(() => {
        const now = new Date();

        document.querySelectorAll('.booking-item[data-end-time]').forEach(item => {
            const endTimeStr = item.getAttribute('data-end-time');
            const endDateTime = new Date(endTimeStr.replace(' ', 'T'));

            if (now > endDateTime) {
                item.style.transition = "opacity 0.5s ease";
                item.style.opacity = "0";

                setTimeout(() => {
                    item.remove();
                    const list = item.parentElement;
                    if (list && list.children.length === 0) {
                        list.innerHTML = '<p class="bookings-empty">No active reservations.</p>';
                    }
                }, 500);
            }
        });
    }, 30000);
});