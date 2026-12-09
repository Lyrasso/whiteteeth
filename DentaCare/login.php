<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.php');
check_csrf();
$email = strtolower(trim($_POST['email'] ?? ''));
$pass = $_POST['password'] ?? '';
$s = $db->prepare("SELECT id,email,password_hash,role,first_name,last_name,is_active FROM users WHERE email=?");
$s->bind_param('s', $email);
$s->execute();
$u = $s->get_result()->fetch_assoc();

// Регистрация обычная: пациент и врач могут войти сразу после создания аккаунта.
if (!$u || !password_verify($pass, $u['password_hash'])) {
    go('index.php?error=1');
}
if (!(int)$u['is_active']) {
    go('index.php?error=1');
}

session_regenerate_id(true);
unset($u['password_hash']);
$_SESSION['user'] = $u;
go();
