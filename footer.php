<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* CRITICAL: KILL ALL HORIZONTAL SCROLL */
    #sharma-footer-lux-wrapper {
        max-width: 100%;
        overflow-x: hidden !important;
        background: #090f17; /* Matches the ultra-lux theme */
        color: #ffffff;
        font-family: 'Montserrat', sans-serif;
        padding-top: 80px;
        position: relative;
        border-top: 1px solid rgba(175, 143, 94, 0.2);
    }

    /* Logo & About Section */
    .sharma-footer-lux-logo {
        height: 70px;
        margin-bottom: 25px;
        filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
    }
    .sharma-footer-lux-about {
        font-size: 14px;
        line-height: 1.8;
        color: rgba(255,255,255,0.6);
        margin-bottom: 30px;
    }

    /* Heading Styles */
    .sharma-footer-lux-heading {
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        color: #AF8F5E;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 10px;
    }
    .sharma-footer-lux-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 30px;
        height: 2px;
        background: #AF8F5E;
    }

    /* Links & Icons */
    .sharma-footer-lux-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sharma-footer-lux-links li {
        margin-bottom: 15px;
    }
    .sharma-footer-lux-links a {
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 13px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .sharma-footer-lux-links a:hover {
        color: #AF8F5E;
        transform: translateX(5px);
    }

    /* Contact Info */
    .sharma-footer-lux-contact {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .sharma-footer-lux-contact-item {
        display: flex;
        gap: 15px;
    }
    .sharma-footer-lux-contact-item i {
        color: #AF8F5E;
        font-size: 18px;
        margin-top: 4px;
    }
    .sharma-footer-lux-contact-item span {
        font-size: 13px;
        color: rgba(255,255,255,0.7);
        line-height: 1.5;
    }

    /* Newsletter Box */
    .sharma-footer-lux-subscribe {
        position: relative;
        margin-top: 15px;
    }
    .sharma-footer-lux-input {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(175, 143, 94, 0.3);
        padding: 15px 20px;
        color: #fff;
        font-size: 12px;
        outline: none;
        transition: 0.3s;
    }
    .sharma-footer-lux-input:focus {
        border-color: #AF8F5E;
        background: rgba(255,255,255,0.08);
    }
    .sharma-footer-lux-sub-btn {
        background: #AF8F5E;
        color: #fff;
        border: none;
        padding: 10px 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-top: 15px;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
    }
    .sharma-footer-lux-sub-btn:hover {
        background: #fff;
        color: #090f17;
    }

    /* Social Icons Circle */
    .sharma-footer-lux-socials {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }
    .sharma-footer-lux-social-icon {
        width: 40px;
        height: 40px;
        border: 1px solid rgba(175, 143, 94, 0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-decoration: none;
        transition: 0.4s;
    }
    .sharma-footer-lux-social-icon:hover {
        background: #AF8F5E;
        border-color: #AF8F5E;
        transform: translateY(-5px);
    }

    /* Bottom Bar */
    .sharma-footer-lux-bottom {
        margin-top: 80px;
        padding: 30px 0;
        border-top: 1px solid rgba(255,255,255,0.05);
        text-align: center;
    }
    .sharma-footer-lux-bottom p {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: rgba(255,255,255,0.3);
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 991px) {
        #sharma-footer-lux-wrapper { padding-top: 60px; text-align: center; }
        .sharma-footer-lux-heading::after { left: 50%; transform: translateX(-50%); }
        .sharma-footer-lux-links a { justify-content: center; }
        .sharma-footer-lux-contact-item { justify-content: center; }
        .sharma-footer-lux-socials { justify-content: center; }
    }
</style>

<footer id="sharma-footer-lux-wrapper">
    <div class="container">
        <div class="row g-5">
            
            <div class="col-lg-4" data-aos="fade-up">
             
                <img src="Assets/logo.png" alt="Sharma Interior" class="sharma-footer-lux-logo">
                <p class="sharma-footer-lux-about">
                    Transforming architectural skeletons into living dreams since 2000. We specialize in high-end false ceilings, modular kitchens, and bespoke furniture crafted for the luxury lifestyle.
                </p>
                <div class="sharma-footer-lux-socials">
                    <a href="#" class="sharma-footer-lux-social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="sharma-footer-lux-social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="sharma-footer-lux-social-icon"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="sharma-footer-lux-social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <h4 class="sharma-footer-lux-heading">Navigation</h4>
                <ul class="sharma-footer-lux-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">Our Story</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <h4 class="sharma-footer-lux-heading">Contact Us</h4>
                <div class="sharma-footer-lux-contact">
                    <div class="sharma-footer-lux-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Dhansar, Dhanbad,<br>Jharkhand, India</span>
                    </div>
                    <div class="sharma-footer-lux-contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>+91 72770 62522</span>
                    </div>
                    <div class="sharma-footer-lux-contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@sharmainterior.com</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3" data-aos="fade-up" data-aos-delay="600">
                <h4 class="sharma-footer-lux-heading">Newsletter</h4>
                <p style="font-size: 12px; color: rgba(255,255,255,0.5); margin-bottom: 20px;">Subscribe to receive design inspiration and project updates.</p>
                <form class="sharma-footer-lux-subscribe">
                    <input type="email" class="sharma-footer-lux-input" placeholder="Your Email Address" required>
                    <button type="submit" class="sharma-footer-lux-sub-btn">Subscribe Now</button>
                </form>
            </div>

        </div>

        <div class="sharma-footer-lux-bottom">
            <p>&copy; 2026 Sharma Interior. All Rights Reserved. | Designed with Excellence.</p>
        </div>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 50
    });
</script>