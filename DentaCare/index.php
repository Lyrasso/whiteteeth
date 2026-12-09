<?php require 'config.php'; if(me()) go(); $navCurrent='index'; ?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Здоровье рядом — стоматологическая клиника</title><script>document.documentElement.classList.add('js')</script><link rel="stylesheet" href="assets/style.css"><link rel="stylesheet" href="assets/landing.css"></head><body class="public-page lock">
<div id="splash" aria-hidden="true"><b>0</b><small>ЗДОРОВЬЕ РЯДОМ</small></div>
<?php include 'includes/public-nav.php'; ?>
<main>
<section class="lp-hero" data-reveal>
  <div class="eyebrow rv">СОВРЕМЕННАЯ СТОМАТОЛОГИЯ</div>
  <h1 class="rv">Здоровье <em>рядом</em></h1>
  <div class="lp-hero-row">
    <p class="rv">Профессиональная стоматологическая помощь и удобное управление визитами онлайн. Вся забота о здоровье зубов — в одном пространстве.</p>
    <div class="lp-actions rv"><a class="btn" href="register.php">Записаться онлайн <span>→</span></a><a class="text-link" href="doctors.php">Познакомиться с врачами ↗</a></div>
  </div>
</section>
<section class="lp-sec" data-reveal><div class="mosaic m-a">
  <article class="mask edge c1 rv"><span class="tag">ЗАБОТА</span><div class="gl"><h3>Забота на каждом этапе</h3><p>От первой консультации до результата.</p></div></article>
  <article class="mask c2 rv"><span class="ico">✓</span><div class="gl"><h3>Удобная запись</h3></div></article>
  <article class="mask edge c3 rv"><span class="ico">✓</span><h3>Команда специалистов</h3></article>
  <article class="mask c4 rv"><span class="ico">✓</span><div class="gl"><h3>История лечения</h3><p>Результаты приёмов и рекомендации врача — всегда под рукой.</p></div></article>
</div></section>
<section class="lp-sec" data-reveal><div class="mosaic m-b">
  <article class="mask c1 rv"><span class="tag">ПОЧЕМУ ЗДОРОВЬЕ РЯДОМ</span><span class="ico">＋</span><div class="gl"><h3>Онлайн-запись</h3><p>Выбирайте врача и отправляйте заявку в удобное время.</p></div></article>
  <article class="mask edge c2 rv"><span class="ico">♡</span><h3>Медицинская карта</h3><p>Храните важные сведения о здоровье в личном кабинете.</p></article>
  <article class="mask c3 rv"><span class="ico">◷</span><div class="gl"><h3>История лечения</h3><p>Просматривайте результаты приёмов и рекомендации врача.</p></div></article>
</div></section>
<section class="lp-login" id="login" data-reveal><div class="rv"><div class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</div><h2>Рады видеть вас в <em>Здоровье рядом</em></h2><p>Войдите в систему, чтобы управлять записями и профилем.</p><a href="register.php" class="text-link">Ещё нет аккаунта? Зарегистрироваться →</a></div>
<div class="auth-card rv"><h2>Вход в систему</h2><?php if(isset($_GET['error'])):?><div class="alert">Неверный логин или пароль</div><?php endif;?><?php if(($_GET['registered']??'')==='doctor'):?><div class="notice">Регистрация прошла успешно. Теперь можно войти.</div><?php endif;?><form method="post" action="login.php"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><label>Электронная почта</label><input name="email" type="email" required placeholder="name@example.com"><label>Пароль</label><input name="password" type="password" required placeholder="Ваш пароль"><button class="btn full">Войти в кабинет <span>→</span></button></form><p class="muted center">Впервые у нас? <a href="register.php">Создать аккаунт</a></p></div></section>
</main><footer class="public-footer">© <?=date('Y')?> Здоровье рядом · Забота о вашей улыбке</footer><script src="assets/landing.js"></script></body></html>
