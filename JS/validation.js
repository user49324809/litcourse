//валидация формы
document.addEventListener("DOMContentLoaded", function() {
    const reviewForm = document.getElementById("reviewForm");
    if (!reviewForm) return; 
    reviewForm.addEventListener("submit", function(e) {
        let isValid = true;
        const nameInput = document.getElementById("name");
        const themeInput = document.getElementById("theme");
        const messageInput = document.getElementById("message");
        const ratingInput = document.getElementById("rating");
        const nameError = document.getElementById("nameError");
        const themeError = document.getElementById("themeError");
        const messageError = document.getElementById("messageError");
        const ratingError = document.getElementById("ratingError");
        const nameRegex = /^[а-яёА-ЯЁa-zA-Z\s]+$/;
        if (!nameInput.value.trim()) {
            nameError.textContent = "Имя не может быть пустым";
            isValid = false;
        } else if (!nameRegex.test(nameInput.value.trim())) {
            nameError.textContent = "Имя должно содержать только буквы";
            isValid = false;
        } else {
            nameError.textContent = "";
        }
        if (themeInput.value.trim().length > 50) {
            themeError.textContent = "Тема не должна превышать 50 символов";
            isValid = false;
        } else {
            themeError.textContent = "";
        }
        if (!messageInput.value.trim()) {
            messageError.textContent = "Отзыв не может быть пустым";
            isValid = false;
        } else if (messageInput.value.trim().length < 5) {
            messageError.textContent = "Отзыв слишком короткий";
            isValid = false;
        } else {
            messageError.textContent = "";
        }
        const ratingVal = parseInt(ratingInput.value);
        if (isNaN(ratingVal) || ratingVal < 1 || ratingVal > 5) {
            ratingError.textContent = "Рейтинг должен быть числом от 1 до 5";
            isValid = false;
        } else {
            ratingError.textContent = "";
        }
        if (!isValid) e.preventDefault();
    });
});