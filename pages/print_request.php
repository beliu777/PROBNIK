<?php
require __DIR__ . '/../helpers/db.php';
User::requireAuth();
$id = (int)($_GET['id'] ?? 0);
$st = Database::get()->prepare(
    'SELECT r.*, c.name_course, p.name AS payment_name, s.name_status, u.fio, u.login
     FROM requests r
     JOIN courses c ON c.id_course = r.course_id
     JOIN payments p ON p.id_payment = r.payment_id
     JOIN statuses s ON s.id_status = r.status_id
     JOIN users u ON u.id_user = r.user_id
     WHERE r.id_request = ? AND r.user_id = ?'
);
$st->execute([$id, $_SESSION['user']['id_user']]);
$r = $st->fetch();
if (!$r) { http_response_code(404); exit('Заявка не найдена'); }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<title>Карточка заявки №<?= $r['id_request'] ?></title>
<style>
  @page { size: A4; margin: 20mm; }
  body { font-family: "Segoe UI", Arial, sans-serif; color: #1e293b; }
  h1 { color: #1e293b; border-bottom: 3px solid #f59e0b; padding-bottom: 8px; }
  table { width: 100%; border-collapse: collapse; margin-top: 20px; }
  td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
  td:first-child { font-weight: 600; width: 40%; color: #1e293b; }
  @media print { .no-print { display: none; } body { margin: 0; } }
</style>
</head>
<body>
  <button class="no-print" onclick="window.print()"
          style="background:#f59e0b;color:#0f172a;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;margin-bottom:16px;font-weight:700">
    Сохранить как PDF (Ctrl+P)
  </button>
  <h1>Карточка заявки №<?= $r['id_request'] ?></h1>
  <table>
    <tr><td>Пользователь</td><td><?= htmlspecialchars($r['fio']) ?> (<?= htmlspecialchars($r['login']) ?>)</td></tr>
    <tr><td>Курс</td><td><?= htmlspecialchars($r['name_course']) ?></td></tr>
    <tr><td>Дата начала обучения</td><td><?= date('d.m.Y', strtotime($r['date_start'])) ?></td></tr>
    <tr><td>Способ оплаты</td><td><?= htmlspecialchars($r['payment_name']) ?></td></tr>
    <tr><td>Статус</td><td><?= htmlspecialchars($r['name_status']) ?></td></tr>
  </table>
</body>
</html>