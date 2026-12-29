document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('search-equipment');
    const grid = document.querySelector('.equipment-grid');


    // SEARCH EQUIPMENT (AJAX)

    if (searchInput) {
        searchInput.addEventListener('input', async function() {
            const response = await fetch('../api/api_equipment.php?search=' + this.value);
            const items = await response.json();

            grid.innerHTML = '';

            for (const item of items) {
                const status = item.availability_status?.toLowerCase() ?? '';
                const dotColor = status === 'available' ? 'var(--success)' : 'var(--danger)';
                const catName = item.type ?? 'Cardio';

                // CARD ROOT
                const li = document.createElement('li');
                li.classList.add('card', 'equipment-item');
                li.setAttribute('data-category', catName);

                // IMAGE WRAPPER
                const imgWrapper = document.createElement('div');
                imgWrapper.classList.add('equipment-image');

                if (item.image) {
                    const img = document.createElement('img');
                    img.src = '../uploads/' + item.image;
                    img.alt = item.name;
                    imgWrapper.appendChild(img);
                } else {
                    const placeholder = document.createElement('span');
                    placeholder.classList.add('equipment-placeholder');
                    placeholder.textContent = catName === 'Cardio' ? '🏃' : '🏋️';
                    imgWrapper.appendChild(placeholder);
                }

                // BODY
                const body = document.createElement('div');
                body.classList.add('equipment-body');

                const name = document.createElement('h3');
                name.classList.add('equipment-name');
                name.textContent = item.name;

                const qty = document.createElement('p');
                qty.classList.add('equipment-qty');
                qty.textContent = 'Qty: ' + item.quantity;

                // META
                const meta = document.createElement('div');
                meta.classList.add('equipment-meta');

                const badgeWrapper = document.createElement('div');
                const badge = document.createElement('span');
                badge.classList.add('badge');
                badge.textContent = catName;
                badgeWrapper.appendChild(badge);

                const statusRow = document.createElement('div');
                statusRow.classList.add('equipment-status-row');

                const statusSpan = document.createElement('span');
                statusSpan.classList.add('equipment-status');

                const dot = document.createElement('span');
                dot.classList.add('status-dot');
                dot.style.backgroundColor = dotColor;

                statusSpan.appendChild(dot);
                statusSpan.appendChild(document.createTextNode(item.availability_status));

                statusRow.appendChild(statusSpan);

                meta.appendChild(badgeWrapper);
                meta.appendChild(statusRow);

                // BUILD CARD
                body.appendChild(name);
                body.appendChild(qty);
                body.appendChild(meta);

                li.appendChild(imgWrapper);
                li.appendChild(body);

                grid.appendChild(li);
            }

            applyFilters();
        });
    }

    // CATEGORY FILTERS
    function applyFilters() {
        const activeCategory = document.querySelector('.filter-btn.active')?.getAttribute('data-filter') ?? 'all';
        const equipmentItems = grid.querySelectorAll('.equipment-item');

        equipmentItems.forEach(item => {
            const itemCategory = item.getAttribute('data-category');
            const matchesCategory = (activeCategory === 'all' || itemCategory === activeCategory);
            item.style.display = matchesCategory ? 'flex' : 'none';
        });
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            button.classList.add('active');
            applyFilters();
        });
    });


    // TOGGLE RESERVATION ROSTER
    document.querySelectorAll('.toggle-roster-btn').forEach(button => {
        button.addEventListener('click', () => {
            const parentCard = button.closest('.equipment-item');
            const rosterList = parentCard.querySelector('.roster-list');
            const countText = button.textContent.match(/\(\d+\)/);

            if (rosterList) {
                const isHidden = rosterList.style.display === 'none' || rosterList.style.display === '';
                rosterList.style.display = isHidden ? 'block' : 'none';
                button.textContent = isHidden
                    ? `▲ Hide Reservations ${countText}`
                    : `📋 View Reservations ${countText}`;
            }
        });
    });
});


// AJAX BOOKING FORMS
document.addEventListener('submit', async (e) => {
    if (!e.target.classList.contains('ajax-equip-form')) return;
    
    e.preventDefault(); 
    
    const form = e.target; 
    const btn = form.querySelector('button[type="submit"]');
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
            btn.textContent = '✅ Booked!';
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success'); 
            btn.style.backgroundColor = 'var(--success)';
            btn.style.borderColor = 'var(--success)';
            
            setTimeout(() => {
                btn.textContent = originalText;
                btn.disabled = false;
                btn.classList.add('btn-primary');
                btn.classList.remove('btn-success');
                btn.style.backgroundColor = '';
                btn.style.borderColor = '';
            }, 3000);

        } else {
            alert('Error: ' + result.error);
            btn.textContent = originalText;
            btn.disabled = false;
        }
    } catch (error) {
        alert('Connection error!');
        btn.textContent = originalText;
        btn.disabled = false;
    }
});
