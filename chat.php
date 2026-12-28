<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$roomId = (int) ($_GET['room_id'] ?? 1);
if ($roomId <= 0) {
    $roomId = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body'] ?? '');
    if ($body !== '') {
        $stmt = $pdo->prepare(
            'INSERT INTO messages (room_id, user_id, body) VALUES (:room_id, :user_id, :body)'
        );
        $stmt->execute([
            'room_id' => $roomId,
            'user_id' => (int) $_SESSION['user_id'],
            'body'    => $body,
        ]);
    }
    header('Location: /chat.php?room_id=' . $roomId);
    exit;
}

$roomStmt = $pdo->prepare('SELECT id, name, topic FROM rooms WHERE id = :id LIMIT 1');
$roomStmt->execute(['id' => $roomId]);
$room = $roomStmt->fetch();

$msgStmt = $pdo->prepare(
    'SELECT m.id, m.body, m.created_at, u.username
     FROM messages m
     LEFT JOIN users u ON u.id = m.user_id
     WHERE m.room_id = :room_id
     ORDER BY m.id DESC
     LIMIT 50'
);
$msgStmt->execute(['room_id' => $roomId]);
$messages = array_reverse($msgStmt->fetchAll());
?>
<!DOCTYPE html>
<html lang="az">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($room['name'] ?? 'Otaq', ENT_QUOTES, 'UTF-8') ?> - qutu-chat</title>
</head>
<body>
  <p><a href="/rooms.php">← Otaqlara qayıt</a></p>
  <h2><?= htmlspecialchars($room['name'] ?? 'Otaq #' . $roomId, ENT_QUOTES, 'UTF-8') ?></h2>
  <?php if (!empty($room['topic'])): ?>
    <p><?= htmlspecialchars($room['topic'], ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>

  <div>
    <?php foreach ($messages as $msg): ?>
      <p>
        <strong><?= htmlspecialchars($msg['username'] ?? 'İstifadəçi', ENT_QUOTES, 'UTF-8') ?>:</strong>
        <?= htmlspecialchars($msg['body'], ENT_QUOTES, 'UTF-8') ?>
      </p>
    <?php endforeach; ?>
  </div>

  <form method="post" action="/chat.php?room_id=<?= $roomId ?>">
    <input type="text" name="body" placeholder="Mesaj yaz..." required maxlength="1000">
    <button type="submit">Göndər</button>
  </form>
</body>
</html>
