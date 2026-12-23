
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Skin Quiz | Glowé Beauty</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navigation -->

    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="skincare.php">Skincare</a>
        <a href="makeup.php">Makeup</a>
        <a href="quiz.php">Skin Quiz</a>
        <a href="haircare.php">Hair Care</a>
        <a href="cart.html">My Bag 🛍</a>
    </nav>


    <!-- Quiz Header -->

    <section class="quiz-header">

        <span class="quiz-small-title">
            GLOWÉ BEAUTY
        </span>

        <h1>Skin Analysis ✨</h1>

        <p>
            Answer a few questions and we will recommend
            the perfect skincare routine for you.
        </p>

    </section>


    <!-- Question 1 -->

    <section class="quiz-box">

        <h2>1. What is your skin type?</h2>

        <label>
            <input type="radio" name="skin" value="oily">
            <span>Oily</span>
        </label>

        <label>
            <input type="radio" name="skin" value="dry">
            <span>Dry</span>
        </label>

        <label>
            <input type="radio" name="skin" value="combination">
            <span>Combination</span>
        </label>

        <label>
            <input type="radio" name="skin" value="normal">
            <span>Normal</span>
        </label>

    </section>


    <!-- Question 2 -->

    <section class="quiz-box">

        <h2>2. Do you have acne?</h2>

        <label>
            <input type="radio" name="acne" value="yes">
            <span>Yes</span>
        </label>

        <label>
            <input type="radio" name="acne" value="no">
            <span>No</span>
        </label>

    </section>


    <!-- Question 3 -->

    <section class="quiz-box">

        <h2>3. Is your skin sensitive?</h2>

        <label>
            <input type="radio" name="sensitive" value="yes">
            <span>Yes</span>
        </label>

        <label>
            <input type="radio" name="sensitive" value="no">
            <span>No</span>
        </label>

    </section>


    <!-- Question 4 -->

    <section class="quiz-box">

        <h2>4. What is your biggest skin concern?</h2>

        <label>
            <input type="radio" name="concern" value="acne">
            <span>Acne</span>
        </label>

        <label>
            <input type="radio" name="concern" value="dryness">
            <span>Dryness</span>
        </label>

        <label>
            <input type="radio" name="concern" value="darkspots">
            <span>Dark Spots</span>
        </label>

        <label>
            <input type="radio" name="concern" value="aging">
            <span>Fine Lines</span>
        </label>

    </section>


    <!-- Result Button -->

    <button id="resultBtn">
        Get My Routine ✨
    </button>


    <!-- Results -->

    <div id="result"></div>


    <!-- JavaScript -->

    <script src="js/quiz.js"></script>

    <script src="js/cart.js"></script>

    <script src="js/product.js"></script>

    <script src="js/script.js"></script>

    <script src="js/search.js"></script>

</body>

</html>
