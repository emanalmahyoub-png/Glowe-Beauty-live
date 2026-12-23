
<?php
include 'database.php';

$sql = "SELECT * FROM products WHERE category = 'haircare'";
$result = mysqli_query($conn, $sql);

$groups = [
    'shampoo' => [
        'garnier-rice-water-shampoo',
        'garnier-rice-water-conditioner'
    ],
    'treatments' => [
        'karseell-collagen',
        'fino-hair-mask',
        'garnier-coconut-hair-food',
        'skala-expert-cream',
        'seven-green-soap',
        'element-biotin-gummies'
    ],
    'oils' => [
        'mielle-rosemary-oil',
        'loreal-extraordinary-oil',
        'giovanni-frizz-be-gone',
        'vaseline-hair-tonic'
    ],
    'styling' => [
        'garnier-almond',
        'mielle-rosemary-cream'
    ],
    'tools' => [
        'scalp-brush'
    ]
];

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[$row['name']] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glowé Haircare</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">Glowé</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="skincare.php">Skincare</a>
        <a href="makeup.php">Makeup</a>
        <a href="haircare.php" class="active">Haircare</a>
        <a href="quiz.php">Skin Quiz</a>
        <a href="cart.html">My Bag 🛍️</a>
    </nav>
</header>

<section class="products-page">

    <div class="section-title">
        <p>HEALTHY & SHINY HAIR</p>
        <h1>Haircare Collection 💇‍♀️</h1>
    </div>

    <div class="categories-strip">

        <a href="#all" class="category-card">
            <img src="images/hair3.jpg" alt="All">
            <h3>All</h3>
        </a>

        <a href="#shampoo" class="category-card">
            <img src="images/haircare/garnier-rice-water-shampoo-1.jpg" alt="Shampoo">
            <h3>Shampoo & Conditioner</h3>
        </a>

        <a href="#treatments" class="category-card">
            <img src="images/haircare/karseell-collagen-1.jpg" alt="Treatments">
            <h3>Treatments & Masks</h3>
        </a>

        <a href="#oils" class="category-card">
            <img src="images/haircare/mielle-rosemary-oil-1.jpg" alt="Oils">
            <h3>Oils & Serums</h3>
        </a>

        <a href="#styling" class="category-card">
            <img src="images/haircare/garnier-almond-leave-in-1.jpg" alt="Styling">
            <h3>Styling & Heat Protect</h3>
        </a>

        <a href="#tools" class="category-card">
            <img src="images/haircare/tools.png" alt="Tools">
            <h3>Hair Tools & Brushes</h3>
        </a>

    </div>

    <?php foreach ($groups as $groupName => $productNames): ?>

        <div id="<?php echo $groupName; ?>" class="category-group">

            <?php foreach ($productNames as $productName): ?>

                <?php
                if (!isset($products[$productName])) {
                    continue;
                }

                $product = $products[$productName];
$images = [];

if (!empty($product['images'])) {

    $decodedImages = json_decode($product['images'], true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decodedImages)) {
        $images = $decodedImages;
    } else {
        $images = explode('|', $product['images']);
    }
}

if (empty($images) && !empty($product['image'])) {
    $images = [$product['image']];
}

$images = array_values(array_filter(array_map('trim', $images)));

$mainImage = $images[0] ?? 'images/no-image.jpg';
                ?>

                <div class="product-card <?php echo htmlspecialchars($groupName); ?>">

                    <div class="pro">

                        <div class="product-img-wrapper">

                            <a href="product.html?name=<?php echo urlencode($product['name']); ?>&price=<?php echo urlencode($product['price']); ?>&brand=<?php echo urlencode($product['brand']); ?>&images=<?php echo urlencode(implode('|', $images)); ?>&desc=<?php echo urlencode($product['description']); ?>">

                                <div class="slider-container">

                                    <?php foreach ($images as $img): ?>

                                        <img
                                            src="<?php echo htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                                        >

                                    <?php endforeach; ?>

                                </div>

                            </a>

                            <div class="slider-dots">

                                <?php foreach ($images as $index => $img): ?>

                                    <span class="dot <?php echo $index === 0 ? 'active' : ''; ?>"></span>

                                <?php endforeach; ?>

                            </div>

                        </div>

                        <div class="des">

                            <span>
                                <?php echo htmlspecialchars($product['brand']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h3>

                            <strong>
                                $<?php echo htmlspecialchars($product['price']); ?>
                            </strong>

                        </div>

                        <div class="quantity-control">

                            <button onclick="decreaseQuantity(this)">-</button>

                            <span class="quantity-count">1</span>

                            <button onclick="increaseQuantity(this)">+</button>

                        </div>
<button
    class="add-cart"
    data-id="<?php echo (int)$product['id']; ?>"
    data-name="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>"
    data-price="<?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?>"
    data-image="<?php echo htmlspecialchars($mainImage, ENT_QUOTES, 'UTF-8'); ?>"
    data-images="<?php echo htmlspecialchars(json_encode($images), ENT_QUOTES, 'UTF-8'); ?>"
>
    Add to Bag 🛍️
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

<style>
.category-group {
    display: none !important;
}

.category-group.active {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap !important;
    gap: 20px !important;
    width: 100% !important;
}

.product-card {
    width: 250px !important;
    flex: 0 0 250px !important;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const links = document.querySelectorAll('.categories-strip a');
    const groups = document.querySelectorAll('.category-group');

    function showCategory(category) {

        if (category === 'all' || !category) {

            groups.forEach(group => group.classList.add('active'));
            return;

        }

        groups.forEach(group => {

            group.classList.toggle(
                'active',
                group.id === category
            );

        });

    }

    links.forEach(link => {

        link.addEventListener('click', function (e) {

            e.preventDefault();

            const category = this.getAttribute('href')
                .replace('#', '')
                .trim()
                .toLowerCase();

            history.replaceState(null, '', '#' + category);

            showCategory(category);

        });

    });

    showCategory(
        window.location.hash.replace('#', '').toLowerCase()
    );

});
</script>

<script>
const productsForRelated = [];

document.querySelectorAll('.product-card').forEach(function(card) {

    const link = card.querySelector('a[href*="product.html"]');

    if (link) {
        productsForRelated.push(link.getAttribute('href'));
    }

});

localStorage.setItem(
    'haircare_products',
    JSON.stringify(productsForRelated)
);
</script>

<script src="js/cart.js?v=10"></script>
<script src="js/script.js"></script>
<script src="js/product.js"></script>
<script src="js/search.js"></script>

</body>
</html>
