//валидация формы контакта
document.addEventListener("DOMContentLoaded", function() {
    const contactForm = document.querySelector("#contactForm");
    if (!contactForm) return;
    contactForm.addEventListener("submit", function(e) {
        let isValid = true;
        const name = document.querySelector("#name");
        const nameError = document.querySelector("#nameError");
        const nameRegex = /^[а-яёА-ЯЁa-zA-Z\s]+$/;
        const email = document.querySelector("#email");
        const emailError = document.querySelector("#emailError");
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const theme = document.querySelector("#subject");
        const themeError = document.querySelector("#themeError");
        const message = document.querySelector("#message");
        const messageError = document.querySelector("#messageError");
        //валидация имени
        if (!name.value.trim()) {
            nameError.textContent = "Имя не может быть пустым!";
            isValid = false;
        }else if(!nameRegex.test(name.value.trim())){
            nameError.textContent = "Имя должно содержать только буквы!";
            isValid = false;
        }else{
            nameError.textContent = "";
        }
        //валидация email
        if (!email.value.trim()) {
            emailError.textContent = "Email не может быть пустым!";
            isValid = false;
        }else if(!emailRegex.test(email.value.trim())){
            emailError.textContent = "Email должен содержать @!";
            isValid = false;
        }else{
            emailError.textContent = "";
        }
        //валидация темы
        if (theme.value.trim().length > 100) {
            themeError.textContent = "Недопустимое количество символов для темы!";
            isValid = false;
        }else if(theme.value.trim().length <= 3){
            themeError.textContent = "Мало символов для темы!";
            isValid = false;
        }else if(!theme.value.trim()){
            themeError.textContent = "Пустое поле!";
            isValid = false;
        }else{
            themeError.textContent = "";
        }
        //валидация обращения
        if (message.value.trim().length < 10) {
            messageError.textContent = "Обращение некорректно!";
            isValid = false;
        }else{
            messageError.textContent = "";
        }
        if (!isValid) e.preventDefault();
    });
});