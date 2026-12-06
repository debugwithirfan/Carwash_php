<?php include('header.php'); ?>

<style>
.about-hero {
    background: url('images/about-banner.jpg') no-repeat center center;
    background-size: cover;
    height: 300px;
    position: relative;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
}
.about-hero h1 {
    font-size: 48px;
    font-weight: bold;
    background: rgba(0,0,0,0.5);
    padding: 20px 40px;
    border-radius: 10px;
}
.about-section {
    padding: 60px 0;
}
.about-section h2 {
    font-weight: 600;
    margin-bottom: 30px;
    color: #2c3e50;
}
.about-section p {
    font-size: 16px;
    line-height: 1.8;
    color: #555;
}
.mission-icon {
    font-size: 40px;
    color: #3498db;
    margin-bottom: 15px;
}
</style>

<!-- Hero Banner -->
<div class="about-hero">
    <h1>About AutoCare Pro</h1>
</div>

<!-- About Content -->
<div class="container about-section">
    <div class="row">
        <div class="col-md-6">
            <h2>Who We Are</h2>
            <p>
                AutoCare Pro is a modern car maintenance and washing service platform designed especially for customers who value convenience and quality.
                We empower users to book car services online and enjoy reliable doorstep support with just a few clicks.
                Our team includes trained professionals, equipped with the best tools, ready to serve anywhere in your city.
            </p>
            <p>
                Whether it's regular maintenance or a full detailing service, AutoCare Pro ensures that your vehicle stays clean, safe, and road-ready.
                We believe in transparency, quick service, and customer satisfaction.
            </p>
        </div>
        <div class="col-md-6">
            <img src="images/car-wash-about.jpg" alt="About AutoCare" class="img-responsive img-rounded">
        </div>
    </div>
</div>

<!-- Our Mission -->
<div class="container about-section">
    <div class="row text-center">
        <h2>Our Mission</h2>
        <div class="col-md-4">
            <i class="fa fa-handshake-o mission-icon"></i>
            <h4>Customer Satisfaction</h4>
            <p>We aim to deliver the best experience for every customer through reliable, transparent and professional service.</p>
        </div>
        <div class="col-md-4">
            <i class="fa fa-bolt mission-icon"></i>
            <h4>Fast & Efficient</h4>
            <p>With real-time booking and skilled teams, we ensure timely delivery of all services at your location.</p>
        </div>
        <div class="col-md-4">
            <i class="fa fa-cogs mission-icon"></i>
            <h4>Smart Technology</h4>
            <p>We are transforming traditional car services using digital tools for easier management and better reach.</p>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
