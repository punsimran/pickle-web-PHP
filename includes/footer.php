<footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3> TangyAchar</h3>
                    <p>Spices with love.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/simran.pun.549"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/simranpun_"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/simranpun_/"><i class="fab fa-instagram"></i></a>
                        <a href="https://pin.it/4pJTH5Ef3"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="aboutus.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Categories</h3>
                    <ul>
                        <?php
                        $categories = get_categories();
                        $count = 0;
                        foreach ($categories as $category) {
                            echo '<li><a href="shop.php?category=' . $category['id'] . '">' . $category['name'] . '</a></li>';
                            $count++;
                            if ($count >= 5) break;
                        }
                        ?>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter for the latest updates and offers.</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email address" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="copyright">
                    &copy; <?php echo date('Y'); ?> TangyAchar. All Rights Reserved.
                </div>
                <div class="payment-methods">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>