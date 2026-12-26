<?php
require __DIR__ . '/../helpers/db.php';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = User::auth(trim($_POST['login'] ?? ''), $_POST['password'] ?? '');
    if ($u) {
        $_SESSION['user'] = $u;
        header('Location: ' . ((int)$u['role_id'] === 2 ? './admin.php' : './requests.php'));
        exit;
    }
    $error = 'Неверный логин или пароль';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Вход</title>
<link rel="stylesheet" href="../styles/style.css">
</head>
<body>
<header class="top">
  <a class="logo" href="./index.php">
    <img src="../media/image.jpeg" alt="Логотип">
    <span>Название_портала</span>
  </a>
  <nav>
    <a href="./index.php">Главная</a>
    <a href="./register.php">Регистрация</a>
  </nav>
</header>
<main class="container">
  <div class="card fade-in">
    <h1>Авторизация</h1>
    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-ok">Регистрация успешна. Войдите.</div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="form-group"><label>Логин</label><input name="login" required></div>
      <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
      <button class="btn" type="submit">Войти</button>
    </form>
    <p style="margin-top:12px">Нет аккаунта? <a href="./register.php">Зарегистрироваться</a></p>
  </div>
</main>
<footer class="bottom">
  <div class="footer-inner">
    <div><h4>Название_портала</h4><p>Портал дополнительного профессионального образования</p></div>
    <div><h4>Навигация</h4><p><a href="./index.php">Главная</a></p><p><a href="./register.php">Регистрация</a></p></div>
    <div><h4>Контакты</h4><p>admin@test.ru</p><p>8(999)999-99-99</p></div>
    <div class="copy">© <?= date('Y') ?> Название_портала. Все права защищены.</div>
  </div>
</footer>
</body>
</html>