<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Yalnız POST sorğusu qəbul edilir.');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    exit('İstifadəçi adı və şifrə boş ola bilməz.');
}

$stmt = $pdo->prepare(
    'SELECT id, username, password_hash, points FROM users WHERE username = :username LIMIT 1'
);
$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    exit('İstifadəçi adı və ya şifrə yanlışdır.');
}

session_regenerate_id(true);

$_SESSION['user_id']  = (int) $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['points']   = (int) $user['points'];

header('Location: /rooms.php');
exit;
