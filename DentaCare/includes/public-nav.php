<?php
// Общая навигация публичных страниц. Перед подключением задайте $navCurrent (index|doctors|services).
$navCurrent = $navCurrent ?? '';
$links = ['index'=>['index.php','Главная'],'doctors'=>['doctors.php','Врачи'],'services'=>['services.php','Услуги']];
?>
<header class="dn" id="dn">
  <a class="logo" href="index.php">✚ Здоровье рядом</a>
  <button class="dn-burger" id="dnBurger" type="button" aria-label="Меню" aria-expanded="false" aria-controls="dnPanel"><i></i><i></i><i></i></button>
  <div class="dn-backdrop" id="dnBackdrop"></div>
  <div class="dn-panel" id="dnPanel">
    <nav class="dn-links">
      <?php foreach($links as $k=>$l): ?><a class="<?= $navCurrent===$k?'current':'' ?>" href="<?= $l[0] ?>"><?= $l[1] ?></a><?php endforeach; ?>
    </nav>
    <div class="dn-actions"><a href="register.php">Регистрация</a><a class="btn small-btn" href="index.php#login">Войти</a></div>
  </div>
</header>
