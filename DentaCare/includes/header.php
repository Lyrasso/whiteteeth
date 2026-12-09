<?php
$role=me()['role']; $user=me();
$nav=[
'patient'=>[
 ['dashboard.php','Обзор','▦'],['patient-booking.php','Записаться','＋'],['patient-appointments.php','Мои записи','▤'],['medical-card.php','Медицинская карта','♡'],['patient-history.php','История лечения','◷'],['profile.php','Мой профиль','♙']],
'doctor'=>[
 ['dashboard.php','Обзор','▦'],['doctor-calendar.php','Календарь приёмов','▦'],['doctor-requests.php','Заявки и приёмы','▤'],['doctor-patients.php','Мои пациенты','♧'],['doctor-record.php','Запись о лечении','＋'],['profile.php','Мой профиль','♙']],
'admin'=>[
 ['dashboard.php','Обзор','▦'],['admin-calendar.php','Календарь записей','▦'],['admin-appointments.php','Все записи','▤'],['admin-doctors.php','Врачи','♙'],['admin-patients.php','Пациенты','♧'],['profile.php','Мой профиль','♙']]
];
$roleNames=['patient'=>'Пациент','doctor'=>'Врач','admin'=>'Администратор'];
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($pageTitle)?> — Здоровье рядом</title><link rel="stylesheet" href="assets/style.css"></head><body class="workspace">
<aside class="sidebar"><a class="logo" href="dashboard.php"><span>✚</span> Здоровье рядом</a><div class="side-label">МЕНЮ</div><nav><?php foreach($nav[$role] as $item):?><a class="side-link <?=($activePage===$item[0]?'active':'')?>" href="<?=e($item[0])?>"><span class="nav-ico"><?=e($item[2])?></span><?=e($item[1])?></a><?php endforeach;?></nav><div class="side-bottom"><div class="user-mini"><div class="avatar"><?=e(mb_substr($user['first_name'],0,1))?></div><div><b><?=e($user['first_name'].' '.$user['last_name'])?></b><small><?=$roleNames[$role]?></small></div></div><a class="side-link" href="logout.php"><span class="nav-ico">↪</span>Выйти</a></div></aside>
<div class="workspace-main"><header class="workspace-top"><div><div class="eyebrow">ЗДОРОВЬЕ РЯДОМ / <?=mb_strtoupper($roleNames[$role])?></div><h1><?=e($pageTitle)?></h1><p class="muted"><?=e($pageDescription)?></p></div><div class="top-right"><span class="role-chip"><?=$roleNames[$role]?></span><span class="avatar"><?=e(mb_substr($user['first_name'],0,1))?></span></div></header>
<?php if(!empty($_SESSION['flash'])): ?><div class="notice"><?=e($_SESSION['flash'])?></div><?php unset($_SESSION['flash']); endif; ?>
