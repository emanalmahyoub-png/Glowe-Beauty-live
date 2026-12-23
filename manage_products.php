
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

include "database.php";

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Products - Glowé</title>

<link rel="stylesheet" href="css/style.css">

<style>
body {
    background: #faf7f7;
    font-family: Arial, sans-serif;
    padding: 25px;
}

.container {
    max-width: 1200px;
    margin: auto;
}

h1 {
    text-align: center;
    color: #503b43;
    margin-bottom: 30px;
}

.add-btn {
    display: inline-block;
    background: #805b68;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 7px;
    margin-bottom: 20px;
}

.table-wrapper {
    overflow-x: auto;
    background: white;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

th, td {
    padding: 12px;
    border: 1px solid #eee;
    text-align: center;
}

th {
    background: #805b68;
    color: white;
}

td img {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 6px;
}

.stock-status {
    display: inline-block;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.in-stock {
    background: #e0f1e5;
    color: #34734a;
}

.low-stock {
    background: #fff0d5;
    color: #a36b18;
}

.out-stock {
    background: #f9dede;
    color: #b33b3b;
}

.edit-btn, .delete-btn {
    display: inline-block;
    padding: 8px 12px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.edit-btn {
    background: #3498db;
}

.delete-btn {
    background: #e74c3c;
}
</style>
</head>

<body>

<div class="container">

<h1>Manage Products</h1>

<a href="add_product.php" class="add-btn">
    + Add New Product
</a>

<div class="table-wrapper">

<table>

<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Brand</th>
    <th>Category</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Stock Status</th>
    <th>Actions</th>
</tr>

<?php if ($result && mysqli_num_rows($result) > 0): ?>

<?php while ($product = mysqli_fetch_assoc($result)): ?>

<?php
$quantity = (int)($product["quantity"] ?? 0);

if ($quantity <= 0) {
    $status = "Out of Stock";
    $statusClass = "out-stock";
} elseif ($quantity <= 5) {
    $status = "Low Stock";
    $statusClass = "low-stock";
} else {
    $status = "In Stock";
    $statusClass = "in-stock";
}
?>

<tr>

<td><?= (int)$product["id"] ?></td>

<td>
<div style="display:flex; gap:5px; justify-content:center; flex-wrap:wrap;">

<?php
$allImages = [];

if (!empty($product["images"])) {
    $decoded = json_decode($product["images"], true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $allImages = $decoded;
    } else {
        $allImages = explode("|", $product["images"]);
    }
}

if (empty($allImages) && !empty($product["image"])) {
    $allImages = [$product["image"]];
}

foreach ($allImages as $img):
    $img = trim($img);
    if ($img === "") continue;
?>

<img
    src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
    alt="Product"
>

<?php endforeach; ?>

</div>
</td>

<td><?= htmlspecialchars($product["name"]) ?></td>

<td><?= htmlspecialchars($product["brand"] ?? "") ?></td>

<td><?= htmlspecialchars($product["category"] ?? "") ?></td>

<td><?= htmlspecialchars($product["price"]) ?></td>

<td><?= $quantity ?></td>

<td>
    <span class="stock-status <?= $statusClass ?>">
        <?= $status ?>
    </span>
</td>

<td>
    <div style="display:flex; gap:8px; justify-content:center; align-items:center;">

        <a href="edit_product.php?id=<?= (int)$product['id'] ?>"
           class="edit-btn">
            Edit
        </a>

        <a href="delete_product.php?id=<?= (int)$product['id'] ?>"
           class="delete-btn"
           onclick="return confirm('Are you sure you want to delete this product?')">
            Delete
        </a>

    </div>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="9">No products found.</td>
</tr>

<?php endif; ?>

</table>

</div>
</div>

</body>
</html>
