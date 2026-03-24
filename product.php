<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get product details
$product = get_product($product_id);

// If product not found, redirect to shop
if (!$product) {
    $_SESSION['message'] = 'Product not found.';
    $_SESSION['message_type'] = 'error';
    header('Location: shop.php');
    exit;
}

// Get related products
$related_products = get_related_products($product_id, $product['category_id']);
?>

<main class="container">
    <div class="breadcrumb">
        <a href="index.php">Home</a> &gt;
        <a href="shop.php">Shop</a> &gt;
        <a href="shop.php?category=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a> &gt;
        <span><?php echo $product['name']; ?></span>
    </div>

    <div class="product-details">
        <div class="product-gallery">
            <div class="main-image">
                <img src="assets/images/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            </div>
            <?php if (!empty($product['gallery'])): ?>
                <div class="thumbnail-images">
                    <?php
                    $all_images = array_merge([$product['image']], explode(',', $product['gallery']));
                    foreach ($all_images as $index => $image):
                        $active_class = $index === 0 ? 'active' : '';
                        echo '<div class="thumbnail ' . $active_class . '">';
                        echo '<img src="assets/images/products/' . trim($image) . '" alt="' . $product['name'] . '">';
                        echo '</div>';
                    endforeach;
                    ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="product-info">
            <h1 class="product-title"><?php echo $product['name']; ?></h1>

            <div class="product-meta">
                <div class="product-rating">
                    <?php
                    $rating = isset($product['rating']) ? $product['rating'] : rand(3, 5);
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $rating) {
                            echo '<i class="fas fa-star"></i>';
                        } elseif ($i - 0.5 <= $rating) {
                            echo '<i class="fas fa-star-half-alt"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    ?>
                    <span class="rating-count"><?php echo isset($product['reviews']) ? '(' . $product['reviews'] . ' reviews)' : ''; ?></span>
                </div>
                <div class="product-category">
                    Category: <a href="shop.php?category=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a>
                </div>
            </div>

            <div class="product-price">
                <?php if (isset($product['old_price']) && $product['old_price'] > $product['price']): ?>
                    <span class="old-price"><?php echo format_price($product['old_price']); ?></span>
                    <span class="discount-badge">
                        <?php echo round((($product['old_price'] - $product['price']) / $product['old_price']) * 100); ?>% OFF
                    </span>
                <?php endif; ?>
                <span class="current-price"><?php echo format_price($product['price']); ?></span>
            </div>

            <div class="product-description"><?php echo $product['description']; ?></div>

            <div class="product-stock">
                <?php if ($product['stock'] > 0): ?>
                    <span class="in-stock"><i class="fas fa-check"></i> In Stock (<?php echo $product['stock']; ?>)</span>
                <?php else: ?>
                    <span class="out-of-stock"><i class="fas fa-times"></i> Out of Stock</span>
                <?php endif; ?>
            </div>

            <?php if ($product['stock'] > 0): ?>
                <form action="cart_actions.php" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                    <div class="quantity-selector">
                        <label for="quantity">Quantity:</label>
                        <div class="quantity-controls">
                            <button type="button" class="quantity-btn decrease">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button type="button" class="quantity-btn increase">+</button>
                        </div>
                    </div>

                    <div class="product-actions">
                        <button type="submit" class="btn btn-primary add-to-cart">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button type="button" class="btn btn-outline wishlist-btn">
                            <i class="far fa-heart"></i> Add to Wishlist
                        </button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>

    <!-- Tabs omitted for brevity -->

    <?php if (!empty($related_products)): ?>
        <section class="related-products">
            <h2>Related Products</h2>
            <div class="products-grid">
                <?php foreach ($related_products as $product): ?>
                    <?php include 'includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>