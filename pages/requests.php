<?php
require __DIR__ . '/../helpers/db.php';
User::requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_for'])) {
    $rid = (int)$_POST['review_for'];
    $comment = trim($_POST['comment'] ?? '');
    $uid = (int)$_SESSION['user']['id_user'];

    $st = Database::get()->prepare(
        'SELECT id_request FROM requests
         WHERE id_request = ? AND user_id = ? AND status_id = 3 AND review_id IS NULL'
    );
    $st->execute([$rid, $uid]);
    $ok = $st->fetch();

    if ($ok && $comment !== '') {
        Request::addReview($rid, $comment);
        header('Location: ./requests.php?reviewed=1');
        exit;
    }
    $error = 'Не удалось сохранить отзыв: заявка не найдена, не завершена или отзыв уже оставлен.';
}

$list = Request::byUser((int)$_SESSION['user']['id_user']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Мои заявки</title>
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
    <a href="./create_request.php">Новая заявка</a>
    <a href="./logout.php">Выход</a>
  </nav>
</header>
<main class="container">
  <div class="card fade-in">
    <h1>Мои заявки</h1>
    <?php if (isset($_GET['reviewed'])): ?>
      <div class="alert alert-ok">Отзыв сохранён</div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!$list): ?>
      <p>Заявок пока нет. <a href="./create_request.php">Создать</a></p>
    <?php else: ?>
    <table>
      <tr><th>№</th><th>Курс</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Действия</th></tr>
      <?php foreach ($list as $r): ?>
      <?php
        $isFinished = ((int)$r['status_id'] === 3);
        $hasReview  = !empty($r['review_id']);
      ?>
      <tr>
        <td><?= (int)$r['id_request'] ?></td>
        <td><?= htmlspecialchars($r['name_course']) ?></td>
        <td><?= date('d.m.Y', strtotime($r['date_start'])) ?></td>
        <td><?= htmlspecialchars($r['payment_name']) ?></td>
        <td><span class="badge"><?= htmlspecialchars($r['name_status']) ?></span></td>
        <td class="actions">
          <a class="btn btn-outline btn-sm"
             href="./print_request.php?id=<?= (int)$r['id_request'] ?>" target="_blank">Скачать PDF</a>
          <?php if ($isFinished && !$hasReview): ?>
            <form method="post" style="margin-top:6px">
              <input type="hidden" name="review_for" value="<?= (int)$r['id_request'] ?>">
              <textarea name="comment" placeholder="Ваш отзыв о качестве обучения" required></textarea>
              <button class="btn btn-sm" type="submit">Оставить отзыв</button>
            </form>
          <?php elseif ($hasReview): ?>
            <div class="review-box">
              <div class="review-title">Ваш отзыв:</div>
              <div class="review-text"><?= nl2br(htmlspecialchars($r['review_comment'] ?? '')) ?></div>
            </div>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php endif; ?>
  </div>
</main>
<footer class="bottom">
  <div class="footer-inner">
    <div><h4>Название_портала</h4><p>Портал дополнительного профессионального образования</p></div>
    <div><h4>Навигация</h4><p><a href="./index.php">Главная</a></p><p><a href="./create_request.php">Новая заявка</a></p></div>
    <div><h4>Контакты</h4><p>admin@test.ru</p><p>8(999)999-99-99</p></div>
    <div class="copy">© <?= date('Y') ?> Название_портала. Все права защищены.</div>
  </div>
</footer>
</body>
</html>