<?php
require __DIR__ . '/../helpers/db.php';
User::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_status'])) {
    Request::setStatus((int)$_POST['request_id'], (int)$_POST['status_id']);
    header('Location: ./admin.php?saved=1');
    exit;
}

$statusFilter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$total = Request::countAll($statusFilter ?: null);
$pages = max(1, ceil($total / $perPage));
$list = Request::all($statusFilter ?: null, $perPage, ($page - 1) * $perPage);
$statuses = Request::statuses();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Админ-панель</title>
<link rel="stylesheet" href="../styles/style.css">
</head>
<body>
<header class="top">
  <a class="logo" href="./index.php">
    <img src="../media/image.jpeg" alt="Логотип">
    <span>Название_портала — Админ</span>
  </a>
  <nav>
    <a href="./index.php">Главная</a>
    <a href="./logout.php">Выход</a>
  </nav>
</header>
<main class="container">
  <div class="card fade-in">
    <h1>Все заявки</h1>
    <?php if (isset($_GET['saved'])): ?><div class="alert alert-ok">Статус обновлён</div><?php endif; ?>
    <?php if (isset($_GET['imported'])): ?><div class="alert alert-ok">Импортировано строк: <?= (int)$_GET['imported'] ?></div><?php endif; ?>
    <?php if (isset($_GET['err'])): ?><div class="alert alert-error"><?= htmlspecialchars($_GET['err']) ?></div><?php endif; ?>

    <form method="get" style="display:flex;gap:10px;align-items:center;margin-bottom:10px;flex-wrap:wrap">
      <label>Фильтр по статусу:</label>
      <select name="status" onchange="this.form.submit()" style="width:auto;min-width:200px">
        <option value="">Все</option>
        <?php foreach ($statuses as $s): ?>
          <option value="<?= $s['id_status'] ?>" <?= $statusFilter == $s['id_status'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['name_status']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <a class="btn btn-outline" href="./export_csv.php">Экспорт в CSV</a>
    </form>

    <form method="post" action="./import_csv.php" enctype="multipart/form-data"
          style="margin-bottom:14px;display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <input type="file" name="csv" accept=".csv" style="width:auto">
      <button class="btn" type="submit">Импорт из CSV</button>
    </form>

    <table>
      <tr><th>№</th><th>Пользователь</th><th>Курс</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Отзыв</th><th>Изменить</th></tr>
      <?php foreach ($list as $r): ?>
      <?php $hasReview = !empty($r['review_id']); ?>
      <tr>
        <td><?= (int)$r['id_request'] ?></td>
        <td><?= htmlspecialchars($r['fio']) ?><br><span class="muted"><?= htmlspecialchars($r['login']) ?></span></td>
        <td><?= htmlspecialchars($r['name_course']) ?></td>
        <td><?= date('d.m.Y', strtotime($r['date_start'])) ?></td>
        <td><?= htmlspecialchars($r['payment_name']) ?></td>
        <td><span class="badge"><?= htmlspecialchars($r['name_status']) ?></span></td>
        <td>
          <?php if ($hasReview): ?>
            <div class="review-box"><div class="review-text"><?= nl2br(htmlspecialchars($r['review_comment'] ?? '')) ?></div></div>
          <?php else: ?>
            <span class="muted">—</span>
          <?php endif; ?>
        </td>
        <td>
          <form method="post" style="display:flex;gap:6px;flex-wrap:wrap">
            <input type="hidden" name="request_id" value="<?= $r['id_request'] ?>">
            <input type="hidden" name="set_status" value="1">
            <select name="status_id" style="width:auto">
              <?php foreach ($statuses as $s): ?>
              <option value="<?= $s['id_status'] ?>" <?= $r['status_id'] == $s['id_status'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['name_status']) ?>
              </option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-sm" type="submit">OK</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>

    <div class="pagination">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="btn <?= $i == $page ? '' : 'btn-outline' ?> btn-sm"
           href="?page=<?= $i ?><?= $statusFilter ? '&status=' . urlencode($statusFilter) : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>
</main>
<footer class="bottom">
  <div class="footer-inner">
    <div><h4>Название_портала</h4><p>Портал дополнительного профессионального образования</p></div>
    <div><h4>Навигация</h4><p><a href="./index.php">Главная</a></p></div>
    <div><h4>Контакты</h4><p>admin@test.ru</p><p>8(999)999-99-99</p></div>
    <div class="copy">© <?= date('Y') ?> Название_портала. Все права защищены.</div>
  </div>
</footer>
</body>
</html>