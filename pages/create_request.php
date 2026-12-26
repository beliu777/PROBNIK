<?php
require __DIR__ . '/../helpers/db.php';
User::requireAuth();
$courses = Request::courses();
$payments = Request::payments();
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid = (int)($_POST['course_id'] ?? 0);
    $pid = (int)($_POST['payment_id'] ?? 0);
    $date = $_POST['date_start'] ?? '';
    if ($cid && $pid && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        Request::create((int)$_SESSION['user']['id_user'], $cid, $date, $pid);
        header('Location: ./requests.php');
        exit;
    }
    $error = 'Заполните все поля корректно';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Новая заявка</title>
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
    <a href="./requests.php">Мои заявки</a>
    <a href="./logout.php">Выход</a>
  </nav>
</header>
<main class="container">
  <div class="card fade-in">
    <h1>Формирование заявки</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <form method="post">
      <div class="form-group">
        <label>Курс</label>
        <select name="course_id" required>
          <?php foreach ($courses as $c): ?>
          <option value="<?= $c['id_course'] ?>"><?= htmlspecialchars($c['name_course']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Желаемая дата начала (ДД.ММ.ГГГГ)</label>
        <input type="date" name="date_start" required>
      </div>
      <div class="form-group">
        <label>Способ оплаты</label>
        <select name="payment_id" required>
          <?php foreach ($payments as $p): ?>
          <option value="<?= $p['id_payment'] ?>"><?= htmlspecialchars($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn" type="submit">Отправить</button>
    </form>
  </div>
</main>
<footer class="bottom">
  <div class="footer-inner">
    <div><h4>Название_портала</h4><p>Портал дополнительного профессионального образования</p></div>
    <div><h4>Навигация</h4><p><a href="./index.php">Главная</a></p><p><a href="./requests.php">Мои заявки</a></p></div>
    <div><h4>Контакты</h4><p>admin@test.ru</p><p>8(999)999-99-99</p></div>
    <div class="copy">© <?= date('Y') ?> Название_портала. Все права защищены.</div>
  </div>
</footer>
</body>
</html>