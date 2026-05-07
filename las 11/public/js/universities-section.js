document.addEventListener('DOMContentLoaded', function () {
    const scrollContainer = document.getElementById('scrollContainer');
    const scrollLeftBtn = document.querySelector('.scroll-left');
    const scrollRightBtn = document.querySelector('.scroll-right');
    const card = document.querySelector('.university-card');

    if (card) {
        const cardWidth = card.offsetWidth + 15;

        scrollLeftBtn.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });

        scrollRightBtn.addEventListener('click', () => {
            scrollContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
        });
    }
});

function toggleDescription(id) {
    const fullDescription = document.getElementById('full-description-' + id);
    const readMoreLink = fullDescription.previousElementSibling;

    if (fullDescription.style.display === 'none') {
        fullDescription.style.display = 'inline';
        readMoreLink.style.display = 'none';
    } else {
        fullDescription.style.display = 'none';
        readMoreLink.style.display = 'inline';
    }
}
