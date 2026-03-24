<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<main class="container">

    <!-- Hero Section with Background -->
    <section class="hero" style="background: url('assets/images/hero_bg.png') no-repeat center/cover; position: relative;">
        <div style="background-color: rgba(0, 0, 0, 0.6); position: absolute; inset: 0;"></div>
        <div class="hero-content" style="position: relative; z-index: 1; color: #fff; text-align: center; padding: 80px 20px;">
            <h1 style="font-size: 3rem; font-weight: bold;">Welcome to <span class="highlight" style="color: #facc15;">Pickle Pantry</span></h1>
            <p style="font-size: 1.2rem; margin: 10px 0 20px;">Home of mouth-watering pickles made with love!</p>
            <a href="shop.php" class="btn" style="background-color: #22c55e; color: #fff; padding: 12px 24px; border-radius: 6px; font-weight: 500; text-decoration: none;">Explore Pickles</a>
        </div>
    </section>

    <!-- Top Sellers Section -->
    <section class="featured-categories">
        <h2>Our Top Sellers</h2>
        <div class="categories-grid">
            <?php
            $top_sellers = [
                ["id" => 1, "name" => "Chicken Pickle", "image" => "products/chicken.jpg"],
                ["id" => 2, "name" => "Dalle Paste", "image" => "products/dalle.jpg"],
                ["id" => 3, "name" => "Napa Cabbage", "image" => "products/napacabbage_kimchi.webp"],
                ["id" => 4, "name" => "Mango Pickle", "image" => "products/mango.jpg"]
            ];
            foreach ($top_sellers as $item) {
                echo '<div class="category-card bordered">';
                echo '<a href="shop.php?product_id=' . $item['id'] . '">';
            echo '<div class="category-img"><img src="assets/images/' . $item['image'] . '" alt="' . $item['name'] . '"></div>';
    echo '<h3>' . $item['name'] . '</h3>';
    echo '</a>';
    echo '<a class="btn btn-accent add-to-cart" href="cart_actions.php?action=add&product_id=' . $item['id'] . '">Add to Cart</a>';
    echo '</div>';
}
            ?>
        </div>
    </section>

    <!-- Special Offer Section -->
    <section class="special-offer">
        <div class="offer-content">
            <h2>🔥 Hot & Spicy Deals</h2>
            <p>Get 20% off on selected pickles. Limited time only!</p>
            <a href="shop.php?offer=special" class="btn btn-accent">Grab Your Deal</a>
        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>