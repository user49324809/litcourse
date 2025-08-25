<?php
session_start();
require_once('require/connectdb.php');
require_once($_SERVER["DOCUMENT_ROOT"] . "/require/products.php");
$pendingFile = __DIR__ . "/reviews_pending.txt";
$message = "";
if (isset($_POST['review_submit'])) {
    $name = $_POST['name'] ?? '';
    $reviewMessage = $_POST['message'] ?? '';
    $theme = $_POST['theme'] ?? 'Без темы';
    $rating = (int)($_POST['rating'] ?? 5);
    $created_at = date('Y-m-d H:i:s');
    if (empty($name) || empty($reviewMessage)) {
        $message = "Имя и отзыв обязательны!";
    } else {
        $review = [
            'name' => $name,
            'message' => $reviewMessage,
            'theme' => $theme,
            'created_at' => $created_at,
            'rating' => $rating
        ];
        file_put_contents($pendingFile, json_encode($review, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND);
        $message = "✅ Ваш отзыв отправлен и ожидает модерации.";
    }
}
$reviews = getAllReviews();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отзывы</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <link rel="stylesheet" href="./style/reviews.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <h2>Оставить отзыв</h2>
    <?php if (!empty($message)) echo "<p style='color:green;'>$message</p>"; ?>
    <form id="reviewForm" class="reviewForm" method="POST">
        <input class="name" id="name" type="text" name="name" placeholder="Ваше имя" required>
        <p id="nameError" style="color:red;"></p>
        <textarea name="message" id="message" placeholder="Ваш отзыв" rows="5" required></textarea>
        <p id="messageError" style="color:red;"></p>
        <input class="theme" id="theme" type="text" name="theme" placeholder="Тема отзыва">
        <p id="themeError" style="color:red;"></p>
        <label>Рейтинг:
            <select name="rating" id="rating">
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
            <p id="ratingError" style="color:red;"></p>
        </label>
        <button type="submit" name="review_submit">Отправить отзыв</button>
    </form>
    <h2>Отзывы пользователей</h2>
    <?php
    if (!empty($reviews)) {
        foreach ($reviews as $review) {
            echo "<div class='review-card'>";
            echo "<h3>" . htmlspecialchars($review['name']) . "</h3>";
            echo "<p class='theme'>" . htmlspecialchars($review['theme']) . "</p>";
            echo "<p>" . nl2br(htmlspecialchars($review['message'])) . "</p>";
            echo "<p class='rating'>" . str_repeat("⭐", (int)$review['rating']) . "</p>";
            echo "<p class='date'>" . date("d.m.Y H:i", strtotime($review['created_at'])) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>Пока нет отзывов. Оставьте первый!</p>";
    }
    ?>
    <?php include 'footer.php'; ?>
    <script src="../JS/validation.js"></script>
</body>
</html>