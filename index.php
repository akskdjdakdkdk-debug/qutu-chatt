<?php
session_start();
require 'db.php';

$roomId = max(1, (int)($_GET['room_id'] ?? 1));
$error = '';
$notice = '';

// Çıxış
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php?room_id=' . $roomId);
    exit;
}

// Giriş və ya Qeydiyyat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action'])) {
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';
    $mode     = $_POST['auth_action'];

    if (!preg_match('/^[a-z0-9_]{3,20}$/', $username)) {
        $error = 'Nik yalnız a-z, 0-9, _ (3-20 simvol) olmalıdır.';
    } elseif (strlen($password) < 4) {
        $error = 'Şifrə ən az 4 simvol olmalıdır.';
    } else {
        if ($mode === 'register') {
            $check = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
            $check->execute(['u' => $username]);
            if ($check->fetch()) {
                $error = 'Bu nik artıq mövcuddur.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (:u, :p)');
                $ins->execute(['u' => $username, 'p' => $hash]);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$pdo->lastInsertId();
                $_SESSION['username'] = $username;
                header('Location: index.php?room_id=' . $roomId);
                exit;
            }
        } else {
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = :u LIMIT 1');
            $stmt->execute(['u' => $username]);
            $user = $stmt->fetch();
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Nik və ya şifrə yanlışdır.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php?room_id=' . $roomId);
                exit;
            }
        }
    }
}

// Mesaj göndərmə
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['body']) && isset($_SESSION['user_id'])) {
    $body = trim($_POST['body']);
    if ($body !== '') {
        $stmt = $pdo->prepare('INSERT INTO messages (room_id, user_id, body) VALUES (:r, :u, :b)');
        $stmt->execute([
            'r' => $roomId,
            'u' => (int)$_SESSION['user_id'],
            'b' => mb_substr($body, 0, 500),
        ]);
    }
    header('Location: index.php?room_id=' . $roomId);
    exit;
}

$rooms = $pdo->query('SELECT id, name FROM rooms ORDER BY id ASC')->fetchAll();
if (!$rooms) {
    $rooms = [
        ['id' => 1, 'name' => 'Ümumi'],
        ['id' => 2, 'name' => 'Zarafat'],
        ['id' => 3, 'name' => 'Texno'],
    ];
}

$msgStmt = $pdo->prepare(
    'SELECT m.body, u.username FROM messages m LEFT JOIN users u ON u.id = m.user_id
     WHERE m.room_id = :r ORDER BY m.id DESC LIMIT 30'
);
$msgStmt->execute(['r' => $roomId]);
$messages = array_reverse($msgStmt->fetchAll());
?>
<!DOCTYPE html>
<html lang="az">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>qutu-chat</title>
  <style>
    body { margin: 0; background: #0f1318; color: #e6edf3; font-family: Arial, sans-serif; font-size: 14px; }
    .box { max-width: 480px; margin: 10px auto; background: #161b22; border: 1px solid #30363d; }
    .top { display: flex; justify-content: space-between; padding: 8px 10px; border-bottom: 1px solid #30363d; }
    .top a { color: #58a6ff; text-decoration: none; }
    .rooms { padding: 6px 8px; border-bottom: 1px solid #30363d; }
    .rooms a { display: inline-block; padding: 4px 8px; color: #c9d1d9; text-decoration: none; border-radius: 3px; }
    .rooms a.active { background: #1f6feb; color: #fff; }
    .panel { padding: 10px; }
    input, select, button { width: 100%; box-sizing: border-box; margin-bottom: 8px; padding: 8px; background: #0d1117; color: #e6edf3; border: 1px solid #30363d; }
    .row { display: flex; gap: 6px; }
    .row select { width: 55%; margin: 0; }
    .row button { width: 45%; margin: 0; background: #238636; border-color: #2ea043; color: #fff; font-weight: bold; }
    .msg { padding: 5px 0; border-bottom: 1px solid #21262d; }
    .err { color: #ff7b72; margin-bottom: 8px; }
    .foot { padding: 8px 10px; border-top: 1px solid #30363d; color: #8b949e; }
  </style>
</head>
<body>
<div class="box">
  <div class="top">
    <strong>qutu-chat</strong>
    <span>
      <a href="index.php?room_id=<?= $roomId ?>">Yenilə</a> |
      <a href="rooms.php">Otaqlar</a>
    </span>
  </div>

  <div class="rooms">
    <?php foreach ($rooms as $r): ?>
      <a class="<?= (int)$r['id'] === $roomId ? 'active' : '' ?>" href="index.php?room_id=<?= (int)$r['id'] ?>">
        <?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="panel">
    <?php if ($error): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

    <?php if (!isset($_SESSION['user_id'])): ?>
      <form method="post">
        <input type="text" name="username" placeholder="Nik (a-z, 0-9, _)" required>
        <input type="password" name="password" placeholder="Şifrə" required>
        <div class="row">
          <select name="auth_action">
            <option value="login">Daxil ol</option>
            <option value="register">Qeydiyyat</option>
          </select>
          <button type="submit">Təsdiqlə</button>
        </div>
      </form>
    <?php else: ?>
      <p>Nik: <strong><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></strong> | <a style="color:#58a6ff" href="index.php?logout=1&room_id=<?= $roomId ?>">Çıxış</a></p>
      <?php foreach ($messages as $m): ?>
        <div class="msg">
          <strong><?= htmlspecialchars($m['username'] ?? 'user', ENT_QUOTES, 'UTF-8') ?>:</strong>
          <?= htmlspecialchars($m['body'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endforeach; ?>
      <form method="post" style="margin-top:8px;">
        <input type="text" name="body" placeholder="Mesaj yaz..." required>
        <button type="submit" style="background:#1f6feb;border:0;color:#fff;">Göndər</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="foot">
    <?php if (!isset($_SESSION['user_id'])): ?>
      Onlayn: giriş gözlənilir
    <?php else: ?>
      Onlayn: <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
