
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Glowé Beauty</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <a href="makeup.php">Makeup</a>
            <a href="haircare.php">Hair care</a>
            <a href="quiz.php">Skin Quiz</a>
            <a href="cart.html">
                <i class="far fa-shopping-bag"></i> 🛍️
            </a>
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

        <form action="search.php" method="GET" class="search-box">

            <i class="fas fa-search"></i>

            <input
                type="text"
                id="productSearch"
                name="search"
                placeholder="Search for products..."
                required
            >

        </form>

    </div>


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="hero-slider" id="heroSlider">

            <div class="hero-slide active">
                <img src="images/eman.jpg" alt="Glowé Beauty">
            </div>

            <div class="hero-slide">
                <img src="images/main2.jpg" alt="Glowé Beauty">
            </div>

            <div class="hero-slide">
                <img src="images/main3.jpg" alt="Glowé Beauty">
            </div>

            <div class="hero-slide">
                <img src="images/hair3.jpg" alt="Hair care">
            </div>

            <div class="hero-slide">
                <img src="images/hair2.jpg" alt="Hair care">
            </div>

        </div>

        <div class="hero-content">

            <p class="small-title">WELCOME TO GLOWÉ</p>

            <h1>Discover Your Glowé</h1>

            <p>
                Your skin. Your beauty.
                Your perfect routine.
            </p>

            <a href="shop.php" class="shop-button">
                Shop now
            </a>

        </div>

    </section>


    <!-- CATEGORIES -->

    <section class="categories">

        <div class="section-title">

            <p>EXPLORE OUR WORLD</p>

            <h2>Beauty Essentials</h2>

        </div>

        <div class="category-container">

            <!-- SKINCARE -->

            <div class="home-category-card">

                <div class="product-img-wrapper">

                    <img
                        src="images/skin.jpg"
                        alt="Skincare"
                        class="main-img"
                    >

                    <img
                        src="images/skincare2.jpg"
                        alt="Skincare"
                        class="hover-img"
                    >

                </div>

                <span>01</span>

                <h3>Skincare</h3>

                <p>
                    Discover a skincare routine made for your skin.
                </p>

                <a href="skincare.php">
                    Explore Skincare
                </a>

            </div>


            <!-- MAKEUP -->

            <div class="home-category-card">

                <div class="product-img-wrapper">

                    <img
                        src="images/makeup1.jpg"
                        alt="Makeup"
                        class="main-img"
                    >

                    <img
                        src="images/makeup2.jpg"
                        alt="Makeup"
                        class="hover-img"
                    >

                </div>

                <span>02</span>

                <h3>Makeup</h3>

                <p>
                    Define your beauty with sleek and radiant essentials.
                </p>

                <a href="makeup.php">
                    Explore Makeup
                </a>

            </div>


            <!-- HAIRCARE -->

            <div class="home-category-card">

                <div class="product-img-wrapper">

                    <img
                        src="images/hair.jpg"
                        alt="Haircare"
                        class="main-img"
                    >

                    <img
                        src="images/hair2.jpg"
                        alt="Haircare"
                        class="hover-img"
                    >

                </div>

                <span>03</span>

                <h3>Hair care</h3>

                <p>
                    Give your crown the luxurious care it deserves.
                </p>

                <a href="haircare.php">
                    Explore Hair care
                </a>

            </div>

        </div>

    </section>


    <!-- PRODUCT SECTION -->

    <section
        id="product-card"
        class="section-title"
        style="text-align: center;"
    >

        <h2>All Your Beauty Favorites</h2>

        <p>
            Discover top-picked skincare, haircare, and makeup products in one place
        </p>

    </section>


    <!-- JAVASCRIPT -->

    <script src="js/cart.js"></script>

    <script src="js/product.js"></script>

    <script src="js/script.js"></script>

</body>

</html>
