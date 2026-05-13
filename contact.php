<?php 
// Include your existing navbar and database connection
include 'navbar.php'; 
include 'config/db.php'; 

$message_status = "";

// Form Processing Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_enquiries (name, email, phone, subject, message) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        $message_status = "success";
    } else {
        $message_status = "error";
    }
}
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="Assets/logo.png">
<style>
    /* CRITICAL FIX: Overflow handling to protect sticky navbar */
    #contact-interior-main-wrapper {
        max-width: 100%;
        overflow-x: hidden;
        font-family: 'Montserrat', sans-serif;
        background: #ffffff;
    }

    /* --- HERO SECTION --- */
    .contact-interior-hero {
        height: 60vh;
        background: linear-gradient(rgba(25, 45, 70, 0.85), rgba(25, 45, 70, 0.85)), url('Assets/contact-hero.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
    }
    .contact-interior-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(36px, 8vw, 65px);
        font-weight: 900;
        margin: 0;
    }
    .contact-interior-hero span {
        color: #AF8F5E;
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 6px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    /* --- INFO CARDS --- */
    .contact-interior-info-grid {
        padding: 80px 0;
        background: #fdfdfd;
    }
    .contact-interior-info-card {
        text-align: center;
        padding: 40px 20px;
        background: #fff;
        border: 1px solid #eee;
        transition: 0.4s ease;
        height: 100%;
    }
    .contact-interior-info-card:hover {
        transform: translateY(-10px);
        border-color: #AF8F5E;
        box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    }
    .contact-interior-info-card i {
        font-size: 30px;
        color: #AF8F5E;
        margin-bottom: 20px;
    }
    .contact-interior-info-card h4 {
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        color: #192D46;
        margin-bottom: 10px;
    }
    .contact-interior-info-card p {
        font-size: 14px;
        color: #666;
        margin: 0;
        line-height: 1.6;
    }

    /* --- FORM SECTION --- */
    .contact-interior-form-section {
        padding: 100px 0;
    }
    .contact-interior-form-box {
        background: #fff;
        padding: 50px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.08);
        border-radius: 4px;
    }
    .form-control-sharma {
        width: 100%;
        padding: 15px 20px;
        margin-bottom: 20px;
        border: 1px solid #e1e1e1;
        font-family: 'Montserrat', sans-serif;
        font-size: 14px;
        transition: 0.3s;
    }
    .form-control-sharma:focus {
        border-color: #AF8F5E;
        outline: none;
        box-shadow: 0 0 10px rgba(175, 143, 94, 0.1);
    }
    .btn-sharma-submit {
        background: #AF8F5E;
        color: #fff;
        border: none;
        padding: 16px 40px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 13px;
        cursor: pointer;
        transition: 0.4s;
        width: 100%;
    }
    .btn-sharma-submit:hover {
        background: #192D46;
        transform: translateY(-3px);
    }

    /* --- MAP --- */
    .contact-interior-map-container {
        height: 450px;
        width: 100%;
        filter: grayscale(100%) invert(90%) contrast(90%); /* Elegant Dark/Gray Map */
    }

    /* Success/Error Alerts */
    .alert-sharma {
        padding: 15px;
        margin-bottom: 25px;
        border-radius: 2px;
        font-size: 14px;
        text-align: center;
    }
    .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
    .alert-error { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }

    @media (max-width: 768px) {
        .contact-interior-form-box { padding: 30px 20px; }
        .contact-interior-hero { height: 50vh; }
    }
</style>

<div id="contact-interior-main-wrapper">

    <section class="contact-interior-hero" data-aos="fade-in">
        <div class="container">
            <span data-aos="fade-up">Get In Touch</span>
            <h1 data-aos="fade-up" data-aos-delay="200">Connect With <b>Us.</b></h1>
        </div>
    </section>

    <section class="contact-interior-info-grid">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="contact-interior-info-card">
                        <i class="fas fa-location-dot"></i>
                        <h4>Visit Office</h4>
                        <p>Dhansar, Dhanbad, <br>Jharkhand - 828106</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-interior-info-card">
                        <i class="fas fa-phone-volume"></i>
                        <h4>Call Us</h4>
                        <p>+91 72770 62522 <br>Mon - Sat (10am - 7pm)</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="contact-interior-info-card">
                        <i class="fas fa-paper-plane"></i>
                        <h4>Email Us</h4>
                        <p>info@sharmainterior.com <br>support@sharmainterior.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-interior-form-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-interior-form-box" data-aos="zoom-in">
                        <h2 style="font-family:'Playfair Display'; text-align:center; margin-bottom:40px; color:#192D46;">Send Us a Message</h2>
                        
                        <?php if($message_status == "success"): ?>
                            <div class="alert-sharma alert-success"><i class="fas fa-check-circle me-2"></i> Thank you! Your message has been saved successfully.</div>
                        <?php elseif($message_status == "error"): ?>
                            <div class="alert-sharma alert-error"><i class="fas fa-exclamation-circle me-2"></i> Oops! Something went wrong. Please try again.</div>
                        <?php endif; ?>

                        <form action="contact.php" method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control-sharma" placeholder="Your Full Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control-sharma" placeholder="Your Email Address" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="phone" class="form-control-sharma" placeholder="Phone Number" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="subject" class="form-control-sharma" placeholder="Subject">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control-sharma" rows="6" placeholder="How can we help you?" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-sharma-submit">Send Message <i class="fas fa-long-arrow-right ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="contact-interior-map-container" data-aos="fade-up">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14605.346853164478!2d86.41014264730628!3d23.77993077732296!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f696e709a3a96b%3A0xc07c393739794d20!2sDhansar%2C%20Dhanbad%2C%20Jharkhand%20828106!5e0!3m2!1sen!2sin!4v1714856000000!5m2!1sen!2sin" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

</div>

<?php 
// Include your existing footer
include 'footer.php'; 
?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>