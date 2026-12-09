<?php
// Удалите этот файл после создания администратора. Запускайте только локально.
require 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $hash=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $role='admin';$first='Администратор';$last='Клиники';$email=trim($_POST['email']);$phone='';
 $s=$db->prepare("INSERT INTO users(role,first_name,last_name,email,phone,password_hash,is_active) VALUES(?,?,?,?,?,?,1)");
 $s->bind_param('ssssss',$role,$first,$last,$email,$phone,$hash);$s->execute();echo 'Администратор создан. Удалите create_admin.php.';exit;
}?>
<form method="post"><h2>Первичное создание администратора</h2><input name="email" type="email" placeholder="Email" required><input name="password" type="password" minlength="12" placeholder="Пароль (12+ символов)" required><button>Создать</button></form>