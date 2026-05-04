<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=orders_' . date('Ymd_His') . '.csv');
$out=fopen('php://output','w');
fputcsv($out,['Order Code','Customer','Contact','Total','Payment Status','Order Status','Created At']);
foreach($pdo->query('SELECT * FROM orders ORDER BY created_at DESC') as $o){
    fputcsv($out,[$o['order_code'],$o['customer_name'],$o['contact_number'],$o['total_amount'],$o['payment_status'],$o['order_status'],$o['created_at']]);
}
fclose($out);
?>