<div class="product-card">
    <!-- Badge -->
    <div class="product-badge">
        <?php if ($product['stock'] <= 0): ?>
            <span class="badge out-of-stock">Out of Stock</span>
        <?php elseif (!empty($product['is_sale'])): ?>
            <span class="badge sale">Sale</span>
        <?php elseif (!empty($product['is_new'])): ?>
            <span class="badge new">New</span>
        <?php endif; ?>
    </div>

    <!-- Product Image & Overlay -->
    <a href="product.php?id=<?php echo $product['id']; ?>">
        <div class="product-img">
            <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                 onerror="this.onerror=null;this.src='assets/images/products/default.jpg';">
            
            <div class="product-overlay">
                <div class="overlay-content">
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm">View Pickle</a>
                    <?php if ($product['stock'] > 0): ?>
                        <form action="cart_actions.php" method="POST">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </a>

    <!-- Product Info -->
    <div class="product-info">
        <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
        
        <h3 class="product-name">
            <a href="product.php?id=<?php echo $product['id']; ?>">
                <?php echo htmlspecialchars($product['name']); ?>
            </a>
        </h3>

        <div class="product-price">
            <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): ?>
                <span class="old-price"><?php echo format_price($product['old_price']); ?></span>
            <?php endif; ?>
            <span class="current-price"><?php echo format_price($product['price']); ?></span>
        </div>

        <!-- Product Rating -->
        <div class="product-rating">
            <?php
            $rating = $product['rating'] ?? rand(4, 5);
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
            <span class="rating-count">(<?php echo $product['reviews'] ?? rand(5, 50); ?>)</span>
        </div>
    </div>
</div>
