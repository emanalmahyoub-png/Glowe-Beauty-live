<?php

session_start();

// التأكد أن المستخدم مدير مسجل الدخول
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

include "database.php";

// تحديث حالة الطلب
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $order_id = (int)($_POST["order_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    $allowedStatuses = [
        "Pending",
        "Processing",
        "Completed",
        "Cancelled"
    ];

    if ($order_id > 0 && in_array($status, $allowedStatuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
    }

    header("Location: orders.php");
    exit;
}

// جلب جميع الطلبات
$result = $conn->query(
    "SELECT * FROM orders ORDER BY created_at DESC"
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders Management - Glowé</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .orders-page {
            max-width: 1150px;
            margin: 50px auto;
            padding: 20px;
        }

        .orders-title {
            text-align: center;
            margin-bottom: 35px;
        }

        .orders-title p {
            color: #ad8958;
            letter-spacing: 4px;
        }

        .order-card {
            background: #fffdf9;
            border: 1px solid #e8dfd2;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid #eee5da;
            padding-bottom: 15px;
        }

        .order-details {
            line-height: 2;
            margin-top: 15px;
            color: #615448;
        }

        .order-products {
            margin: 18px 0;
            padding: 15px;
            background: #faf7f1;
            border-radius: 9px;
        }

        .order-products p {
            margin: 8px 0;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-top: 1px solid #eee5da;
            padding-top: 18px;
        }

        .order-footer form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .order-footer select {
            padding: 10px;
            border: 1px solid #d8c8b4;
            border-radius: 7px;
            background: white;
        }

        .order-footer button {
            padding: 10px 18px;
            border: none;
            border-radius: 7px;
            background: #a9875d;
            color: white;
            cursor: pointer;
        }

        .order-total {
            color: #9b794f;
            font-size: 19px;
        }

        .empty-orders {
            text-align: center;
            padding: 40px;
            color: #8d8175;
        }

        @media (max-width: 600px) {
            .order-card {
                padding: 17px;
            }
        }
        /* =================================
   GLOWÉ - PROFESSIONAL ORDERS
================================= */

body {
    background: #faf8f4 !important;
}

.orders-page {
    max-width: 1200px !important;
    margin: 45px auto !important;
    padding: 25px !important;
}

.order-card {
    background: #fff !important;
    border: 1px solid #e9dfd2 !important;
    border-radius: 16px !important;
    padding: 25px !important;
    margin-bottom: 25px !important;
    box-shadow: 0 5px 25px rgba(50,35,20,.06) !important;
}

.order-header {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    padding-bottom: 18px !important;
    border-bottom: 1px solid #eee6dc !important;
}

.order-header h3 {
    color: #9b7950 !important;
    margin: 0 !important;
}

.order-details {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 12px !important;
    margin: 20px 0 !important;
}

.order-details p {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 10px !important;
    background: #faf7f2 !important;
    padding: 13px !important;
    margin: 0 !important;
    border-radius: 8px !important;
    font-size: 13px !important;
}

.order-details strong {
    color: #98764e !important;
}

.order-products {
    background: #fffdf9 !important;
    border: 1px solid #eee5da !important;
    padding: 18px !important;
    border-radius: 10px !important;
    margin: 20px 0 !important;
}

.order-products > strong {
    display: block !important;
    color: #8d704c !important;
    margin-bottom: 15px !important;
}

.order-product-row {
    display: grid !important;
    grid-template-columns: 1fr 100px 100px !important;
    gap: 15px !important;
    align-items: center !important;
    padding: 13px 0 !important;
    border-bottom: 1px solid #eee8df !important;
    font-size: 13px !important;
}

.order-product-row:last-child {
    border-bottom: none !important;
}

.order-product-row strong {
    color: #98764e !important;
    text-align: right !important;
}

.order-footer {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 15px !important;
    flex-wrap: wrap !important;
}

.order-footer form {
    display: flex !important;
    gap: 10px !important;
    align-items: center !important;
}

.order-footer select,
.order-footer button {
    min-height: 40px !important;
}

@media (max-width: 650px) {
    .order-details {
        grid-template-columns: 1fr !important;
    }

    .order-product-row {
        grid-template-columns: 1fr auto !important;
    }

    .order-footer {
        flex-direction: column !important;
        align-items: stretch !important;
    }
}
/* ORDERS SEARCH AND FILTERS */

.orders-tools {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 15px;
    margin: 30px 0;
}

.orders-tools input,
.orders-tools select {
    width: 100%;
    min-width: 0;
    padding: 14px;
    border: 1px solid #e5d9c9;
    border-radius: 9px;
    background: #fffdf9;
    color: #49392e;
    outline: none;
    box-sizing: border-box;
    font-family: inherit;
}

.orders-tools input:focus,
.orders-tools select:focus {
    border-color: #a9875d;
}

.order-card[hidden],
#noMatchingOrders[hidden] {
    display: none !important;
}

@media (max-width: 700px) {
    .orders-tools {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>

<body>

<header class="navbar">
    <div class="logo">Glowé</div>

    <nav>
        <a href="index.html">Home</a>
        <a href="shop.html">Shop</a>
        <a href="cart.html">My Bag</a>
            <a href="logout.php">Logout</a>

    </nav>
</header>

<main class="orders-page">

<!-- SEARCH AND FILTERS -->

<div class="orders-tools">

    <input
        type="search"
        id="orderSearch"
        placeholder="Search customer, phone or order number..."
    >

    <select id="statusFilter">
        <option value="">All Statuses</option>
        <option value="Pending">Pending</option>
        <option value="Processing">Processing</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select>

    <select id="paymentFilter">
        <option value="">All Payment Methods</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="Bank Transfer">Bank Transfer</option>
        <option value="Mobile Wallet">Mobile Wallet</option>
    </select>

</div>

<p id="noMatchingOrders" class="empty-orders" hidden>
    No matching orders found.
</p>
    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($order = $result->fetch_assoc()): ?>

            <section
    class="order-card"
    data-status="<?= e($order["status"]) ?>"
    data-payment="<?= e($order["payment_method"]) ?>"
>

                <div class="order-header">
                    <h3>
                        Order #<?= e($order["id"]) ?>
                    </h3>

                    <span>
                        <?= e($order["created_at"]) ?>
                    </span>
                </div>

                <div class="order-details">
                    <p>
                        <strong>Customer:</strong>
                        <?= e($order["customer_name"]) ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?= e($order["phone"]) ?>
                    </p>

                    <p>
                        <strong>Address:</strong>
                        <?= e($order["address"]) ?>
                    </p>

                    <p>
                        <strong>Payment Method:</strong>
                        <?= e($order["payment_method"]) ?>
                    </p>

                    <p>
                        <strong>Payment Status:</strong>
                        <?= e($order["payment_status"]) ?>
                    </p>
                </div>

                <div class="order-products">

                    <strong>Ordered Products</strong>

                    <?php
                    $itemStmt = $conn->prepare(
                        "SELECT product_name, price, quantity
                         FROM order_items
                         WHERE order_id = ?"
                    );

                    $itemStmt->bind_param("i", $order["id"]);
                    $itemStmt->execute();

                    $items = $itemStmt->get_result();

                    while ($item = $items->fetch_assoc()):
                    ?>
<div class="order-product-row">

    <span>
        <?= e($item["product_name"]) ?>
    </span>

    <span>
        Quantity: <?= e($item["quantity"]) ?>
    </span>

    <strong>
        $<?= number_format((float)$item["price"], 2) ?>
    </strong>

</div>
                    <?php endwhile; ?>

                </div>

                <div class="order-footer">

                    <strong class="order-total">
                        Total: $
                        <?= number_format((float)$order["total"], 2) ?>
                    </strong>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="order_id"
                            value="<?= e($order["id"]) ?>"
                        >

                        <select name="status">

                            <?php
                            $statuses = [
                                "Pending",
                                "Processing",
                                "Completed",
                                "Cancelled"
                            ];
                            ?>

                            <?php foreach ($statuses as $status): ?>

                                <option
                                    value="<?= e($status) ?>"
                                    <?= $order["status"] === $status ? "selected" : "" ?>
                                >
                                    <?= e($status) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <button type="submit">
                            Update Status
                        </button>

                    </form>

                </div>

            </section>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-orders">
            <h2>No Orders Yet</h2>
            <p>Customer orders will appear here.</p>
        </div>

    <?php endif; ?>

</main>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput =
        document.getElementById("orderSearch");

    const statusFilter =
        document.getElementById("statusFilter");

    const paymentFilter =
        document.getElementById("paymentFilter");

    const cards =
        document.querySelectorAll(".order-card");

    const noResults =
        document.getElementById("noMatchingOrders");

    function filterOrders() {

        const search =
            searchInput.value.toLowerCase().trim();

        const selectedStatus =
            statusFilter.value.toLowerCase();

        const selectedPayment =
            paymentFilter.value.toLowerCase();

        let visibleCount = 0;

        cards.forEach(function (card) {

            const text =
                card.textContent.toLowerCase();

            const status =
                (card.dataset.status || "").toLowerCase();

            const payment =
                (card.dataset.payment || "").toLowerCase();

            const matchesSearch =
                text.includes(search);

            const matchesStatus =
                !selectedStatus || status === selectedStatus;

            const matchesPayment =
                !selectedPayment || payment === selectedPayment;

            const show =
                matchesSearch &&
                matchesStatus &&
                matchesPayment;

            card.hidden = !show;

            if (show) {
                visibleCount++;
            }

        });

        noResults.hidden = visibleCount !== 0;
    }

    searchInput.addEventListener("input", filterOrders);
    statusFilter.addEventListener("change", filterOrders);
    paymentFilter.addEventListener("change", filterOrders);

});
</script>
</body>
</html>
