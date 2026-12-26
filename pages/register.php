<?php
require __DIR__ . '/../helpers/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $fio   = trim($_POST['fio'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    foreach ([
        Validator::login($login), Validator::password($pass),
        Validator::fio($fio), Validator::phone($phone), Validator::email($email)
    ] as $e) if ($e) $errors[] = $e;

    if (!$errors && User::loginExists($login)) $errors[] = 'Логин уже занят';

    if (!$errors) {
        User::register(['login'=>$login,'password'=>$pass,'fio'=>$fio,'phone'=>$phone,'email'=>$email]);
        header('Location: ./login.php?registered=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Регистрация</title>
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
    <a href="./login.php">Вход</a>
  </nav>
</header>
<main class="container">
  <div class="card fade-in">
    <h1>Регистрация</h1>
    <?php foreach ($errors as $e): ?>
      <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>
    <form method="post">
      <div class="form-group"><label>Логин</label><input name="login" required></div>
      <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
      <div class="form-group"><label>ФИО</label><input name="fio" required></div>
      <div class="form-group"><label>Телефон</label><input name="phone" placeholder="8(999)999-99-99" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <button class="btn" type="submit">Зарегистрироваться</button>
    </form>
    <p style="margin-top:12px">Уже есть аккаунт? <a href="./login.php">Войти</a></p>
  </div>
</main>
<footer class="bottom">
  <div class="footer-inner">
    <div><h4>Название_портала</h4><p>Портал дополнительного профессионального образования</p></div>
    <div><h4>Навигация</h4><p><a href="./index.php">Главная</a></p><p><a href="./login.php">Вход</a></p></div>
    <div><h4>Контакты</h4><p>admin@test.ru</p><p>8(999)999-99-99</p></div>
    <div class="copy">© <?= date('Y') ?> Название_портала. Все права защищены.</div>
  </div>
</footer>
</body>
</html>