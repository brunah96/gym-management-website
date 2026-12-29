document.addEventListener("DOMContentLoaded", () => {
    const classId = new URLSearchParams(window.location.search).get("id");
    if (!classId) return;

    async function loadReviews() {
        const response = await fetch(`../api/api_reviews.php?id=${classId}`);
        const reviews = await response.json();
        updateReviews(reviews);
    }

    function updateReviews(reviews) {
        const container = document.getElementById("reviews-list");
        container.innerHTML = "";

        if (reviews.length === 0) {
            const card = document.createElement("article");
            card.classList.add("card");

            const p = document.createElement("p");
            p.textContent = "No reviews yet.";

            card.appendChild(p);
            container.appendChild(card);
            return;
        }

        for (const review of reviews) {
            const article = document.createElement("article");
            article.classList.add("card");

            const header = document.createElement("div");
            header.classList.add("review-header");

            const profile = document.createElement("div");
            profile.classList.add("user-profile-mini");

            if (review.profile_photo) {
                const img = document.createElement("img");
                img.src = "../uploads/" + review.profile_photo;
                img.classList.add("profile-img-xs");
                profile.appendChild(img);
            } else {
                const span = document.createElement("span");
                span.classList.add("review-author");
                span.textContent = review.member_name;
                profile.appendChild(span);
            }

            const name = document.createElement("h4");
            name.textContent = review.member_name;
            profile.appendChild(name);

            const stars = document.createElement("div");
            stars.classList.add("review-stars");
            stars.textContent = "★".repeat(review.rating) + "☆".repeat(5 - review.rating);

            header.appendChild(profile);
            header.appendChild(stars);

            const comment = document.createElement("p");
            comment.classList.add("review-text");
            comment.textContent = review.comment;

            article.appendChild(header);
            article.appendChild(comment);

            container.appendChild(article);
        }
    }

    loadReviews();
    setInterval(loadReviews, 5000);
});
