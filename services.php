<?php 
// Include your existing navbar and database connection
include 'navbar.php'; 
include 'config/db.php'; 
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="Assets/logo.png">
<style>
    /* CRITICAL FIX: 
       We removed overflow-x: hidden from html/body because it breaks the sticky navbar.
       Horizontal scroll protection is now handled by the wrapper.
    */

    #services-interior-main-wrapper {
        max-width: 100%;
        overflow-x: hidden;
        font-family: 'Montserrat', sans-serif;
        background: #ffffff;
    }

    /* --- HERO SECTION --- */
    .services-interior-hero-section {
        height: 70vh;
        background: linear-gradient(rgba(25, 45, 70, 0.8), rgba(25, 45, 70, 0.8)), url('Assets/services-hero-bg.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        position: relative;
    }
    .services-interior-hero-section h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(38px, 8vw, 72px);
        font-weight: 900;
        margin: 0;
        letter-spacing: -1px;
    }
    .services-interior-hero-section span {
        color: #AF8F5E;
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 7px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    /* --- CONTENT INTRODUCTION --- */
    .services-interior-intro-block {
        padding: 100px 0 60px;
        text-align: center;
    }
    .services-interior-accent-line {
        width: 60px;
        height: 3px;
        background: #AF8F5E;
        margin: 0 auto 35px;
    }
    .services-interior-intro-block h2 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        color: #192D46;
        margin-bottom: 25px;
        font-weight: 700;
    }
    .services-interior-intro-block p {
        max-width: 850px;
        margin: 0 auto;
        color: #555;
        line-height: 2;
        font-size: 15px;
    }

    /* --- FEATURE CARDS --- */
    .services-interior-features-grid {
        padding: 80px 0 120px;
        background: #f9f9f9;
        border-top: 1px solid #eee;
    }
    .services-interior-feature-card {
        background: #fff;
        padding: 45px;
        border: 1px solid #f0f0f0;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        text-align: center;
    }
    .services-interior-feature-card:hover {
        border-color: #AF8F5E;
        box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        transform: translateY(-8px);
    }
    .services-interior-feature-card i {
        font-size: 32px;
        color: #AF8F5E;
        margin-bottom: 25px;
        display: block;
    }
    .services-interior-feature-card h4 {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        color: #192D46;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .services-interior-feature-card p {
        font-size: 14px;
        color: #777;
        line-height: 1.8;
        margin: 0;
    }

    /* Responsive Adjustments */
    @media (max-width: 991px) {
        .services-interior-hero-section { height: 60vh; }
        .services-interior-intro-block { padding: 60px 0 40px; }
        .services-interior-feature-card { padding: 30px; }
    }
</style>

<div id="services-interior-main-wrapper">

    <section class="services-interior-hero-section" data-aos="zoom-out">
        <div class="container">
            <span data-aos="fade-up">Professional Craftsmanship</span>
            <h1 data-aos="fade-up" data-aos-delay="200">Our <b>Services.</b></h1>
        </div>
    </section>

    <section class="services-interior-intro-block">
        <div class="container">
            <div class="services-interior-accent-line" data-aos="zoom-in"></div>
            <h2 data-aos="fade-up">Artistry in Construction</h2>
            <p data-aos="fade-up" data-aos-delay="200">
                Sharma Interior is an officially registered enterprise specializing in building completion and interior finishing. Based in Dhanbad, we bring architectural visions to life through precision-engineered ceilings, bespoke wooden wall coverings, and luxury floor laying.
            </p>
        </div>
    </section>

    <?php include 'home-services.php'; ?>

    <section class="services-interior-features-grid">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="services-interior-feature-card">
                        <i class="fas fa-check-double"></i>
                        <h4>Udyam Certified</h4>
                        <p>Our commitment to quality is backed by official Udyam registration (UDYAM-JH-04-0076051), ensuring professional standards in every specialized construction activity.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="services-interior-feature-card">
                        <i class="fas fa-ruler-combined"></i>
                        <h4>Specialized Finishing</h4>
                        <p>We excel in NIC-coded interior completion, ranging from sophisticated ceiling installations to the professional laying of parquet and wooden floor coverings.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="services-interior-feature-card">
                        <i class="fas fa-shapes"></i>
                        <h4>Structural Elegance</h4>
                        <p>From movable partitions to wall moldings, our services are designed to enhance both the aesthetic and structural integrity of your home or office space.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php 
// Include your existing footer
include 'footer.php'; 
?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1200,
        once: true,
        offset: 80
    });
</script>