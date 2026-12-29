<?php
require 'config.php';

$allowedRooms = ['umumi', 'oyun', 'texnologiya'];
$room = $_GET['room'] ?? 'umumi';
if (!in_array($room, $allowedRooms, true)) {
    $room = 'umumi';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $nick = trim($_POST['nickname'] ?? '');
    $text = trim($_POST['message'] ?? '');
    $postRoom = $_POST['room'] ?? 'umumi';

    if (!in_array($postRoom, $allowedRooms, true)) {
        $postRoom = 'umumi';
    }
    if ($nick === '' || $text === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Nik və mesaj boş ola bilməz.']);
        exit;
    }

    $nick = mb_substr($nick, 0, 40);
    $text = mb_substr($text, 0, 500);

    $stmt = $pdo->prepare('INSERT INTO messages (room, nickname, message) VALUES (?, ?, ?)');
    $stmt->execute([$postRoom, $nick, $text]);

    echo json_encode(['ok' => true]);
    exit;
}

if (isset($_GET['fetch'])) {
    header('Content-Type: application/json; charset=utf-8');
    $stmt = $pdo->prepare('SELECT id, nickname, message, created_at FROM messages WHERE room = ? ORDER BY id DESC LIMIT 40');
    $stmt->execute([$room]);
    $rows = array_reverse($stmt->fetchAll());
    echo json_encode($rows);
    exit;
}
?>
<!doctype html>
<html lang="az">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Azərbaycan Chat</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 680px; margin: 24px auto; padding: 0 12px; background: #111; color: #eee; }
    .rooms a { color: #9be564; margin-right: 10px; text-decoration: none; }
    .rooms a.active { font-weight: bold; text-decoration: underline; }
    #box { border: 1px solid #333; background: #1b1b1b; height: 360px; overflow-y: auto; padding: 10px; margin: 12px 0; border-radius: 6px; }
    .msg { margin-bottom: 8px; }
    .nick { color: #7dd3fc; font-weight: bold; }
    .time { color: #888; font-size: 12px; }
    form { display: flex; gap: 8px; flex-wrap: wrap; }
    input { padding: 8px; border-radius: 4px; border: 1px solid #444; background: #222; color: #fff; }
    #nick { width: 150px; }
    #text { flex: 1; min-width: 180px; }
    button { padding: 8px 14px; background: #84cc16; color: #111; border: 0; border-radius: 4px; font-weight: bold; cursor: pointer; }
  </style>
</head>
<body>
  <h2>Otaq: <?= htmlspecialchars($room) ?></h2>
  <div class="rooms">
    <?php foreach ($allowedRooms as $r): ?>
      <a class="<?= $r === $room ? 'active' : '' ?>" href="?room=<?= urlencode($r) ?>"><?= htmlspecialchars($r) ?></a>
    <?php endforeach; ?>
  </div>
  <div id="box"></div>
  <form id="chatForm">
    <input id="nick" type="text" placeholder="Nikin" maxlength="40" required>
    <input id="text" type="text" placeholder="Mesaj yaz..." maxlength="500" required>
    <button type="submit">Göndər</button>
  </form>
  <script>
    const room = <?= json_encode($room) ?>;
    const box = document.getElementById('box');
    const form = document.getElementById('chatForm');
    const nickInput = document.getElementById('nick');
    const textInput = document.getElementById('text');
    nickInput.value = localStorage.getItem('chat_nick') || '';
    function escapeHtml(s) {
      return s.replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }
    async function loadMessages() {
      const res = await fetch(`?room=${encodeURIComponent(room)}&fetch=1`);
      const data = await res.json();
      box.innerHTML = data.map(m =>
        `<div class="msg"><span class="time">[${escapeHtml(m.created_at)}]</span> <span class="nick">${escapeHtml(m.nickname)}:</span> ${escapeHtml(m.message)}</div>`
      ).join('');
      box.scrollTop = box.scrollHeight;
    }
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nickname = nickInput.value.trim();
      const message = textInput.value.trim();
      if (!nickname || !message) return;
      localStorage.setItem('chat_nick', nickname);
      const body = new URLSearchParams({ room, nickname, message });
      const res = await fetch(`?room=${encodeURIComponent(room)}`, { method: 'POST', body });
      if (res.ok) { textInput.value = ''; await loadMessages(); }
    });
    loadMessages();
    setInterval(loadMessages, 3000);
  </script>
</body>
</html>
