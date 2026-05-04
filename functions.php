<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money($amount): string { return '₱' . number_format((float)$amount, 2); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function base_url(string $path = ''): string { return APP_URL . '/' . ltrim($path, '/'); }

function upload_url(?string $path): string {
    if (!$path) return base_url('assets/images/placeholder.svg');
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    return base_url(ltrim($path, '/'));
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('Invalid request token. Please refresh the page and try again.');
    }
}
function is_admin_logged_in(): bool { return isset($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin_logged_in()) redirect(base_url('admin/login.php')); }

function get_settings(PDO $pdo): array {
    $defaults = [
        'business_name' => 'Ukay Chic Closet',
        'business_logo' => null,
        'business_contact' => '',
        'business_address' => '',
        'delivery_fee' => 50,
        'opening_hours' => '9:00 AM - 6:00 PM',
        'customer_theme' => 'pastel',
        'customer_background_image' => null,
        'admin_theme' => 'warm'
    ];

    $row = $pdo->query('SELECT * FROM settings ORDER BY id ASC LIMIT 1')->fetch();
    return $row ? array_merge($defaults, $row) : $defaults;
}

function clean_theme(?string $theme, array $allowed, string $default): string {
    $theme = strtolower(trim((string)$theme));
    return in_array($theme, $allowed, true) ? $theme : $default;
}
function get_gcash_settings(PDO $pdo): array {
    $row = $pdo->query('SELECT * FROM gcash_settings ORDER BY id ASC LIMIT 1')->fetch();
    return $row ?: [
        'gcash_name' => '',
        'gcash_number' => '',
        'gcash_qr' => null,
        'payment_gateway' => 'paymongo',
        'mode' => 'test'
    ];
}

function safe_upload(array $file, string $targetFolder): ?string {
    if (empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed.');
    if (($file['size'] ?? 0) > MAX_UPLOAD_SIZE) throw new RuntimeException('Image must be 5MB or smaller.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES)) throw new RuntimeException('Only JPG, PNG, WEBP, and GIF images are allowed.');
    $ext = ALLOWED_IMAGE_TYPES[$mime];
    $folder = dirname(__DIR__) . '/' . trim($targetFolder, '/');
    if (!is_dir($folder)) mkdir($folder, 0775, true);
    $name = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = $folder . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) throw new RuntimeException('Cannot save uploaded file.');
    return trim($targetFolder, '/') . '/' . $name;
}

function cart_items(PDO $pdo): array {
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $items = [];
    foreach ($cart as $productId => $qty) {
        $stmt = $pdo->prepare('SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id = ? AND p.status = "Available"');
        $stmt->execute([(int)$productId]);
        $product = $stmt->fetch();
        if (!$product) continue;
        $qty = max(1, min((int)$qty, max(1, (int)$product['stock'])));
        $product['quantity'] = $qty;
        $product['line_total'] = $qty * (float)$product['price'];
        $items[] = $product;
    }
    return $items;
}
function cart_subtotal(PDO $pdo): float {
    return array_sum(array_map(fn($item) => (float)$item['line_total'], cart_items($pdo)));
}
function generate_order_code(PDO $pdo): string {
    $year = date('Y');
    $stmt = $pdo->prepare('SELECT COUNT(*) + 1 AS next_no FROM orders WHERE YEAR(created_at) = ?');
    $stmt->execute([$year]);
    $next = (int)$stmt->fetchColumn();
    return 'MCORD-' . $year . '-' . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
}
function create_notification(PDO $pdo, int $orderId, string $message): void {
    $stmt = $pdo->prepare('INSERT INTO notifications(order_id, message, status, created_at) VALUES(?, ?, "unread", NOW())');
    $stmt->execute([$orderId, $message]);
}

function create_paymongo_checkout(array $order, array $items): array {
    if (PAYMONGO_SECRET_KEY === '') return ['ok' => false, 'message' => 'Missing PAYMONGO_SECRET_KEY in .env.'];

    $lineItems = [];
    foreach ($items as $item) {
        $lineItems[] = [
            'currency' => 'PHP',
            'amount' => (int)round(((float)$item['price']) * 100),
            'name' => substr($item['product_name'], 0, 120),
            'quantity' => (int)$item['quantity']
        ];
    }
    if ((float)$order['delivery_fee'] > 0) {
        $lineItems[] = ['currency' => 'PHP', 'amount' => (int)round(((float)$order['delivery_fee']) * 100), 'name' => 'Delivery Fee', 'quantity' => 1];
    }

    $payload = [
        'data' => [
            'attributes' => [
                'send_email_receipt' => false,
                'show_description' => true,
                'show_line_items' => true,
                'description' => APP_NAME . ' Order ' . $order['order_code'],
                'payment_method_types' => ['gcash'],
                'line_items' => $lineItems,
                'success_url' => base_url('payment_success.php?order=' . urlencode($order['order_code'])),
                'cancel_url' => base_url('payment_failed.php?order=' . urlencode($order['order_code'])),
                'reference_number' => $order['order_code'],
                'metadata' => [
                    'order_code' => $order['order_code'],
                    'order_id' => (string)$order['id'],
                    'customer_name' => $order['customer_name']
                ]
            ]
        ]
    ];

    $ch = curl_init('https://api.paymongo.com/v1/checkout_sessions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_USERPWD => PAYMONGO_SECRET_KEY . ':',
        CURLOPT_TIMEOUT => 30,
    ]);
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) return ['ok' => false, 'message' => $error ?: 'PayMongo request failed.'];
    $json = json_decode($response, true);
    if ($code < 200 || $code >= 300) return ['ok' => false, 'message' => $json['errors'][0]['detail'] ?? 'PayMongo error.', 'raw' => $json];

    return [
        'ok' => true,
        'checkout_id' => $json['data']['id'] ?? '',
        'checkout_url' => $json['data']['attributes']['checkout_url'] ?? '',
        'raw' => $json,
    ];
}

function mark_order_paid_by_reference(PDO $pdo, string $reference, ?string $paymentId = null): void {
    $stmt = $pdo->prepare('SELECT id FROM orders WHERE order_code = ? LIMIT 1');
    $stmt->execute([$reference]);
    $orderId = $stmt->fetchColumn();
    if (!$orderId) return;
    $pdo->prepare('UPDATE orders SET payment_status = "Paid" WHERE id = ?')->execute([$orderId]);
    $pdo->prepare('UPDATE payments SET status = "Paid", payment_reference = COALESCE(NULLIF(?, ""), payment_reference), paid_at = NOW() WHERE order_id = ? ORDER BY id DESC LIMIT 1')->execute([$paymentId, $orderId]);
    create_notification($pdo, (int)$orderId, 'Payment received for order ' . $reference . '.');
}

function latest_orders(PDO $pdo, int $limit = 8): array {
    $stmt = $pdo->prepare('SELECT * FROM orders ORDER BY created_at DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
?>