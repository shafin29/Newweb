<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$type = $_GET['type'] ?? '';
$map = [
    'experts' => ['table' => 'experts', 'cols' => ['id','name','linkedin','email','experience','created_at']],
    'contacts' => ['table' => 'contacts', 'cols' => ['id','name','email','message','created_at']],
    'unsubscribers' => ['table' => 'unsubscribers', 'cols' => ['id','email','created_at']],
];
if (!isset($map[$type])) exit('Invalid export type');
$cfg = $map[$type];
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $type . '-' . date('Ymd-His') . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, $cfg['cols']);
$stmt = getPDO()->query('SELECT ' . implode(',', $cfg['cols']) . ' FROM ' . $cfg['table'] . ' ORDER BY id DESC');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($out, $row);
}
fclose($out);
exit;
