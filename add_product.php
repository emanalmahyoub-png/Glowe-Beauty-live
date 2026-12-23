
<?php

session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

include "database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $brand = trim($_POST["brand"] ?? "");
    $price = $_POST["price"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $imagesText = trim($_POST["images"] ?? "");
    $category = $_POST["category"] ?? "";
    $quantity = $_POST["quantity"] ?? "";
    $skin_type = $_POST["skin_type"] ?? "";

    $allowedCategories = ["makeup", "skincare", "haircare"];
    $allowedSkinTypes = ["all", "oily", "dry", "combination", "normal"];

    // تقسيم مسارات الصور إلى قائمة
    $images = preg_split('/[\r\n|]+/', $imagesText);
    $images = array_values(array_filter(array_map('trim', $images)));

    // أول صورة هي الصورة الرئيسية
    $image = $images[0] ?? "";

    // حفظ الصور مفصولة بعلامة |
    $allImages = implode("|", $images);

    if (
        $name === "" ||
        $brand === "" ||
        !is_numeric($price) ||
        (float)$price < 0 ||
        empty($images) ||
        !in_array($category, $allowedCategories, true) ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        (int)$quantity < 0 ||
        !in_array($skin_type, $allowedSkinTypes, true)
    ) {

        $message = "Please check all product details.";

    } else {

        $price = (float)$price;
        $quantity = (int)$quantity;

        $stmt = $conn->prepare(
            "INSERT INTO products
            (name, brand, price, description, image, images, category, quantity, skin_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param(
                "ssdssssis",
                $name,
                $brand,
                $price,
                $description,
                $image,
                $allImages,
                $category,
                $quantity,
                $skin_type
            );

            if ($stmt->execute()) {
                $message = "Product added successfully!";
            } else {
                $message = "Unable to add product: " . $stmt->error;
            }

            $stmt->close();

        } else {
            $message = "Database error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product - Glowé</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .add-product-page {
            max-width: 650px;
            margin: 45px auto;
            padding: 25px;
        }

        .add-product-card {
            background: #fffdf9;
            border: 1px solid #e8dfd2;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0,0,0,.05);
        }

        .add-product-card h1 {
            text-align: center;
            color: #49392e;
            font-family: Georgia, serif;
            font-weight: normal;
        }

        .add-product-card label {
            display: block;
            margin: 16px 0 7px;
            color: #705a46;
            font-size: 13px;
        }

        .add-product-card input,
        .add-product-card textarea,
        .add-product-card select {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5d9c9;
            border-radius: 8px;
            background: #faf7f1;
            box-sizing: border-box;
            font-family: inherit;
        }

        .add-product-card textarea {
            min-height: 110px;
            resize: vertical;
        }

        .add-product-card button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #a9875d;
            color: white;
            cursor: pointer;
        }

        .product-message {
            text-align: center;
            color: #8d704c;
            margin-top: 18px;
        }

        #imagePreview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        #imagePreview img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5d9c9;
        }
    </style>

</head>

<body>

<header class="navbar">

    <div class="logo">Glowé</div>

    <nav>
        <a href="orders.php">Orders</a>
        <a href="manage_products.php">Manage Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<main class="add-product-page">

    <div class="add-product-card">

        <p style="text-align:center;color:#ad8958;letter-spacing:4px;">
            GLOWÉ BEAUTY
        </p>

        <h1>Add New Product</h1>

        <form method="POST">

            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Brand</label>
            <input type="text" name="brand" required>

            <label>Price ($)</label>
            <input type="number" name="price" min="0" step="0.01" required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <label>Product Images Paths</label>

            <textarea
                name="images"
                id="images"
                placeholder="images/makeup/product1.jpg&#10;images/makeup/product2.jpg&#10;images/makeup/product3.jpg"
                required
            ></textarea>

            <small style="color:#8d704c;">
                Enter each image path on a separate line.
            </small>

            <div id="imagePreview"></div>

            <label>Category</label>

            <select name="category" required>
                <option value="makeup">Makeup</option>
                <option value="skincare">Skincare</option>
                <option value="haircare">Haircare</option>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="0" value="1" required>

            <label>Skin Type</label>

            <select name="skin_type" required>
                <option value="all">All Skin Types</option>
                <option value="oily">Oily</option>
                <option value="dry">Dry</option>
                <option value="combination">Combination</option>
                <option value="normal">Normal</option>
            </select>

            <button type="submit">
                Add Product
            </button>

        </form>

        <?php if ($message): ?>
            <p class="product-message">
                <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
            </p>
        <?php endif; ?>

    </div>

</main>

<script>

const imagesInput = document.getElementById("images");
const imagePreview = document.getElementById("imagePreview");

imagesInput.addEventListener("input", function () {

    imagePreview.innerHTML = "";

    const paths = this.value
        .split(/[\n|]+/)
        .map(path => path.trim())
        .filter(path => path !== "");

    paths.forEach(path => {

        const img = document.createElement("img");

        img.src = path;
        img.alt = "Product image";

        imagePreview.appendChild(img);

    });

});

</script>

</body>
</html>
