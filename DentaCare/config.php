<?php
declare(strict_types=1);
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$DB_HOST='localhost'; $DB_USER='root'; $DB_PASS=''; $DB_NAME='dentacare_db';
try { $db=new mysqli($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME); $db->set_charset('utf8mb4'); }
catch(Throwable $e) { http_response_code(500); exit('Не удалось подключиться к базе. Импортируйте database.sql и проверьте config.php.'); }
function e($v): string { return htmlspecialchars((string)($v ?? ''),ENT_QUOTES,'UTF-8'); }
function me(): ?array { return $_SESSION['user'] ?? null; }
function need_login(): void { global $db; if(!me()){header('Location: index.php');exit;} $uid=(int)me()['id']; $q=$db->prepare('SELECT is_active,role FROM users WHERE id=?'); $q->bind_param('i',$uid); $q->execute(); $current=$q->get_result()->fetch_assoc(); if(!$current || !(int)$current['is_active'] || $current['role']!==me()['role']){$_SESSION=[];session_destroy();header('Location: index.php?error=1');exit;} }
function need_role(string ...$roles): void { need_login(); if(!in_array(me()['role'],$roles,true)){http_response_code(403);exit('Недостаточно прав');} }
function go(string $url='dashboard.php'): never { header("Location: $url"); exit; }
function flash(string $m): void { $_SESSION['flash']=$m; }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if(!hash_equals(csrf(),$_POST['csrf']??'')){http_response_code(400);exit('Ошибка проверки формы');} }

function appointment_status_label(string $status): string { return ['pending'=>'Ожидает подтверждения','confirmed'=>'Подтверждена','completed'=>'Завершена','cancelled'=>'Отменена','rejected'=>'Отклонена'][$status] ?? $status; }
function require_appointment_access(mysqli $db,int $appointmentId,array $user): array {
 $q=$db->prepare('SELECT * FROM appointments WHERE id=?'); $q->bind_param('i',$appointmentId); $q->execute(); $a=$q->get_result()->fetch_assoc();
 if(!$a || ($user['role']==='patient' && (int)$a['patient_id']!==(int)$user['id']) || ($user['role']==='doctor' && (int)$a['doctor_id']!==(int)$user['id']) || !in_array($user['role'],['admin','doctor','patient'],true)){http_response_code(403);exit('Нет доступа к этой записи');} return $a;
}
