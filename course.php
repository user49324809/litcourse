<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Как заказать?</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <link rel="stylesheet" href="./style/instruction.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="instruction-container">
        <h1>Как заказать?</h1>
        <div class="instruction-card">
            <h2>Пошаговая инструкция</h2>
            <ol class="instruction-steps">
                <li>Выберите курс, который вам интересен.</li>
                <li>Нажмите кнопку <strong>«Купить»</strong> на карточке курса.</li>
                <li>Ваш заказ отобразится в разделе <a href="cart.php">Корзина</a>.</li>
                <li>При необходимости удалите ненужный курс из корзины.</li>
                <li>Подтвердите заказ и ожидайте подтверждение на почту.</li>
            </ol>
        </div>
        <div class="tips-card">
            <h3>Советы для успешного заказа:</h3>
            <ul>
                <li>Проверьте, что вы вошли в аккаунт.</li>
                <li>Убедитесь, что указали актуальный email.</li>
                <li>В корзине можно удалить или изменить заказ.</li>
            </ul>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>