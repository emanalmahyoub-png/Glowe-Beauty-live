
<?php
include 'database.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$products = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}

$makeupProducts = [];
$skincareProducts = [];
$haircareProducts = [];

foreach ($products as $product) {
    if ($product['category'] == 'makeup') {
        $makeupProducts[] = $product;
    } elseif ($product['category'] == 'skincare') {
        $skincareProducts[] = $product;
    } elseif ($product['category'] == 'haircare') {
        $haircareProducts[] = $product;
    }
}

$bestSellers = array_slice($products, 0, 4);
$newArrivals = array_slice($products, 4, 4);
$trendingProducts = array_slice($products, 8, 4);

$allShopProducts = $products;

function showProduct($product) {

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

if (empty($images)) {
    $images = ['images/no-image.jpg'];
}

$mainImage = $images[0];

    $detailsLink = 'product.html?' . http_build_query([
        'name' => $product['name'],
        'price' => $product['price'],
        'brand' => $product['brand'],
        'category' => $product['category'],
        'images' => implode('|', $images),
        'desc' => $product['description'] ?? ''
    ]);

    $name = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
    $brand = htmlspecialchars($product['brand'] ?? '', ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8');
    $category = htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8');

    ?>

    <div class="shop-product"
         data-name="<?php echo htmlspecialchars(strtolower($product['name']), ENT_QUOTES, 'UTF-8'); ?>"
         data-brand="<?php echo htmlspecialchars(strtolower($product['brand'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
         data-category="<?php echo strtolower($category); ?>"
         data-price="<?php echo $price; ?>">

        <div class="product-img-wrapper">

            <a href="<?php echo htmlspecialchars($detailsLink, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="slider-container">

                    <?php foreach ($images as $image): ?>

                        <img
                            src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo $name; ?>">

                    <?php endforeach; ?>

                </div>

            </a>

            <?php if (count($images) > 1): ?>

                <div class="slider-dots">

                    <?php foreach ($images as $index => $image): ?>

                        <span class="dot <?php echo $index == 0 ? 'active' : ''; ?>"></span>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

        <div class="des">

            <span><?php echo $brand; ?></span>

            <h3><?php echo $name; ?></h3>

            <strong>$<?php echo $price; ?></strong>

        </div>

        <div class="quantity-control">

            <button onclick="decreaseQuantity(this)">-</button>

            <span class="quantity-count">1</span>

            <button onclick="increaseQuantity(this)">+</button>

        </div>
<button
    class="add-cart"
    data-id="<?php echo (int)$product['id']; ?>"
    data-name="<?php echo $name; ?>"
    data-price="<?php echo $price; ?>"
    data-image="<?php echo htmlspecialchars($mainImage, ENT_QUOTES, 'UTF-8'); ?>"
    data-images="<?php echo htmlspecialchars(json_encode($images), ENT_QUOTES, 'UTF-8'); ?>">

    Add to Bag 🛍️

</button>
    </div>

    <?php
}

function showProductSection($items) {

    if (empty($items)) {
        echo '<p>No products available yet.</p>';
        return;
    }

    foreach ($items as $product) {
        showProduct($product);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Glowè Shop</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SEARCH AND FILTER STYLE -->

    <style>

        .shop-controls {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 15px !important;
            flex-wrap: wrap !important;
            width: 95% !important;
            max-width: 1300px !important;
            margin: 40px auto !important;
        }

        #shopSearch {
            display: block !important;
            flex: 1 1 750px !important;
            width: 750px !important;
            max-width: 100% !important;
            min-width: 280px !important;
            height: 65px !important;
            padding: 15px 25px !important;
            font-size: 19px !important;
            border: 2px solid #c9a0a8 !important;
            border-radius: 35px !important;
            outline: none !important;
            box-sizing: border-box !important;
        }

        #shopSearch:focus {
            border-color: #a66b7a !important;
            box-shadow: 0 0 8px rgba(166, 107, 122, 0.2) !important;
        }

        .shop-controls select {
            height: 65px !important;
            min-width: 180px !important;
            padding: 0 18px !important;
            font-size: 16px !important;
            border: 1px solid #d8c5c5 !important;
            border-radius: 30px !important;
            background: white !important;
            box-sizing: border-box !important;
        }

        #filteredResults {
            width: 90%;
            margin: 35px auto;
        }

        #filteredProductGrid {
            display: grid;
        }

        #noProducts {
            display: none;
            text-align: center;
            padding: 30px;
        }

        @media (max-width: 700px) {

            .shop-controls {
                flex-direction: column !important;
            }

            #shopSearch,
            .shop-controls select {
                width: 100% !important;
                min-width: 100% !important;
                flex-basis: 100% !important;
            }

        }

    </style>

</head>

<body>

<header class="navbar">

    <div class="logo">Glowè</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="skincare.php">Skincare</a>
        <a href="makeup.php">Makeup</a>
        <a href="haircare.php">Hair care</a>
        <a href="quiz.php">Skin Quiz</a>
        <a href="cart.html">🛍</a>
    </nav>

    <div class="cart">
        <a href="cart.html" class="cart-button">
            🛍 <span>My Bag</span>
        </a>
    </div>

</header>

<main>

    <!-- SEARCH AND FILTER -->

    <section class="shop-controls">

        <input
            type="search"
            id="shopSearch"
            placeholder="Search for products...">

        <select id="categoryFilter">

            <option value="all">All Categories</option>

            <option value="skincare">Skincare</option>

            <option value="makeup">Makeup</option>

            <option value="haircare">Hair Care</option>

        </select>

        <select id="priceSort">

            <option value="default">Sort By</option>

            <option value="low">Price: Low to High</option>

            <option value="high">Price: High to Low</option>

        </select>

    </section>

    <!-- FILTERED PRODUCTS RESULTS -->

    <section id="filteredResults" style="display:none;">

        <div class="shop-title">

            <p>FIND YOUR FAVORITES</p>

            <h2 id="filteredTitle">Products</h2>

        </div>

        <div class="shop-product-grid" id="filteredProductGrid">

            <?php showProductSection($allShopProducts); ?>

        </div>

        <p id="noProducts">
            No products found.
        </p>

    </section>

    <!-- BEST SELLERS BANNER -->

    <section class="shop-banner">

        <div class="shop-banner-image">

            <div class="category-slider">

                <img src="images/shop/best -1.jpg"
                     class="category-slide active"
                     alt="Best Sellers">

                <img src="images/shop/best-2.jpg"
                     class="category-slide"
                     alt="Best Sellers">

                <img src="images/shop/best-3.jpg"
                     class="category-slide"
                     alt="Best Sellers">

            </div>

        </div>

        <div class="shop-banner-content">

            <small>GLOWÈ FAVORITES</small>

            <h2>Best Sellers 🔥</h2>

            <p>Discover the beauty products everyone loves.</p>

            <a href="#best-sellers-products">
                Shop Best Sellers →
            </a>

        </div>

    </section>

    <!-- BEST SELLERS PRODUCTS -->

    <section id="best-sellers-products" class="shop-products-section">

        <div class="shop-title">

            <p>OUR MOST LOVED</p>

            <h2>Best Sellers</h2>

        </div>

        <div class="shop-product-grid">

            <?php showProductSection($bestSellers); ?>

        </div>

    </section>

    <!-- NEW ARRIVALS BANNER -->

    <section class="shop-banner reverse">

        <div class="shop-banner-image">

            <div class="category-slider">

                <img src="images/shop/new-1.jpg"
                     class="category-slide active"
                     alt="New Arrivals">

                <img src="images/shop/new-2.jpg"
                     class="category-slide"
                     alt="New Arrivals">

                <img src="images/shop/new-3.jpg"
                     class="category-slide"
                     alt="New Arrivals">

            </div>

        </div>

        <div class="shop-banner-content">

            <small>JUST LANDED</small>

            <h2>New Arrivals ✨</h2>

            <p>Discover the latest additions to Glowè.</p>

            <a href="#new-arrivals-products">
                Shop New Arrivals →
            </a>

        </div>

    </section>

    <!-- NEW ARRIVALS PRODUCTS -->

    <section id="new-arrivals-products" class="shop-products-section">

        <div class="shop-title">

            <p>JUST LANDED</p>

            <h2>New Arrivals</h2>

        </div>

        <div class="shop-product-grid">

            <?php showProductSection($newArrivals); ?>

        </div>

    </section>

    <!-- SKINCARE -->

    <section class="main-category">

        <div class="category-banner">

            <img src="images/skincare2.jpg" alt="Skincare">

            <div class="category-banner-text">

                <p>CARE FOR YOUR SKIN</p>

                <h2>Skincare</h2>

                <a href="skincare.php">
                    Explore Skincare →
                </a>

            </div>

        </div>

        <h3>Shop Skincare</h3>

        <div class="subcategory-grid">

            <a href="skincare.php#cleanser">
                <img src="images/shop/clanser-1.jpg" alt="Cleanser">
                <span>Cleansers</span>
            </a>

            <a href="skincare.php#serum">
                <img src="images/shop/serum-1.jpg" alt="Serum">
                <span>Serums</span>
            </a>

            <a href="skincare.php#moisturizer">
                <img src="images/shop/monster-1.jpg" alt="Moisturizer">
                <span>Moisturizers</span>
            </a>

            <a href="skincare.php#facemask">
                <img src="images/shop/mask.jpg" alt="Face Masks">
                <span>Face Masks</span>
            </a>

        </div>

        <div class="shop-product-grid">

            <?php showProductSection($skincareProducts); ?>

        </div>

    </section>

    <!-- MAKEUP -->

    <section class="main-category">

        <div class="category-banner">

            <div class="category-slider">

                <img src="images/shop/makeshop-1.jpg"
                     class="category-slide active"
                     alt="Makeup">

                <img src="images/shop/makeshop-2.jpg"
                     class="category-slide"
                     alt="Makeup">

            </div>

            <div class="category-banner-text">

                <p>CREATE YOUR LOOK</p>

                <h2>Makeup</h2>

                <a href="makeup.php">
                    Explore Makeup →
                </a>

            </div>

        </div>

        <h3>Shop Makeup</h3>

        <div class="subcategory-grid">

            <a href="makeup.php#face">
                <img src="images/shop/foudiosn-1.jpg" alt="Foundation">
                <span>Foundation</span>
            </a>

            <a href="makeup.php#face">
                <img src="images/shop/consler-1.jpg" alt="Concealer">
                <span>Concealer</span>
            </a>

            <a href="makeup.php#face">
                <img src="images/shop/blusher-1.jpg" alt="Blush">
                <span>Blush</span>
            </a>

            <a href="makeup.php#face">
                <img src="images/shop/hilaet-2.jpg" alt="Highlighter">
                <span>Highlighter</span>
            </a>

        </div>

        <div class="shop-product-grid">

            <?php showProductSection($makeupProducts); ?>

        </div>

    </section>

    <!-- HAIR CARE -->

    <section class="main-category">

        <div class="category-banner">

            <img src="images/shop/hairshop-1.jpg" alt="Hair Care">

            <div class="category-banner-text">

                <p>LOVE YOUR HAIR</p>

                <h2>Hair Care</h2>

                <a href="haircare.php">
                    Explore Hair Care →
                </a>

            </div>

        </div>

        <h3>Shop Hair Care</h3>

        <div class="subcategory-grid">

            <a href="haircare.php#shampoo">
                <img src="images/shop/shampo-1.jpg" alt="Shampoo">
                <span>Shampoo</span>
            </a>

            <a href="haircare.php#shampoo">
                <img src="images/shop/condintior-1.jpg" alt="Conditioner">
                <span>Conditioner</span>
            </a>

            <a href="haircare.php#oils">
                <img src="images/shop/serumhair-1.jpg" alt="Hair Serum">
                <span>Hair Serum</span>
            </a>

            <a href="haircare.php#treatments">
                <img src="images/shop/maskhair-1.jpg" alt="Hair Masks">
                <span>Hair Masks</span>
            </a>

        </div>

        <div class="shop-product-grid">

            <?php showProductSection($haircareProducts); ?>

        </div>

    </section>

    <!-- SPECIAL OFFERS -->

    <section class="special-offers">

        <div class="shop-title">

            <p>DON'T MISS OUT</p>

            <h2>Special Offers</h2>

            <span>Beauty favorites at special prices.</span>

        </div>

        <div class="offers-grid">

            <?php foreach (array_slice($products, 0, 2) as $product):

                $offerImages = !empty($product['images'])
                    ? explode('|', $product['images'])
                    : [$product['image'] ?? ''];

                $offerImage = trim($offerImages[0] ?? '');

                $offerLink = 'product.html?' . http_build_query([
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'brand' => $product['brand'],
                    'category' => $product['category'],
                    'images' => implode('|', $offerImages),
                    'desc' => $product['description'] ?? ''
                ]);

            ?>

                <div class="offer-card">

                    <div class="offer-image">

                        <span class="offer-badge">GLOWÈ</span>

                        <img
                            src="<?php echo htmlspecialchars($offerImage); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>">

                    </div>

                    <div class="offer-info">

                        <span>
                            <?php echo htmlspecialchars($product['brand'] ?? ''); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h3>

                        <div class="offer-price">

                            <strong>
                                $<?php echo htmlspecialchars($product['price']); ?>
                            </strong>

                        </div>

                        <a href="<?php echo htmlspecialchars($offerLink); ?>">
                            Shop Now →
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- BEAUTY QUIZ -->

    <section class="beauty-quiz-banner">

        <div class="beauty-quiz-image">

            <img src="images/main3.jpg" alt="Beauty Quiz">

        </div>

        <div class="beauty-quiz-content">

            <p>FIND YOUR PERFECT ROUTINE</p>

            <h2>Not sure what your skin needs?</h2>

            <span>
                Take our beauty quiz and discover products
                that fit your skin and beauty needs.
            </span>

            <a href="quiz.html">
                Take the Beauty Quiz →
            </a>

        </div>

    </section>

    <!-- TRENDING PRODUCTS -->

    <section class="trending-section">

        <div class="shop-title">

            <p>WHAT EVERYONE IS LOVING</p>

            <h2>Trending Now</h2>

            <span>
                Discover the beauty products everyone is talking about.
            </span>

        </div>

        <div class="trending-grid">

            <?php foreach ($trendingProducts as $product):

                $trendImages = !empty($product['images'])
                    ? explode('|', $product['images'])
                    : [$product['image'] ?? ''];

                $trendImage = trim($trendImages[0] ?? '');

                $trendLink = 'product.html?' . http_build_query([
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'brand' => $product['brand'],
                    'category' => $product['category'],
                    'images' => implode('|', $trendImages),
                    'desc' => $product['description'] ?? ''
                ]);

            ?>

                <a href="<?php echo htmlspecialchars($trendLink); ?>"
                   class="trending-card">

                    <div class="trending-image">

                        <span>Trending</span>

                        <img
                            src="<?php echo htmlspecialchars($trendImage); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>">

                    </div>

                    <div class="trending-info">

                        <small>
                            <?php echo htmlspecialchars($product['brand'] ?? ''); ?>
                        </small>

                        <h3>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h3>

                        <strong>
                            $<?php echo htmlspecialchars($product['price']); ?>
                        </strong>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- GLOWÈ GALLERY -->

    <section class="glowe-gallery">

        <div class="shop-title">

            <p>THE GLOWÈ EDIT</p>

            <h2>Beauty Inspo</h2>

            <span>
                A little inspiration for your next beauty look.
            </span>

        </div>

        <div class="gallery-grid">

            <a href="makeup.php">
                <img src="images/makeup/CALLA Makeup Lifter Eyelash Curler-2.jpg"
                     alt="Makeup">
            </a>

            <a href="skincare.php">
                <img src="images/skincare/eucerin-hand-1.jpg"
                     alt="Skincare">
            </a>

            <a href="haircare.php">
                <img src="images/haircare/fino-hair-mask-1.jpg"
                     alt="Hair Care">
            </a>

            <a href="makeup.php">
                <img src="images/makeup/Rimmel London Professional Eyebrow Pencil -001Dark Brown -3.jpg"
                     alt="Beauty">
            </a>

            <a href="skincare.php">
                <img src="images/skincare/vaseline-hand-lotion-2.jpg"
                     alt="Skincare">
            </a>

            <a href="haircare.php">
                <img src="images/haircare/garnier-rice-water-conditioner-2.jpg"
                     alt="Hair Care">
            </a>

        </div>

    </section>

</main>

<!-- EXISTING JAVASCRIPT FILES -->

<script src="js/cart.js?v=10"></script>
<script src="js/product.js"></script>
<script src="js/script.js"></script>
<script src="js/search.js"></script>
<script src="js/shop.js"></script>

<!-- SHOP FILTER AND SEARCH -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("shopSearch");
    const category = document.getElementById("categoryFilter");
    const sort = document.getElementById("priceSort");

    const results = document.getElementById("filteredResults");
    const grid = document.getElementById("filteredProductGrid");
    const title = document.getElementById("filteredTitle");
    const noProducts = document.getElementById("noProducts");

    const originalSections = document.querySelectorAll(
        ".shop-products-section, .main-category, .special-offers, .trending-section"
    );

    function filterProducts() {

        const searchValue = search.value.toLowerCase().trim();
        const categoryValue = category.value;
        const sortValue = sort.value;

        const products = Array.from(
            grid.querySelectorAll(".shop-product")
        );

        let visibleProducts = products.filter(product => {

            const name = product.dataset.name || "";
            const brand = product.dataset.brand || "";
            const productCategory = product.dataset.category || "";

            const matchesSearch =
                name.includes(searchValue) ||
                brand.includes(searchValue);

            const matchesCategory =
                categoryValue === "all" ||
                productCategory === categoryValue;

            return matchesSearch && matchesCategory;

        });

        visibleProducts.sort((a, b) => {

            const priceA = parseFloat(a.dataset.price) || 0;
            const priceB = parseFloat(b.dataset.price) || 0;

            if (sortValue === "low") {
                return priceA - priceB;
            }

            if (sortValue === "high") {
                return priceB - priceA;
            }

            return 0;

        });

        products.forEach(product => {
            product.style.display = "none";
        });

        visibleProducts.forEach(product => {
            product.style.display = "";
            grid.appendChild(product);
        });

        results.style.display = "block";

        originalSections.forEach(section => {
            section.style.display = "none";
        });

        if (searchValue) {

            title.textContent = "Search Results";

        } else if (categoryValue !== "all") {

            title.textContent =
                category.options[category.selectedIndex].text;

        } else {

            title.textContent = "All Products";

        }

        noProducts.style.display =
            visibleProducts.length === 0 ? "block" : "none";

        grid.style.display =
            visibleProducts.length === 0 ? "none" : "grid";

    }

    function resetFilter() {

        results.style.display = "none";

        originalSections.forEach(section => {
            section.style.display = "";
        });

        noProducts.style.display = "none";
        grid.style.display = "grid";

    }

    search.addEventListener("input", function () {

        if (
            search.value.trim() === "" &&
            category.value === "all" &&
            sort.value === "default"
        ) {

            resetFilter();

        } else {

            filterProducts();

        }

    });

    category.addEventListener("change", function () {

        if (
            search.value.trim() === "" &&
            category.value === "all" &&
            sort.value === "default"
        ) {

            resetFilter();

        } else {

            filterProducts();

        }

    });

    sort.addEventListener("change", function () {

        if (
            search.value.trim() === "" &&
            category.value === "all" &&
            sort.value === "default"
        ) {

            resetFilter();

        } else {

            filterProducts();

        }

    });

});

</script>

</body>
</html>
