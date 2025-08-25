<?php
session_start();
require_once('require/connectdb.php');
require_once($_SERVER["DOCUMENT_ROOT"] . "/require/products.php");
$pendingFile = __DIR__ . "/message_pending.txt";
$message = "";
if (isset($_POST['contact_submit'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message_text = $_POST['message'] ?? '';
    if (empty($name) || empty($email) || empty($message_text)) {
        $message = "Пожалуйста, заполните все обязательные поля!";
    } else {
        $message = "Спасибо за ваше сообщение! Мы свяжемся с вами в ближайшее время.";
        $feedback = [
            'name' => $name,
            'email' => $email,
            'theme' => $subject,
            'message' => $message_text
        ];
        file_put_contents($pendingFile, json_encode($feedback, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND);
        $message = "✅ Ваш отзыв отправлен и ожидает модерации.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <link rel="stylesheet" href="./style/contact.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="contact-container">
        <h1>Контакты</h1>
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>
        <form method="post" action="" id="contactForm" class="contactForm">
            <label for="name">Имя *</label>
            <input type="text" name="name" id="name" placeholder="Ваше имя" required>
            <p id="nameError" style="color:red;"></p>
            <label for="email">Email *</label>
            <input type="email" name="email" id="email" placeholder="Ваш email" required>
            <p id="emailError" style="color:red;"></p>
            <label for="subject">Тема</label>
            <input type="text" name="subject" id="subject" placeholder="Тема сообщения">
            <p id="themeError" style="color:red;"></p>
            <label for="message">Сообщение *</label>
            <textarea name="message" id="message" rows="6" placeholder="Ваше сообщение" required></textarea>
            <p id="messageError" style="color:red;"></p>
            <button type="submit" name="contact_submit">Отправить</button>
        </form>
    </div>
    <?php include 'footer.php'; ?>
    <script src="../JS/contact.js"></script>
</body>
</html>