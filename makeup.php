
<?php
include 'database.php';

$sql = "SELECT * FROM products WHERE category = 'makeup' ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

$categories = [
    'face' => 'Face',
    'eyes' => 'Eyes',
    'brows' => 'Brows',
    'lips' => 'Lips',
    'tools' => 'Tools & Brushes',
    'removers' => 'Removers & Care',
    'other' => 'Other'
];

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function productImages($product) {
    $images = json_decode($product['images'] ?? '', true);

    if (!is_array($images) || empty($images)) {
        $images = [$product['image'] ?? ''];
    }

    $images = array_values(array_filter($images));

    if (empty($images) && !empty($product['image'])) {
        $images = [$product['image']];
    }

    return $images;
}

$groupedProducts = [];

foreach ($categories as $key => $label) {
    $groupedProducts[$key] = [];
}

foreach ($products as $product) {
    $subcategory = strtolower(trim($product['subcategory'] ?? ''));

    if (!isset($groupedProducts[$subcategory])) {
        $subcategory = 'other';
    }

    $groupedProducts[$subcategory][] = $product;
}

$categoryImages = [
    'all' => 'images/makeup3.jpg',
    'face' => 'images/makeup/CALLA Makeup Bunny Cheeks Blush Stick-1.jpg',
    'eyes' => 'images/makeup/Color Contact Lenses Set-3.jpg',
    'brows' => 'images/makeup/Rimmel London Professional Eyebrow Pencil -001Dark Brown -2.jpg',
    'lips' => 'images/makeup/CALLA Makeup Glazed Lips Lip Gloss-1.jpg',
    'tools' => 'images/makeup/CALLA Makeup Blending Sponge Set-4 Pieces-1.jpg',
    'removers' => 'images/makeup/CALLA Makeup Wipe The Day Makeup Remover Wipes-25 Wipes -1.jpg',
'other' => 'images/makeup3.jpg'
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Glowé Makeup</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .category-group {
            display: none;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 20px;
            width: 100%;
        }

        .category-group.active {
            display: flex;
        }

        .product-card {
            width: 256px;
            min-height: 415px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 15px;
            box-sizing: border-box;
        }

        .slider-container {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
        }

        .slider-container img {
            flex: 0 0 100%;
            width: 100%;
            object-fit: contain;
            scroll-snap-align: start;
        }

        .slider-container::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="logo">Glowé</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="skincare.php">Skincare</a>
        <a href="makeup.php">Makeup</a>
        <a href="haircare.php">Hair care</a>
        <a href="quiz.php">Skin Quiz</a>
        <a href="cart.html">My Bag 🛍️</a>
    </nav>
</header>

<div class="search-section">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input
            type="text"
            id="productSearch"
            placeholder="Search for products..."
        >
    </div>
</div>

<section class="shop-header">

    <div class="section-title">
        <p>DISCOVER YOUR BEAUTY</p>
        <h1>Makeup Collection 💄</h1>
    </div>

    <div class="categories-strip">

        <a href="#all" class="category-card">
            <img src="<?= e($categoryImages['all']) ?>" alt="All">
            <h3>All</h3>
        </a>

        <?php foreach ($categories as $key => $label): ?>
            <?php if (!empty($groupedProducts[$key]) || $key !== 'other'): ?>
                <a href="#<?= e($key) ?>" class="category-card">
                    <img src="<?= e($categoryImages[$key]) ?>" alt="<?= e($label) ?>">
                    <h3><?= e($label) ?></h3>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>

    </div>

    <?php foreach ($groupedProducts as $category => $items): ?>

        <?php if (empty($items)) continue; ?>

        <div id="<?= e($category) ?>" class="category-group">

            <?php foreach ($items as $product): ?>

                <?php
                    $images = productImages($product);
                    $firstImage = $images[0] ?? '';
                    $imageList = implode('|', $images);

                    $productLink = 'product.html?' . http_build_query([
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'brand' => $product['brand'],
                        'category' => 'makeup',
                        'images' => $imageList
                    ]);
                ?>

                <div class="product-card <?= e($category) ?>">

                    <div class="pro">

                        <div class="product-img-wrapper">

                            <a href="<?= e($productLink) ?>">

                                <div class="slider-container">

                                    <?php foreach ($images as $image): ?>
                                        <img
                                            src="<?= e($image) ?>"
                                            alt="<?= e($product['name']) ?>"
                                        >
                                    <?php endforeach; ?>

                                </div>

                            </a>

                            <div class="slider-dots">
                                <?php foreach ($images as $index => $image): ?>
                                    <span class="dot <?= $index === 0 ? 'active' : '' ?>"></span>
                                <?php endforeach; ?>
                            </div>

                        </div>

                        <div class="des">
                            <span><?= e($product['brand']) ?></span>
                            <h3><?= e($product['name']) ?></h3>
                            <strong>$<?= e($product['price']) ?></strong>
                        </div>

                        <div class="quantity-control">
                            <button onclick="decreaseQuantity(this)">-</button>
                            <span class="quantity-count">1</span>
                            <button onclick="increaseQuantity(this)">+</button>
                        </div>

<button
    class="add-cart"
    data-id="<?= (int)$product['id'] ?>"
    data-name="<?= e($product['name']) ?>"
    data-price="<?= e($product['price']) ?>"
    data-image="<?= e($firstImage) ?>"
    data-images="<?= e(json_encode($images)) ?>"
    
>
    Add to Bag
</button>


                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

</section>

<script>


document.addEventListener('DOMContentLoaded', function () {

    const links = document.querySelectorAll('.categories-strip a');
    const groups = document.querySelectorAll('.category-group');

    function showCategory(category) {
        groups.forEach(function (group) {
            group.classList.toggle(
                'active',
                category === 'all' || group.id === category
            );
        });
    }

    links.forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();

            const category = link.getAttribute('href').substring(1);

            history.replaceState(null, '', '#' + category);
            showCategory(category);
        });
    });

    const initialCategory = location.hash.substring(1);

    showCategory(
        initialCategory === 'all' ||
        document.getElementById(initialCategory)
            ? initialCategory || 'all'
            : 'all'
    );

    document.querySelectorAll('.product-img-wrapper').forEach(function (wrapper) {

        const container = wrapper.querySelector('.slider-container');
        const dots = wrapper.querySelectorAll('.dot');

        if (!container) return;

        container.addEventListener('scroll', function () {

            const index = Math.round(
                container.scrollLeft / container.clientWidth
            );

            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === index);
            });

        });

    });

});

</script>

<script src="js/cart.js?v=10"></script>
<script src="js/script.js"></script>
<script src="js/product.js"></script>
<script src="js/search.js"></script>

</body>
</html>
