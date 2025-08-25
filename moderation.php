<?php
session_start();
require_once(__DIR__ . "/require/connectdb.php");
require_once(__DIR__ . "/require/products.php");

$pendingFile = __DIR__ . "/reviews_pending.txt";
if (!file_exists($pendingFile)) {
    touch($pendingFile);
}
$message = "";
if (isset($_POST['action']) && isset($_POST['index'])) {
    $index = (int)$_POST['index'];
    $lines = file($pendingFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (isset($lines[$index])) {
        $review = json_decode($lines[$index], true);
        if ($_POST['action'] === 'approve') {
            $result = addReview(
                $review['name'],
                $review['message'],
                $review['theme'],
                $review['created_at'],
                $review['rating']
            );
            if ($result === true) {
                unset($lines[$index]); 
                $message = "✅ Отзыв добавлен в базу.";
            } else {
                $message = "❌ Ошибка: $result";
            }
        } elseif ($_POST['action'] === 'delete') {
            unset($lines[$index]);
            $message = "🗑️ Отзыв удалён.";
        }
        file_put_contents($pendingFile, implode(PHP_EOL, $lines) . PHP_EOL);
    }
}
$pendingReviews = [];
if (file_exists($pendingFile)) {
    $lines = file($pendingFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $pendingReviews[] = json_decode($line, true);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Модерация отзывов</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
    <style>
        body { font-family: Arial, sans-serif; padding:20px; }
        .review-card { border:1px solid #ccc; padding:15px; margin:10px 0; border-radius:10px; }
        .actions { margin-top:10px; }
        button { margin-right:10px; padding:5px 10px; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <h2>Модерация отзывов</h2>
    <?php if ($message) echo "<p><b>$message</b></p>"; ?>
    <?php if (!empty($pendingReviews)): ?>
        <?php foreach ($pendingReviews as $i => $review): ?>
            <div class="review-card">
                <h3><?= htmlspecialchars($review['name']) ?></h3>
                <p><b>Тема:</b> <?= htmlspecialchars($review['theme']) ?></p>
                <p><?= nl2br(htmlspecialchars($review['message'])) ?></p>
                <p>Оценка: <?= $review['rating'] ?> ⭐</p>
                <p style="font-size:0.8rem;color:#666;">
                    Дата: <?= htmlspecialchars($review['created_at']) ?>
                </p>
                <form method="POST" class="actions">
                    <input type="hidden" name="index" value="<?= $i ?>">
                    <button type="submit" name="action" value="approve">✅ Одобрить</button>
                    <button type="submit" name="action" value="delete">🗑️ Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Нет отзывов на модерацию.</p>
    <?php endif; ?>
    <?php include 'footer.php'; ?>
</body>
</html>