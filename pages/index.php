<?php
require __DIR__ . '/../helpers/db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Название_портала — Главная</title>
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
    <?php if (!empty($_SESSION['user'])): ?>
      <?php if ((int)$_SESSION['user']['role_id'] === 2): ?>
        <a href="./admin.php">Админ-панель</a>
      <?php else: ?>
        <a href="./requests.php">Мои заявки</a>
        <a href="./create_request.php">Новая заявка</a>
      <?php endif; ?>
      <a href="./logout.php">Выход</a>
    <?php else: ?>
      <a href="./login.php">Вход</a>
      <a href="./register.php">Регистрация</a>
    <?php endif; ?>
  </nav>
</header>

<main class="container">
  <div class="slider">
    <img src="../media/a97562fb0f8c9da8a700b83fecad2ac6.jpg" alt="Обучение 1">
    <img src="../media/close-up-image-programer-working-his-desk-office-870x870.jpg" alt="Обучение 2">
    <img src="../media/fb055df2af491faf6fecf850a1f517b1.png" alt="Обучение 3">
    <button class="prev" aria-label="Назад">‹</button>
    <button class="next" aria-label="Вперёд">›</button>
  </div>

  <div class="card fade-in">
    <h1>Добро пожаловать на Название_портала</h1>
    <p style="margin-bottom:12px">
      Портал предназначен для подачи заявок на обучение по программам
      дополнительного профессионального образования. Зарегистрируйтесь,
      выберите курс, укажите желаемую дату начала и способ оплаты —
      заявка поступит на рассмотрение администратору.
    </p>

    <h2>Как это работает</h2>
    <ol style="margin:10px 0 16px 20px;line-height:1.8">
      <li>Пройдите <a href="./register.php">регистрацию</a> или <a href="./login.php">войдите</a> в систему.</li>
      <li>На странице <a href="./create_request.php">«Новая заявка»</a> выберите курс, дату начала и способ оплаты.</li>
      <li>Отслеживайте статус заявки в <a href="./requests.php">личном кабинете</a>.</li>
      <li>После завершения обучения оставьте отзыв о качестве услуг.</li>
    </ol>

    <h2>Доступные курсы</h2>
    <table>
      <tr><th>Курс</th><th>Описание</th></tr>
      <?php foreach (Request::courses() as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['name_course']) ?></td>
        <td>Программа дополнительного профессионального образования</td>
      </tr>
      <?php endforeach; ?>
    </table>

    <?php if (empty($_SESSION['user'])): ?>
      <p style="margin-top:16px">
        <a class="btn" href="./register.php">Зарегистрироваться</a>
        <a class="btn btn-outline" href="./login.php">Войти</a>
      </p>
    <?php endif; ?>
  </div>
</main>

<footer class="bottom">
  <div class="footer-inner">
    <div>
      <h4>Название_портала</h4>
      <p>Портал дополнительного профессионального образования</p>
    </div>
    <div>
      <h4>Навигация</h4>
      <p><a href="./index.php">Главная</a></p>
      <p><a href="./login.php">Вход</a></p>
      <p><a href="./register.php">Регистрация</a></p>
    </div>
    <div>
      <h4>Контакты</h4>
      <p>admin@test.ru</p>
      <p>8(999)999-99-99</p>
    </div>
    <div class="copy">© <?= date('Y') ?> Название_портала. Все права защищены.</div>
  </div>
</footer>

<script src="../scripts/slider.js"></script>
</body>
</html>
