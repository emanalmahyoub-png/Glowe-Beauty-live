
<?php
include 'database.php';

// جلب منتجات العناية بالبشرة
$sql = "SELECT * FROM products
        WHERE category = 'skincare'
        ORDER BY id ASC";

$result = mysqli_query($conn, $sql);

// الأقسام الأصلية
$categories = [
    'cleanser' => 'Cleanser',
    'toner' => 'Toner',
    'serum' => 'Serum',
    'moisturizer' => 'Moisturizer',
    'sunscreen' => 'Sunscreen',
    'eyecare' => 'Eye Care',
    'exfoliator' => 'Exfoliator',
    'facemask' => 'Face Mask',
    'lipcare' => 'Lip Care',
    'toolsforcare' => 'Tool for care'
];

$productsByCategory = [];

foreach ($categories as $key => $label) {
    $productsByCategory[$key] = [];
}

// توزيع المنتجات حسب التصنيف
if ($result) {
    while ($product = mysqli_fetch_assoc($result)) {
        $subcategory = strtolower(trim($product['subcategory'] ?? ''));

        if (isset($productsByCategory[$subcategory])) {
            $productsByCategory[$subcategory][] = $product;
        }
    }
}

// حماية النصوص
function cleanOutput($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skincare - Glowé</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        /* إظهار الأقسام المختارة فقط */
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

        /* صور المنتجات */
        .slider-container {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            width: 100%;
        }

        .slider-container img {
            flex: 0 0 100%;
            width: 100%;
            scroll-snap-align: start;
            object-fit: contain;
        }

        .slider-container::-webkit-scrollbar {
            display: none;
        }

        .slider-dots {
            display: flex;
            justify-content: center;
            gap: 7px;
            margin-top: 10px;
        }

        .slider-dots .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #bbb;
            cursor: pointer;
            display: inline-block;
        }

        .slider-dots .dot.active {
            background: #333;
        }

        .product-details-link {
            color: inherit;
            text-decoration: none;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">
        Glowé
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="skincare.php">Skincare</a>
        <a href="haircare.php">Hair care</a>
        <a href="makeup.php">Makeup</a>
        <a href="quiz.php">Skin Quiz</a>
        <a href="cart.html">My Bag 🛍️</a>
    </nav>

    <div class="cart">
        <a href="cart.html" class="cart-button">
            🛍️
            <span>My Bag</span>
        </a>
    </div>

</header>


<!-- SEARCH BAR -->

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


<!-- PAGE HEADER AND CATEGORIES -->

<section class="shop-header">

    <p>GLOWÉ SKINCARE</p>
    <h1>Care for Your Skin</h1>

    <div class="categories-strip">

        <a href="#all" class="category-card">
            <img src="images/skincare/all.png" alt="All">
            <h3>الكل</h3>
        </a>

        <a href="#cleanser" class="category-card">
            <img src="images/skincare/cleanser.jpg" alt="Cleanser">
            <h3>Cleanser</h3>
        </a>

        <a href="#toner" class="category-card">
            <img src="images/skincare/the-ordinary-glycolic-1.jpg" alt="Toner">
            <h3>Toner</h3>
        </a>

        <a href="#serum" class="category-card">
            <img src="images/skincare/serum-Niacinamide.jpg" alt="Serum">
            <h3>Serum</h3>
        </a>

        <a href="#moisturizer" class="category-card">
            <img src="images/skincare/la-roche-posay-1.jpg" alt="Moisturizer">
            <h3>Moisturizer</h3>
        </a>

        <a href="#sunscreen" class="category-card">
            <img src="images/skincare/sunscreen.jpg" alt="Sunscreen">
            <h3>Sunscreen</h3>
        </a>

        <a href="#eyecare" class="category-card">
            <img src="images/skincare/axis-y-eye-serum-1.jpg" alt="Eye Care">
            <h3>Eye Care</h3>
        </a>

        <a href="#exfoliator" class="category-card">
            <img src="images/skincare/dr-althea-cream-1.jpg" alt="Exfoliator">
            <h3>Exfoliator</h3>
        </a>

        <a href="#facemask" class="category-card">
            <img src="images/skincare/im-sorry-eye-patches-1.jpg" alt="Face Mask">
            <h3>Face Mask</h3>
        </a>

        <a href="#lipcare" class="category-card">
            <img src="images/skincare/vaseline-rosy-lips-1.jpg" alt="Lip Care">
            <h3>Lip Care</h3>
        </a>

        <a href="#toolsforcare" class="category-card">
            <img src="images/skincare/flamingo-razors-1.jpg" alt="Tools for Care">
            <h3>Tool for care</h3>
        </a>

    </div>

</section>


<!-- PRODUCTS FROM DATABASE -->

<?php foreach ($categories as $categoryKey => $categoryName): ?>

    <div id="<?php echo cleanOutput($categoryKey); ?>"
         class="category-group">

        <?php foreach ($productsByCategory[$categoryKey] as $product): ?>

            <?php
                // قراءة صور المنتج من قاعدة البيانات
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

                // رابط تفاصيل المنتج
                $detailsLink = 'product.html?' . http_build_query([
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'brand' => $product['brand'],
                    'category' => 'skincare',
                    'images' => implode('|', $images),
                    'desc' => $product['description'] ?? ''
                ]);
            ?>

            <div class="product-card <?php echo cleanOutput($categoryKey); ?>">

                <div class="pro">

                    <!-- PRODUCT IMAGES -->

                    <div class="product-img-wrapper">

                        <a href="<?php echo cleanOutput($detailsLink); ?>">

                            <div class="slider-container">

                                <?php foreach ($images as $img): ?>

                                    <img
                                        src="<?php echo cleanOutput($img); ?>"
                                        alt="<?php echo cleanOutput($product['name']); ?>"
                                    >

                                <?php endforeach; ?>

                            </div>

                        </a>

                        <?php if (count($images) > 1): ?>

                            <div class="slider-dots">

                                <?php foreach ($images as $index => $img): ?>

                                    <span
                                        class="dot <?php echo $index === 0 ? 'active' : ''; ?>"
                                        onclick="showSlide(this, <?php echo $index; ?>)"
                                    ></span>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- PRODUCT DETAILS -->

                    <div class="des">

                        <span>
                            <?php echo cleanOutput($product['brand']); ?>
                        </span>

                        <h3>
                            <a
                                class="product-details-link"
                                href="<?php echo cleanOutput($detailsLink); ?>"
                            >
                                <?php echo cleanOutput($product['name']); ?>
                            </a>
                        </h3>

                        <strong>
                            $<?php echo cleanOutput($product['price']); ?>
                        </strong>

                    </div>


                    <!-- QUANTITY -->

                    <div class="quantity-control">

                        <button type="button"
                                onclick="decreaseQuantity(this)">-</button>

                        <span class="quantity-count">1</span>

                        <button type="button"
                                onclick="increaseQuantity(this)">+</button>

                    </div>


                    <!-- ADD TO CART -->

<button
    class="add-cart"
    data-id="<?php echo (int)$product['id']; ?>"
    data-name="<?php echo cleanOutput($product['name']); ?>"
    data-price="<?php echo cleanOutput($product['price']); ?>"
    data-image="<?php echo cleanOutput($mainImage); ?>"
    data-images="<?php echo cleanOutput(json_encode($images)); ?>"
>
    Add to Bag 🛍️
</button>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php endforeach; ?>


<!-- JAVASCRIPT -->

<script>

// عرض جميع الأقسام أو قسم محدد

const categoryLinks = document.querySelectorAll('.category-card');
const categoryGroups = document.querySelectorAll('.category-group');

function showCategory(category) {

    categoryGroups.forEach(group => {

        if (category === 'all' || group.id === category) {
            group.classList.add('active');
        } else {
            group.classList.remove('active');
        }

    });

}

categoryLinks.forEach(link => {

    link.addEventListener('click', function(event) {

        event.preventDefault();

        const category = this.getAttribute('href').substring(1);

        showCategory(category);

        history.replaceState(null, '', '#' + category);

    });

});


// فتح القسم المناسب عند تحميل الصفحة

const initialCategory = window.location.hash.substring(1).toLowerCase();

if (initialCategory === 'all' ||
    categoryLinks.length && Array.from(categoryLinks).some(
        link => link.getAttribute('href') === '#' + initialCategory
    )) {

    showCategory(initialCategory || 'all');

} else {

    showCategory('all');

}


// تحريك صور المنتج عند الضغط على النقاط

function showSlide(dot, index) {

    const wrapper = dot.closest('.product-img-wrapper');
    const container = wrapper.querySelector('.slider-container');
    const slides = container.querySelectorAll('img');
    const dots = wrapper.querySelectorAll('.dot');

    if (slides[index]) {
        container.scrollTo({
            left: slides[index].offsetLeft,
            behavior: 'smooth'
        });
    }

    dots.forEach((item, i) => {
        item.classList.toggle('active', i === index);
    });

}


// تحديث النقاط عند سحب الصور

document.querySelectorAll('.product-img-wrapper').forEach(wrapper => {

    const container = wrapper.querySelector('.slider-container');
    const dots = wrapper.querySelectorAll('.dot');

    if (!container || dots.length === 0) return;

    container.addEventListener('scroll', function() {

        const index = Math.round(
            container.scrollLeft / container.clientWidth
        );

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });

    });

});


// البحث عن المنتجات

const searchInput = document.getElementById('productSearch');

searchInput.addEventListener('input', function() {

    const searchValue = this.value.toLowerCase().trim();

    categoryGroups.forEach(group => {

        let hasMatch = false;

        group.querySelectorAll('.product-card').forEach(card => {

            const matches = card.textContent
                .toLowerCase()
                .includes(searchValue);

            card.style.display = matches ? '' : 'none';

            if (matches) {
                hasMatch = true;
            }

        });

        if (searchValue !== '') {
            group.classList.toggle('active', hasMatch);
        }

    });

    if (searchValue === '') {

        showCategory('all');

    }

});


// حفظ منتجات Skincare للمنتجات المرتبطة

const skincareProducts = [];

document.querySelectorAll('.product-card').forEach(card => {

    const link = card.querySelector('a[href*="product.html"]');

    if (link) {
        skincareProducts.push(link.getAttribute('href'));
    }

});

localStorage.setItem(
    'skincare_products',
    JSON.stringify(skincareProducts)
);

</script>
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

<!-- EXISTING PROJECT FILES -->

<script src="js/cart.js?v=10"></script>
<script src="js/script.js"></script>
<script src="js/product.js"></script>
<script src="js/search.js"></script>

</body>
</html>
