<?php
// ============================================
// SVV Oil Stores — Payment Confirmation API
// ============================================
require_once __DIR__ . '/config.php';
jsonHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { $input = $_POST; }

$orderId       = clean($input['order_id']    ?? '');
$transactionId = clean($input['txn_id']      ?? '');
$status        = clean($input['status']      ?? 'success');
$amount        = (float)($input['amount']    ?? 0);

if (!$orderId) {
    echo json_encode(['success' => false, 'message' => 'Order ID missing.']);
    exit;
}

$db = getDB();

// Confirm order exists
$stmt = $db->prepare('SELECT id FROM orders WHERE order_id = ?');
$stmt->execute([$orderId]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Order not found.']);
    exit;
}

try {
    // Record payment
    $pay = $db->prepare("
        INSERT INTO payments (order_id, transaction_id, payment_method, amount, status, upi_ref)
        VALUES (?, ?, 'UPI', ?, ?, ?)
    ");
    $pay->execute([$orderId, $transactionId, $amount, $status, $transactionId]);

    // Update order payment status
    $payStatus = $status === 'success' ? 'paid' : 'failed';
    $orderStatus = $status === 'success' ? 'confirmed' : 'pending';

    $upd = $db->prepare("UPDATE orders SET payment_status = ?, status = ? WHERE order_id = ?");
    $upd->execute([$payStatus, $orderStatus, $orderId]);

    echo json_encode([
        'success'    => true,
        'order_id'   => $orderId,
        'pay_status' => $payStatus,
        'message'    => $status === 'success'
            ? 'Payment confirmed! Your order is being processed.'
            : 'Payment failed. Please try again.'
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Payment update failed.']);
}
