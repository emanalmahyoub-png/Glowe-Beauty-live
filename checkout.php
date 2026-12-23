
<?php

header("Content-Type: application/json; charset=UTF-8");

include "database.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// إرسال الرد
function sendResponse($success, $message, $code = 200, $orderId = null) {
    http_response_code($code);

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "order_id" => $orderId
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// قراءة البيانات
$data = json_decode(file_get_contents("php://input"), true);

if (
    !is_array($data) ||
    empty($data["customer_name"]) ||
    empty($data["phone"]) ||
    empty($data["address"]) ||
    empty($data["payment_method"]) ||
    empty($data["cart"]) ||
    !is_array($data["cart"])
) {
    sendResponse(false, "Please complete all fields.");
}

// بيانات العميل
$customer = trim($data["customer_name"]);
$phone = trim($data["phone"]);
$address = trim($data["address"]);
$paymentMethod = $data["payment_method"];
$cart = $data["cart"];

// طرق الدفع المسموحة
$allowedMethods = [
    "Cash on Delivery",
    "Bank Transfer",
    "Mobile Wallet"
];

if (!in_array($paymentMethod, $allowedMethods, true)) {
    sendResponse(false, "Invalid payment method.");
}

// دمج المنتجات المتكررة والتحقق من ID والكمية
$requestedProducts = [];

foreach ($cart as $item) {

    if (
        !isset($item["id"], $item["quantity"]) ||
        !is_numeric($item["id"]) ||
        !is_numeric($item["quantity"])
    ) {
        sendResponse(
            false,
            "Product ID is missing. Please remove the product and add it again."
        );
    }

    $productId = (int)$item["id"];
    $quantity = (int)$item["quantity"];

    if (
        $productId < 1 ||
        $quantity < 1 ||
        (float)$item["quantity"] != $quantity
    ) {
        sendResponse(false, "Invalid product information.");
    }

    if (!isset($requestedProducts[$productId])) {
        $requestedProducts[$productId] = 0;
    }

    $requestedProducts[$productId] += $quantity;
}

// تحديد حالة الدفع
$paymentStatus = ($paymentMethod === "Cash on Delivery")
    ? "Due on delivery"
    : "Awaiting confirmation";

try {

    // بدء المعاملة
    $conn->begin_transaction();

    $products = [];
    $total = 0;

    // التحقق من المنتجات والمخزون
    $checkStmt = $conn->prepare(
        "SELECT id, name, price, quantity
         FROM products
         WHERE id = ?
         FOR UPDATE"
    );

    foreach ($requestedProducts as $productId => $requestedQuantity) {

        $checkStmt->bind_param("i", $productId);
        $checkStmt->execute();

        $result = $checkStmt->get_result();
        $product = $result->fetch_assoc();

        if (!$product) {
            throw new Exception("A product does not exist.");
        }

        $availableQuantity = (int)$product["quantity"];

        if ($availableQuantity < $requestedQuantity) {
            throw new Exception(
                "Insufficient stock for: " . $product["name"] .
                ". Available quantity: " . $availableQuantity
            );
        }

        $price = (float)$product["price"];

        if ($price < 0) {
            throw new Exception("Invalid product price.");
        }

        $products[] = [
            "id" => (int)$product["id"],
            "name" => $product["name"],
            "price" => $price,
            "quantity" => $requestedQuantity
        ];

        $total += $price * $requestedQuantity;
    }

    // خصم المخزون
    $updateStock = $conn->prepare(
        "UPDATE products
         SET quantity = quantity - ?
         WHERE id = ? AND quantity >= ?"
    );

    foreach ($products as $product) {

        $id = $product["id"];
        $quantity = $product["quantity"];

        $updateStock->bind_param(
            "iii",
            $quantity,
            $id,
            $quantity
        );

        $updateStock->execute();

        if ($updateStock->affected_rows !== 1) {
            throw new Exception("Unable to update product stock.");
        }
    }

    // إنشاء الطلب
    $stmt = $conn->prepare(
        "INSERT INTO orders
        (customer_name, phone, address, total, payment_method, payment_status)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssdss",
        $customer,
        $phone,
        $address,
        $total,
        $paymentMethod,
        $paymentStatus
    );

    $stmt->execute();

    $order_id = $conn->insert_id;

    // حفظ تفاصيل الطلب
    $itemStmt = $conn->prepare(
        "INSERT INTO order_items
        (order_id, product_name, price, quantity)
        VALUES (?, ?, ?, ?)"
    );

    foreach ($products as $product) {

        $name = $product["name"];
        $price = $product["price"];
        $quantity = $product["quantity"];

        $itemStmt->bind_param(
            "isdi",
            $order_id,
            $name,
            $price,
            $quantity
        );

        $itemStmt->execute();
    }

    // تأكيد جميع العمليات
    $conn->commit();

sendResponse(
    true,
    "Order placed successfully!",
    200,
    $order_id
);
} catch (Throwable $e) {

    // التراجع عن كل العمليات عند حدوث خطأ
    $conn->rollback();

    error_log("Checkout Error: " . $e->getMessage());

    $message = $e->getMessage();

    if (strpos($message, "Insufficient stock") === 0) {
        sendResponse(false, $message);
    }

    if (
        strpos($message, "Product ID is missing") === 0 ||
        strpos($message, "does not exist") !== false
    ) {
        sendResponse(false, $message);
    }

    sendResponse(
        false,
        "Unable to complete your order. Please try again.",
        500
    );
}

?>
