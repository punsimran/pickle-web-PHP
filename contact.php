<?php require_once 'includes/header.php'; ?>

<main class="contact-page">
    <section class="contact-hero">
        <h1>Contact Us</h1>
    </section>

    <div class="contact-container">
        <div class="contact-form-card">
            <h2>Send Us a Message</h2>
            <form action="contact_process.php" method="POST" class="contact-form">
                <?php if (isset($_SESSION['contact_success'])): ?>
                <div class="alert alert-success">
        <?php echo $_SESSION['contact_success']; unset($_SESSION['contact_success']); ?>
    </div>
<?php endif; ?>

                <input type="text" name="name" placeholder="Full Name *" required>
                <input type="email" name="email" placeholder="Email *" required>
                <input type="text" name="phone" placeholder="Phone">
                <textarea name="message" rows="5" placeholder="Your Message *" required></textarea>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>

        <div class="contact-info-card">
            <h2>Our Location</h2>
            <iframe src="https://maps.google.com/maps?q=Kathmandu&t=&z=13&ie=UTF8&iwloc=&output=embed" class="map-frame" allowfullscreen></iframe>

            <div class="contact-details">
                <p><strong>Email:</strong> support@picklehouse.com</p>
                <p><strong>Phone:</strong> +977-1234567890</p>
                <p><strong>Location:</strong> Kathmandu, Nepal</p>
            </div>

            <div class="social-icons">
                <a href="https://www.facebook.com/simran.pun.549"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/simranpun_/"><i class="fab fa-instagram"></i></a>
                <a href="https://x.com/simranpun"><i class="fab fa-twitter"></i></a>
                <a href="https://www.linkedin.com/in/simranpun/"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
</main>

<style>
.alert-success {
    background-color: #e6ffed;
    border: 1px solid #b4f0c2;
    color: #246c3c;
    padding: 15px;
    margin: 20px auto;
    border-radius: 5px;
    max-width: 600px;
    text-align: center;
}
.contact-page {
    padding: 50px 20px;
    max-width: 1200px;
    margin: auto;
    font-family: 'Segoe UI', sans-serif;
    color: #222;
}
.contact-hero {
    text-align: center;
    margin-bottom: 40px;
}
.contact-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
}
.contact-container {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    justify-content: space-between;
}
.contact-form-card, .contact-info-card {
    flex: 1 1 480px;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}
.contact-form input, .contact-form textarea {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.contact-form button {
    padding: 12px 20px;
    border: none;
    background-color: #007bff;
    color: #fff;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.contact-form button:hover {
    background-color: #0056b3;
}
.map-frame {
    width: 100%;
    height: 230px;
    border: none;
    border-radius: 6px;
    margin: 15px 0;
}
.contact-details p {
    margin: 8px 0;
}
.social-icons {
    margin-top: 15px;
}
.social-icons a {
    display: inline-block;
    margin-right: 12px;
    font-size: 1.2rem;
    color: #007bff;
    transition: color 0.3s;
}
.social-icons a:hover {
    color: #0056b3;
}
</style>

<!-- FontAwesome for icons -->
<script src="https://kit.fontawesome.com/your-fontawesome-kit-code.js" crossorigin="anonymous"></script>

<?php require_once 'includes/footer.php'; ?>