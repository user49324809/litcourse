//поиск по буквам
document.getElementById('search').addEventListener('input', function () {
    let searchValue = this.value.toLowerCase();
    let cards = document.querySelectorAll('#cards .card');

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        if (text.includes(searchValue)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});