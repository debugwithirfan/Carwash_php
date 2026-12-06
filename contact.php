<?php include('header.php'); ?>

<style>
.contact-hero {
    background: url('images/contact-banner.jpg') no-repeat center center;
    background-size: cover;
    height: 280px;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    position: relative;
}
.contact-hero h1 {
    font-size: 44px;
    font-weight: bold;
    background: rgba(0, 0, 0, 0.5);
    padding: 15px 30px;
    border-radius: 8px;
}

.contact-section {
    padding: 50px 0;
}

.contact-info h4 {
    margin-top: 20px;
    font-weight: 600;
}

.contact-info p {
    color: #555;
    font-size: 15px;
}

.form-control {
    border-radius: 4px;
    box-shadow: none;
}

.btn-contact {
    background-color: #3498db;
    color: white;
    font-weight: 600;
    border-radius: 30px;
    padding: 10px 30px;
    border: none;
}

.btn-contact:hover {
    background-color: #2980b9;
}
</style>

<!-- Banner -->
<div class="contact-hero">
    <h1>Contact Us</h1>
</div>

<!-- Contact Form & Info -->
<div class="container contact-section">
    <div class="row">
        <div class="col-md-6">
            <h3>Send us a Message</h3>
            <form action="contact_form_submit.php" method="POST">
                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Subject *</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Your Message *</label>
                    <textarea name="message" rows="5" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-contact">Submit Message</button>
            </form>
        </div>

        <div class="col-md-6 contact-info">
            <h3>Contact Information</h3>
            <h4><i class="fa fa-map-marker"></i> Office Address</h4>
            <p>AutoCare Pro HQ, Main Boulevard, Lahore, Pakistan</p>

            <h4><i class="fa fa-phone"></i> Phone</h4>
            <p>+92 300 1234567</p>

            <h4><i class="fa fa-envelope"></i> Email</h4>
            <p>support@autocarepro.pk</p>

            <h4><i class="fa fa-clock-o"></i> Working Hours</h4>
            <p>Monday – Saturday: 9:00 AM – 7:00 PM</p>
        </div>
    </div>
</div>

<!-- Google Map -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12" style="padding:0;">
            <iframe src="https://maps.google.com/maps?q=lahore%20pakistan&t=&z=13&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="350" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
