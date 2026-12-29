document.addEventListener('DOMContentLoaded', () => {

    /*  filters (type, trainer, date) */

    const typeButtons = document.querySelectorAll('.filter-btn');
    const trainerSelect = document.getElementById('trainer-filter');
    const dateInput = document.getElementById('date-filter');
    const clearDateBtn = document.getElementById('clear-date-btn');
    const classItems = document.querySelectorAll('.class-item');
    let activeType = 'all';

    function applyFilters() {
        const selectedTrainer = trainerSelect.value;
        const selectedDate = dateInput.value;

        clearDateBtn.style.display = selectedDate ? 'inline-block' : 'none';

        classItems.forEach(item => {
            const matchesType =
                activeType === 'all' ||
                item.getAttribute('data-class-type') === activeType;

            const matchesTrainer =
                selectedTrainer === 'all' ||
                item.getAttribute('data-trainer') === selectedTrainer;

            const matchesDate =
                !selectedDate ||
                item.getAttribute('data-date') === selectedDate;

            item.style.display =
                matchesType && matchesTrainer && matchesDate
                    ? 'block'
                    : 'none';
        });
    }

    typeButtons.forEach(button => {
        button.addEventListener('click', () => {
            typeButtons.forEach(b => b.classList.remove('active'));
            button.classList.add('active');
            activeType = button.getAttribute('data-filter');
            applyFilters();
        });
    });

    trainerSelect.addEventListener('change', applyFilters);
    dateInput.addEventListener('change', applyFilters);
    clearDateBtn.addEventListener('click', () => {
        dateInput.value = '';
        applyFilters();
    });


    /*  open/close roster*/

    document.querySelectorAll('.toggle-roster-btn').forEach(button => {
        button.addEventListener('click', () => {
            const rosterList = button.nextElementSibling;

            if (rosterList.style.display === 'none' || rosterList.style.display === '') {
                rosterList.style.display = 'block';
                button.textContent = '▲ Hide Member Roster';
            } else {
                rosterList.style.display = 'none';
                const count = rosterList.querySelectorAll('li').length;
                button.textContent = `📋 View Member Roster (${count})`;
            }
        });
    });

});



   /*AJAX ENROLL / UNENROLL*/

document.addEventListener('submit', async (e) => {
    if (!e.target.classList.contains('ajax-form')) return;

    e.preventDefault();

    const form = e.target;
    const btn = form.querySelector('button');
    const originalText = btn.textContent;

    btn.textContent = 'Wait...';
    btn.disabled = true;

    const formData = new FormData(form);
    formData.append('ajax', '1');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {

            const card = form.closest('.class-item');
            const capacity = parseInt(card.getAttribute('data-capacity'));
            const enrolled = parseInt(result.enrolled_count);
            const spotsLeft = capacity - enrolled;
            const isFull = spotsLeft <= 0;

            // update text
            card.querySelector('.spots-count').textContent = `${enrolled} / ${capacity} spots`;
            card.querySelector('.spots-left').textContent = isFull ? 'Full' : `${spotsLeft} left`;

            // replace buttons 
            const actionWrap = card.querySelector('.action-buttons-wrap');
            actionWrap.innerHTML = ""; // clear old content

            const newForm = document.createElement("form");
            newForm.classList.add("ajax-form", "form-inline");

            if (result.action === 'enrolled') {
                newForm.action = "../actions/action_unenroll.php";
            } else {
                newForm.action = "../actions/action_enroll.php";
            }

            newForm.method = "POST";

            const inputId = document.createElement("input");
            inputId.type = "hidden";
            inputId.name = "class_id";
            inputId.value = form.querySelector('input[name="class_id"]').value;

            const inputCsrf = document.createElement("input");
            inputCsrf.type = "hidden";
            inputCsrf.name = "csrf";
            inputCsrf.value = form.querySelector('input[name="csrf"]').value;

            const newBtn = document.createElement("button");
            newBtn.type = "submit";

            if (result.action === 'enrolled') {
                newBtn.classList.add("btn", "btn-danger", "action-btn");
                newBtn.textContent = "Unenroll";
            } else {
                newBtn.classList.add("btn", "btn-primary", "action-btn");
                newBtn.textContent = "Enroll";
            }

            newForm.appendChild(inputId);
            newForm.appendChild(inputCsrf);
            newForm.appendChild(newBtn);

            actionWrap.appendChild(newForm);

        } else {
            alert('Error: ' + result.error);
        }

    } catch (error) {
        alert('Connection error!');
    }

    btn.textContent = originalText;
    btn.disabled = false;
});



/*  past classes → reviews */

setInterval(() => {
    const now = new Date();

    document.querySelectorAll('.class-item').forEach(card => {
        const actionWrap = card.querySelector('.action-buttons-wrap');
        if (!actionWrap) return;

        const dateStr = card.getAttribute('data-date');
        const timeStr = card.getAttribute('data-time');
        const classId = card.getAttribute('data-id');

        if (dateStr && timeStr) {
            const classDateTime = new Date(`${dateStr}T${timeStr}`);

            if (now > classDateTime) {
                const isEnrolled = actionWrap.querySelector('.btn-danger') !== null;

                if (isEnrolled) {
                    actionWrap.outerHTML = `<a href="class_reviews.php?id=${classId}" class="btn">Leave Review</a>`;
                } else {
                    actionWrap.outerHTML = `<a href="class_reviews.php?id=${classId}" class="btn">View reviews</a>`;
                }
            }
        }
    });
}, 10000);
