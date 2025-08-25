<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О проекте</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <link rel="stylesheet" href="./style/about.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="about-container">
        <h1>О нашем проекте</h1>
        <p>Добро пожаловать на платформу «Литературные обзоры»! Наш проект создан для любителей литературы и профессиональных читателей, чтобы:</p>
        <ul>
            <li>Обсуждать книги и курсы по литературе;</li>
            <li>Читать и оставлять отзывы о прочитанном;</li>
            <li>Получать рекомендации по новым курсам и книгам;</li>
            <li>Следить за актуальными литературными новинками.</li>
        </ul>

        <p>Наша миссия — объединить людей через книги и дать каждому возможность выразить своё мнение. Мы ценим честные отзывы, конструктивную критику и активное участие в сообществе.</p>

        <h2>Контактная информация</h2>
        <p>Если у вас есть вопросы или предложения, вы можете связаться с нами через страницу <a href="contact.php">Контакты</a>.</p>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>