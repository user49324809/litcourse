<?php
session_start();
require_once 'require/connectdb.php';
require_once 'require/products.php';
$courses = selectAllCourses();
$orders = selectAllOrdersWithCourse();
$message = '';
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
$user_id = $_SESSION['user_id'];
//Обработка отправки формы (добавление заказа)
if (isset($_POST['add_cart'])) {
    $course_id = (int)$_POST['course_id'];
    $quantity = (int)$_POST['quantity'];
    $course = getCourseById($course_id);
    if ($course) {
        $price = (float)$course['price'];
        $result = addOrder($course_id, $quantity, $price, $user_id);
        $message = $result === true ? "Заказ отправлен в БД" : $result;
    } else {
        $message = "Курс не найден";
    }
}
//Обработка удаления заказа
if (isset($_POST['delete_order'])) {
    deleteUserOrder((int)$_POST['order_id'], $user_id);
    header("Location: cart.php"); // перезагружаем страницу после удаления
    exit;
}
//Получаем заказы пользователя
$orders = getUserOrders($user_id);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Литературные обзоры</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <link rel="stylesheet" href="./style/cart.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <h1 class="page-title">Корзина</h1>
    <?php if ($message) echo "<p class='message'>$message</p>"; ?>
    <h2 class="page-title">Моя корзина</h2>
    <?php
        if (!empty($orders)) {
            $totalPrice = 0;
            echo "<div class='cart-container'>";
            foreach ($orders as $order) {
                echo "<div class='cart-item'>";
                if (!empty($order['image'])) {
                    echo "<div class='cart-item-img'><img src='{$order['image']}' alt='{$order['title']}'></div>";
                }
                echo "<div class='cart-item-info'>";
                echo "<h3 class='cart-title'>{$order['title']}</h3>";
                echo "<p><strong>Курс ID:</strong> {$order['course_id']}</p>";
                echo "<p><strong>Количество:</strong> {$order['quantity']}</p>";
                echo "<p><strong>Цена за единицу:</strong> {$order['price']} руб.</p>";
                echo "<p><strong>Дата заказа:</strong> {$order['created_at']}</p>";
                echo "</div>";
                echo "<div class='cart-item-actions'>";
                echo "<form method='POST' action='./cart.php'>";
                echo "<input type='hidden' name='order_id' value='{$order['id']}'>";
                echo "<button type='submit' name='delete_order' class='delete-btn'>Удалить</button>";
                echo "</form>";
                echo "</div>";
                echo "</div>";
                $totalPrice += $order['price'] * $order['quantity'];
            }
            echo "</div>";
            echo "<div class='cart-total'>";
            echo "<h3>Итого: {$totalPrice} руб.</h3>";
            echo "<button class='checkout-btn'>Оформить заказ</button>";
            echo "</div>";
        } else {
            echo "<p>Ваша корзина пуста.</p>";
        }
    ?>
    <?php include 'footer.php'; ?>
</body>
</html>