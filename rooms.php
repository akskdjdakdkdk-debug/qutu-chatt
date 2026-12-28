<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$stmt = $pdo->query('SELECT id, name, topic FROM rooms ORDER BY id ASC');
$rooms = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="az">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Otaqlar - qutu-chat</title>
</head>
<body>
  <h2>Xoş gəldin, <?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
  <p>Xal: <?= (int) ($_SESSION['points'] ?? 0) ?></p>
  <ul>
    <?php foreach ($rooms as $room): ?>
      <li>
        <a href="/chat.php?room_id=<?= (int) $room['id'] ?>">
          <?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?>
        </a>
        <?php if (!empty($room['topic'])): ?>
          - <?= htmlspecialchars($room['topic'], ENT_QUOTES, 'UTF-8') ?>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
