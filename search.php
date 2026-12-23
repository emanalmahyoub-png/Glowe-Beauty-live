
<?php
include "database.php";

mysqli_set_charset($conn, "utf8mb4");

$search = trim($_GET["search"] ?? "");
$products = [];

if ($search !== "") {

    $like = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM products
         WHERE name LIKE ?
         OR brand LIKE ?
         OR category LIKE ?
         ORDER BY id DESC"
    );

    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Results - Glowè Beauty</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5efe5;
            color: #604d3b;
        }

        .search-header {
            background: #e8d8c0;
            padding: 55px 20px 45px;
            text-align: center;
        }

        .logo {
            font-size: 30px;
            font-weight: bold;
            color: #806343;
            letter-spacing: 3px;
            margin-bottom: 18px;
        }

        .search-header h1 {
            font-size: 36px;
            margin: 0 0 12px;
            color: #705438;
        }

        .search-header p {
            color: #8b7358;
            font-size: 15px;
        }

        .search-form {
            display: flex;
            max-width: 480px;
            margin: 25px auto 0;
            background: #fffaf3;
            border: 1px solid #c7a77c;
            border-radius: 30px;
            overflow: hidden;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 14px 20px;
            border: none;
            outline: none;
            background: transparent;
            color: #604d3b;
        }

        .search-form button {
            border: none;
            padding: 0 24px;
            background: #a98558;
            color: white;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .results-info {
            margin-bottom: 28px;
            font-size: 16px;
            color: #806343;
        }

        .search-results {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .product {
            background: #fffaf3;
            border: 1px solid #e5d5bd;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            transition: 0.3s;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(120, 90, 55, 0.12);
        }

        .product img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .product a {
            color: inherit;
            text-decoration: none;
        }

        .product h3 {
            font-size: 16px;
            color: #705438;
            min-height: 38px;
        }

        .product p {
            color: #92795c;
            font-size: 14px;
        }

        .price {
            font-weight: bold;
            color: #9b7548 !important;
            font-size: 18px !important;
        }

        .empty-message {
            text-align: center;
            padding: 55px 20px;
            background: #fffaf3;
            border-radius: 12px;
            color: #806343;
        }

        .empty-message i {
            font-size: 38px;
            color: #b89568;
            margin-bottom: 15px;
        }

        .back-home {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #a98558;
            color: white;
            border-radius: 25px;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #92795c;
            border-top: 1px solid #e2d2bb;
        }

        @media (max-width: 600px) {
            .search-header h1 {
                font-size: 28px;
            }

            .search-results {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product {
                padding: 10px;
            }

            .product img {
                height: 150px;
            }
        }
    </style>
</head>

<body>

<header class="search-header">

    <div class="logo">Glowè</div>

    <h1>Search Results</h1>

    <p>Discover your beauty favorites.</p>

    <form action="search.php" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="<?php echo htmlspecialchars($search); ?>"
            required
        >

        <button type="submit">
            <i class="fas fa-search"></i>
        </button>

    </form>

</header>

<main class="container">

<?php if ($search === ""): ?>

    <div class="empty-message">
        <i class="fas fa-search"></i>
        <h2>Find Your Beauty</h2>
        <p>Enter a product name to start searching.</p>
        <a href="index.html" class="back-home">Back to Home</a>
    </div>

<?php elseif (count($products) > 0): ?>

    <p class="results-info">
        Found <?php echo count($products); ?> products
        for "<?php echo htmlspecialchars($search); ?>"
    </p>

    <div class="search-results">

        <?php foreach ($products as $product): ?>

            <div class="product">

                <a href="product.html?<?php
                    echo htmlspecialchars(http_build_query([
                        "name" => $product["name"],
                        "price" => $product["price"],
                        "brand" => $product["brand"],
                        "category" => $product["category"],
                        "images" => $product["image"]
                    ]));
                ?>">

                    <img
                        src="<?php echo htmlspecialchars($product["image"]); ?>"
                        alt="<?php echo htmlspecialchars($product["name"]); ?>"
                    >

                    <h3>
                        <?php echo htmlspecialchars($product["name"]); ?>
                    </h3>

                </a>

                <p><?php echo htmlspecialchars($product["brand"]); ?></p>

                <p class="price">
                    $<?php echo htmlspecialchars($product["price"]); ?>
                </p>

                <p><?php echo htmlspecialchars($product["category"]); ?></p>

            </div>

        <?php endforeach; ?>

    </div>

<?php else: ?>

    <div class="empty-message">
        <i class="far fa-sad-tear"></i>
        <h2>No Products Found</h2>
        <p>Sorry, we couldn't find what you're looking for.</p>
        <a href="index.html" class="back-home">Back to Home</a>
    </div>

<?php endif; ?>

</main>

<footer>
    © 2026 Glowè Beauty. All Rights Reserved.
</footer>

</body>
</html>
