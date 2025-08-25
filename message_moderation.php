<?php
session_start();
require_once(__DIR__ . "/require/connectdb.php");
require_once(__DIR__ . "/require/products.php");

$pendingFile = __DIR__ . "/message_pending.txt";
if (!file_exists($pendingFile)) {
    touch($pendingFile);
}
$message = "";
if (isset($_POST['action']) && ($_POST['action'])) {
    $index = (int)$_POST['index'];
    $lines = file($pendingFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (isset($lines[$index])) {
        $feedback = json_decode($lines[$index], true);

        if (is_array($feedback)) {
            if ($_POST['action'] === 'approve') {
                $result = addFeedback(
                    $feedback['name'] ?? '',
                    $feedback['email'] ?? '',
                    $feedback['theme'] ?? '',
                    $feedback['message'] ?? ''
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
}
$pendingFeedback = [];
if (file_exists($pendingFile)) {
    $lines = file($pendingFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $feedback = json_decode($line, true);
        if (is_array($feedback)) {
            $pendingFeedback[] = $feedback;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Модерация обращений</title>
    <link rel="stylesheet" href="./style/header.css">
    <link rel="stylesheet" href="./style/footer.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <h2>Модерация обращений</h2>
    <?php if ($message) echo "<p><b>$message</b></p>"; ?>
    <?php if (!empty($pendingFeedback)): ?>
        <?php foreach ($pendingFeedback as $i => $feedback): ?>
            <div class="feedback-card">
                <h3><?= htmlspecialchars($feedback['name'] ?? '') ?></h3>
                <p><b>Почта:</b> <?= htmlspecialchars($feedback['email'] ?? '') ?></p>
                <p><?= nl2br(htmlspecialchars($feedback['theme'] ?? '')) ?></p>
                <p><?= nl2br(htmlspecialchars($feedback['message'] ?? '')) ?></p>
                <form method="POST" class="actions">
                    <input type="hidden" name="index" value="<?= $i ?>">
                    <button type="submit" name="action" value="approve">✅ Одобрить</button>
                    <button type="submit" name="action" value="delete">🗑️ Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Нет обращений на модерацию.</p>
    <?php endif; ?>
    <?php include 'footer.php'; ?>
</body>
</html>