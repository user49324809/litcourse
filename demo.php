<?php
session_start();
require_once 'require/connectdb.php';
require_once 'require/products.php';
$course = getCourseById(1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Демо версия</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <link rel="stylesheet" href="./style/demo.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="demo-container">
        <h1>Демо версия курса</h1>
        <div class="demo-card">
            <h2><?php echo $course['title']; ?></h2>
            <p class="demo-author">Автор: <?php echo htmlspecialchars($course['author']); ?></p>
            <div class="demo-media">
                <video controls>
                    <source src="./media/demo.mp4" type="video/mp4">
                    Ваш браузер не поддерживает видео.
                </video>
            </div>
            <div class="demo-excerpt">
                <h3>Отрывок из курса:</h3>
                <p>
                    <?php echo mb_substr($course['description'], 0, 150) . "..."; ?>
                </p>
            </div>
            <form method="POST" action="cart.php">
                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" name="add_cart" class="buy-btn">Купить полный курс за <?php echo $course['price']; ?> ₽</button>
            </form>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>