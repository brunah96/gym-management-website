document.addEventListener("DOMContentLoaded", () => {

    function updateClassSpots() {
        fetch("../api/api_classes_spots.php")
            .then(r => r.json())
            .then(classes => {
                classes.forEach(c => {
                    const bar = document.querySelector(`#class-${c.id} .progress-fill`);
                    const spots = document.querySelector(`#spots-${c.id}`);
                    const count = document.querySelector(`#count-${c.id}`);

                    const enrolled = Number(c.enrolled) || 0;
                    const capacity = Number(c.capacity) || 1;
                    const percent = Math.min((enrolled / capacity) * 100, 100);

                    if (bar) {
                        bar.style.width = percent + "%";
                        bar.classList.toggle("full", enrolled >= capacity);
                    }

                    if (spots) {
                        const left = capacity - enrolled;
                        spots.textContent = left > 0 ? `${left} left` : "Full";
                    }

                    if (count) {
                        count.textContent = `${enrolled} / ${capacity} spot`;
                    }
                });
            })
            .catch(err => console.error("Erro ao atualizar vagas:", err));
    }

    updateClassSpots();
    setInterval(updateClassSpots, 1000);
});