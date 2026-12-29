document.addEventListener("DOMContentLoaded", () => {
    const trainerId = new URLSearchParams(window.location.search).get("id");
    if (!trainerId) return;

    function loadTrainerClasses() {
        fetch(`../api/api_trainer_classes.php?id=${trainerId}`)
            .then(r => r.json())
            .then(classes => updateTrainerClasses(classes));
    }

    function updateTrainerClasses(classes) {
        const container = document.getElementById("trainer-classes");
        container.innerHTML = "";

        classes.forEach(cls => {
            const card = document.createElement("div");
            card.classList.add("card", "trainer-class-card");

            const name = document.createElement("h4");
            name.classList.add("trainer-class-name");
            name.textContent = cls.name;

            const type = document.createElement("span");
            type.classList.add("trainer-class-type");
            type.textContent = cls.type;

            const meta = document.createElement("div");
            meta.classList.add("trainer-class-meta");

            const date = document.createElement("span");
            date.textContent = `📅 ${cls.class_date}`;

            const time = document.createElement("span");
            time.textContent = `🕒 ${cls.class_time}`;

            const loc = document.createElement("span");
            loc.textContent = `📍 ${cls.location}`;

            meta.append(date, time, loc);
            card.append(name, type, meta);
            container.appendChild(card);
        });
    }

    loadTrainerClasses();
    setInterval(loadTrainerClasses, 5000);
});
