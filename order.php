<?php
// ============================================
// SVV Oil Stores — Order Processing API
// ============================================
require_once __DIR__ . '/config.php';
jsonHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST; // fallback for form-encoded
}

// ---- Validate required fields ----
$required = ['customer_name','mobile','product_id','quantity','street','district','state','pincode'];
foreach ($required as $field) {
    if (empty($input[$field])) {
        echo json_encode(['success' => false, 'message' => "Field '$field' is required."]);
        exit;
    }
}

// ---- Sanitize ----
$customerName = clean($input['customer_name']);
$mobile       = preg_replace('/\D/', '', $input['mobile']);
$productId    = (int)$input['product_id'];
$quantity     = (float)$input['quantity'];
$street       = clean($input['street']);
$district     = clean($input['district']);
$state        = clean($input['state']);
$pincode      = preg_replace('/\D/', '', $input['pincode']);
$notes        = isset($input['notes']) ? clean($input['notes']) : '';

// ---- Validate phone ----
if (strlen($mobile) < 10) {
    echo json_encode(['success' => false, 'message' => 'Enter a valid mobile number.']);
    exit;
}

// ---- Validate quantity ----
if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Quantity must be greater than 0.']);
    exit;
}

$db = getDB();

// ---- Fetch product ----
$stmt = $db->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found.']);
    exit;
}

// ---- Compute totals ----
$productTotal    = round($product['price_per_unit'] * $quantity, 2);
$deliveryCharge  = (strtolower(trim($district)) === 'cuddalore') ? DELIVERY_LOCAL : DELIVERY_OUTSIDE;
$grandTotal      = $productTotal + $deliveryCharge;

// ---- Generate Order ID ----
$orderId = generateOrderID();

// ---- Insert order ----
try {
    $insert = $db->prepare("
        INSERT INTO orders
            (order_id, customer_name, mobile, product_id, product_name, quantity, unit,
             unit_price, product_total, delivery_charge, grand_total,
             street, district, state, pincode, notes)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    $insert->execute([
        $orderId, $customerName, $mobile, $productId, $product['name'],
        $quantity, $product['unit'],
        $product['price_per_unit'], $productTotal, $deliveryCharge, $grandTotal,
        $street, $district, $state, $pincode, $notes
    ]);

    echo json_encode([
        'success'        => true,
        'order_id'       => $orderId,
        'product_name'   => $product['name'],
        'quantity'       => $quantity,
        'unit'           => $product['unit'],
        'product_total'  => $productTotal,
        'delivery'       => $deliveryCharge,
        'grand_total'    => $grandTotal,
        'upi_id'         => UPI_ID,
        'shop_name'      => SHOP_NAME,
        'message'        => 'Order placed successfully!'
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to save order. Please try again.']);
}
