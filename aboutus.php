<?php require_once 'includes/header.php'; ?>

<main class="aboutus-container">
    <section class="about-hero">
        <div class="about-image">
            <img src="assets/images/team.jpg" alt="Our Pickle Team">
        </div>
        <div class="about-content">
            <h1>We Craft Pickles With Purpose 🥒</h1>
            <p>
                Welcome to <strong>Pickle Pantry</strong>, where our love for traditional flavors meets modern health awareness. 
                Our brand is built on authenticity, care, and community – each jar we deliver carries a story of family recipes, organic ingredients, 
                and the joy of home-style preservation.
            </p>
        </div>
    </section>

    <section class="about-hero">
        <div class="about-content">
            <h2>🎯 Our Mission</h2>
            <p>
                Our mission is to reintroduce the joy of authentic Nepali pickles into modern homes while promoting clean, healthy eating habits. 
                We aspire to support local farmers, uplift traditional food practices, and build a sustainable food ecosystem that values both taste and trust. 
                We believe in flavor with function — every pickle we craft is infused with wellness, love, and cultural identity.
            </p>
        </div>
        <div class="about-image">
            <img src="assets/images/mission.jpg" alt="Our Mission" />
        </div>
    </section>
</main>

<style>
.aboutus-container {
    max-width: 1080px;
    margin: 0 auto;
    padding: 50px 20px;
    color: #222;
    font-family: 'Segoe UI', sans-serif;
}
.about-hero {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 40px;
    margin-bottom: 60px;
}
.about-image img {
    width: 100%;
    max-width: 480px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}
.about-content {
    flex: 1;
}
.about-content h1, .about-content h2 {
    font-size: 2rem;
    color: #111;
    align-items: center;

}
.about-content p {
    font-size: 1.1rem;
    color: #444;
    line-height: 1.7;
    margin-top: 15px;
}
</style>

<?php require_once 'includes/footer.php'; ?>