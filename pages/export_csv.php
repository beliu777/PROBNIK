<?php
require __DIR__ . '/../helpers/db.php';
User::requireAdmin();

$rows = Request::all(null, 100000, 0);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="requests.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['id_request','user_login','course','date_start','payment','status']);
foreach ($rows as $r) {
    fputcsv($out, [
        $r['id_request'], $r['login'], $r['name_course'],
        $r['date_start'], $r['payment_name'], $r['name_status']
    ]);
}
fclose($out);
exit;