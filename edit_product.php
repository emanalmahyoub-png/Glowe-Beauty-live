
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

include "database.php";

$message = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid product ID.");
}

// Get product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found.");
}

// Get current images
$currentImages = [];

if (!empty($product["images"])) {
    $decoded = json_decode($product["images"], true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $currentImages = $decoded;
    } else {
        $currentImages = explode("|", $product["images"]);
    }
}

if (empty($currentImages) && !empty($product["image"])) {
    $currentImages = [$product["image"]];
}

$currentImages = array_values(
    array_filter(array_map("trim", $currentImages))
);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $brand = trim($_POST["brand"] ?? "");
    $price = $_POST["price"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $category = $_POST["category"] ?? "";
    $quantity = $_POST["quantity"] ?? "";
    $skin_type = $_POST["skin_type"] ?? "";

    // Images entered one per line
    $imagesText = trim($_POST["images"] ?? "");

    $images = array_values(array_filter(
        array_map("trim", preg_split("/\r\n|\r|\n/", $imagesText))
    ));

    $allowedCategories = ["makeup", "skincare", "haircare"];
    $allowedSkinTypes = ["all", "oily", "dry", "combination", "normal"];

    if (
        $name === "" ||
        $brand === "" ||
        !is_numeric($price) ||
        (float)$price < 0 ||
        $image === "" ||
        !in_array($category, $allowedCategories, true) ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        (int)$quantity < 0 ||
        !in_array($skin_type, $allowedSkinTypes, true) ||
        count($images) === 0
    ) {

        $message = "Please check all product details and images.";

    } else {

        $price = (float)$price;
        $quantity = (int)$quantity;

        // Save all image paths separated by |
        $imagesString = implode("|", $images);

        $stmt = $conn->prepare(
            "UPDATE products
             SET name=?, brand=?, price=?, description=?,
                 image=?, images=?, category=?, quantity=?, skin_type=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "ssdssssisi",
            $name,
            $brand,
            $price,
            $description,
            $image,
            $imagesString,
            $category,
            $quantity,
            $skin_type,
            $id
        );

        if ($stmt->execute()) {

            $message = "Product updated successfully!";

            $product["name"] = $name;
            $product["brand"] = $brand;
            $product["price"] = $price;
            $product["description"] = $description;
            $product["image"] = $image;
            $product["images"] = $imagesString;
            $product["category"] = $category;
            $product["quantity"] = $quantity;
            $product["skin_type"] = $skin_type;

        } else {

            $message = "Unable to update product.";
        }

        $stmt->close();

        $currentImages = $images;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Product - Glowé</title>

<link rel="stylesheet" href="css/style.css">

<style>

.edit-page {
    max-width: 700px;
    margin: 40px auto;
    padding: 20px;
}

.edit-card {
    background: #fffdf9;
    border: 1px solid #e8dfd2;
    border-radius: 16px;
    padding: 30px;
}

.edit-card h1 {
    text-align: center;
    color: #49392e;
    font-family: Georgia, serif;
    font-weight: normal;
}

.edit-card label {
    display: block;
    margin: 16px 0 7px;
    color: #705a46;
}

.edit-card input,
.edit-card textarea,
.edit-card select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e5d9c9;
    border-radius: 8px;
    background: #faf7f1;
    box-sizing: border-box;
}

.edit-card textarea {
    min-height: 110px;
}

.edit-card button {
    width: 100%;
    margin-top: 22px;
    padding: 14px;
    background: #a9875d;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.message {
    text-align: center;
    color: #80613e;
}

.image-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 12px 0;
}

.image-preview img {
    width: 85px;
    height: 85px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.back-link {
    display: inline-block;
    margin-top: 20px;
    color: #805b68;
}

</style>

</head>

<body>

<main class="edit-page">

<div class="edit-card">

<h1>Edit Product</h1>

<form method="POST">

<label>Product Name</label>
<input type="text" name="name"
value="<?= htmlspecialchars($product["name"]) ?>" required>

<label>Brand</label>
<input type="text" name="brand"
value="<?= htmlspecialchars($product["brand"] ?? "") ?>" required>

<label>Price ($)</label>
<input type="number" name="price" min="0" step="0.01"
value="<?= htmlspecialchars($product["price"]) ?>" required>

<label>Description</label>
<textarea name="description"><?= htmlspecialchars($product["description"] ?? "") ?></textarea>

<label>Main Image Path</label>
<input type="text" name="image"
value="<?= htmlspecialchars($product["image"] ?? "") ?>" required>

<label>Current Product Images</label>

<div class="image-preview">
<?php foreach ($currentImages as $img): ?>
<img src="<?= htmlspecialchars($img) ?>" alt="Product image">
<?php endforeach; ?>
</div>

<label>All Product Images (one path per line)</label>

<textarea name="images" required><?=
htmlspecialchars(implode("\n", $currentImages))
?></textarea>

<label>Category</label>

<select name="category" required>
<?php foreach (["makeup"=>"Makeup","skincare"=>"Skincare","haircare"=>"Haircare"] as $value=>$label): ?>
<option value="<?= $value ?>"
<?= $product["category"] === $value ? "selected" : "" ?>>
<?= $label ?>
</option>
<?php endforeach; ?>
</select>

<label>Quantity</label>
<input type="number" name="quantity" min="0"
value="<?= htmlspecialchars($product["quantity"] ?? "0") ?>" required>

<label>Skin Type</label>

<select name="skin_type" required>
<?php foreach (["all"=>"All Skin Types","oily"=>"Oily","dry"=>"Dry","combination"=>"Combination","normal"=>"Normal"] as $value=>$label): ?>
<option value="<?= $value ?>"
<?= ($product["skin_type"] ?? "all") === $value ? "selected" : "" ?>>
<?= $label ?>
</option>
<?php endforeach; ?>
</select>

<button type="submit">Save All Changes</button>

</form>

<?php if ($message): ?>
<p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<a class="back-link" href="manage_products.php">
Back to Products
</a>

</div>

</main>

</body>
</html>
