<?php
session_start();
require_once ('require/connectdb.php');
require_once($_SERVER["DOCUMENT_ROOT"] . "/require/products.php");
$conn = openDbConnection();
$courses = selectAllCourses();
$message = "";
if (isset($_POST['add_cart'])) {
    $course_id = (int)$_POST['course_id'];
    $quantity  = (int)$_POST['quantity'];
    $user_id  = (int)$_POST['user_id'];
    $course = getCourseById($conn, $course_id, $user_id);
    if ($course) {
        $price = $course['price'];
        if (addOrder($course_id, $quantity, $price, $user_id)) {
            $message = "✅ Заказ отправлен в БД";
        } else {
            $message = "❌ Ошибка при добавлении заказа";
        }
    } else {
        $message = "❌ Курс не найден";
    }
} else {
    $message = "Заказ не отправлен в БД";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Литературные обзоры</title>
    <link rel="stylesheet" href="./style/style.css">
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <h1 class="page-title">Литературные обзоры</h1>
    <?php echo "<p style='color: green; font-weight: bold;'>$message</p>"; ?>
    <input type="text" name="text" id="search">
    <div class="cards-container" id='cards'>
        <?php
            foreach ($courses as $course) {
                echo "<div class='card'>";
                echo "<h2 class='course-title'>" . htmlspecialchars($course['title']) . "</h2>";
                echo "<p class='course-description'>" . htmlspecialchars($course['description']) . "</p>";
                echo "<p class='course-author'>Автор: " . htmlspecialchars($course['author']) . "</p>";
                echo "<p class='course-price'>Цена: {$course['price']}</p>";
                echo "<form method='POST' action='./cart.php'>";
                echo "<input type='hidden' name='course_id' value='{$course['id']}'>";
                echo "<input type='hidden' name='quantity' value='1'>";
                echo "<button type='submit' name='add_cart' id='add_cart' class='buy-btn add_cart'>Купить</button>";
                echo "</form>";
                echo "</div>";
            }
        ?>
    </div>
    <?php include 'footer.php'; ?>
    <script src="../JS/script.js"></script>
</body>
</html>