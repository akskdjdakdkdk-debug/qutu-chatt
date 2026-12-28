<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Yalnız POST sorğusu qəbul edilir.');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || strlen($password) < 6) {
    exit('İstifadəçi adı və ən az 6 simvollu şifrə daxil edin.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (username, password_hash) VALUES (:username, :hash)'
);
$stmt->execute([
    'username' => $username,
    'hash'     => $hash,
]);

echo 'Qeydiyyat tamamlandı.';
