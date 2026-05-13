<?php 
// Include your existing navbar logic
include 'navbar.php'; 
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="Assets/logo.png">
<style>
    /* Prevent horizontal scroll on the wrapper instead of body to preserve sticky navbar */
    #sharma-interior-about-wrapper {
        max-width: 100%;
        overflow-x: hidden;
        font-family: 'Montserrat', sans-serif;
        background: #ffffff;
        color: #333;
    }

    /* --- HERO SECTION --- */
    .sharma-interior-hero {
        height: 70vh;
        background: linear-gradient(rgba(25, 45, 70, 0.8), rgba(25, 45, 70, 0.8)), url('Assets/about-hero.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        position: relative;
    }
    .sharma-interior-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(38px, 8vw, 70px);
        font-weight: 900;
        margin: 0;
    }
    .sharma-interior-hero span {
        color: #AF8F5E;
        display: block;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 6px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    /* --- COLLAGE SECTION --- */
    .sharma-interior-collage-container {
        padding: 100px 0;
        background: #fff;
    }
    .sharma-interior-collage-box {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 500px;
    }
    .sharma-interior-img-main {
        width: 75%;
        height: 480px;
        z-index: 2;
        border: 12px solid #fff;
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .sharma-interior-img-sub {
        position: absolute;
        width: 55%;
        height: 320px;
        bottom: -40px;
        right: 0;
        z-index: 3;
        border: 12px solid #fff;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .sharma-interior-collage-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 1.2s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .sharma-interior-collage-box:hover img { transform: scale(1.08); }

    /* --- BRAND PILLARS --- */
    .sharma-interior-pillar-section {
        padding: 80px 0;
        background: #192D46;
        color: #fff;
    }
    .sharma-interior-pillar-card {
        padding: 45px;
        border: 1px solid rgba(175, 143, 94, 0.2);
        height: 100%;
        transition: 0.4s ease;
        text-align: center;
    }
    .sharma-interior-pillar-card:hover {
        background: rgba(175, 143, 94, 0.05);
        border-color: #AF8F5E;
        transform: translateY(-10px);
    }
    .sharma-interior-pillar-card i {
        font-size: 38px;
        color: #AF8F5E;
        margin-bottom: 25px;
        display: block;
    }
    .sharma-interior-pillar-card h4 {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        margin-bottom: 18px;
        color: #fff;
    }
    .sharma-interior-pillar-card p {
        font-size: 14px;
        color: rgba(255,255,255,0.6);
        line-height: 1.8;
        margin: 0;
    }

    /* --- DETAILS SECTION --- */
    .sharma-interior-details-section {
        padding: 100px 0;
    }
    .sharma-interior-gold-divider {
        width: 60px;
        height: 3px;
        background: #AF8F5E;
        margin: 0 auto 35px;
    }
    .sharma-interior-udyam-badge {
        font-size: 11px;
        background: #f8f9fa;
        padding: 8px 20px;
        border: 1px solid #eee;
        border-radius: 50px;
        color: #192D46;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        margin-top: 30px;
        letter-spacing: 1px;
    }

    /* Responsive Logic */
    @media (max-width: 991px) {
        .sharma-interior-collage-box { flex-direction: column; min-height: auto; }
        .sharma-interior-img-main, .sharma-interior-img-sub { width: 100%; position: static; height: 320px; margin-bottom: 20px; }
        .sharma-interior-hero { height: 60vh; }
        .sharma-interior-pillar-section { padding: 60px 0; }
    }
</style>

<div id="sharma-interior-about-wrapper">

    <section class="sharma-interior-hero" data-aos="zoom-out">
        <div class="container">
            <span data-aos="fade-up">Established 2024</span>
            <h1 data-aos="fade-up" data-aos-delay="200">Refining <b>Spaces.</b></h1>
        </div>
    </section>

    <section class="sharma-interior-collage-container">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="sharma-interior-collage-box">
                        <div class="sharma-interior-img-main" data-aos="fade-right">
                            <img src="Assets/waldor.jpg" alt="Interior Craftsmanship">
                        </div>
                        <div class="sharma-interior-img-sub" data-aos="fade-up" data-aos-delay="400">
                            <img src="Assets/waldor2.jpg" alt="Design Details">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5 mt-5 mt-lg-0">
                    <span style="color:#AF8F5E; font-weight:700; letter-spacing:4px; text-transform:uppercase; font-size:11px;">Our Identity</span>
                    <h2 style="font-family:'Playfair Display'; font-size:42px; color:#192D46; margin: 20px 0; font-weight:900;">Sharma Interior</h2>
                    <p style="color:#666; line-height:1.9; font-size:15px; margin-bottom:25px;">
                        Operating from <b>Dhanbad, Jharkhand</b>, Sharma Interior is a Micro-enterprise led by <b>Dharmendra Sharma</b>. Since our commencement on <b>January 1, 2024</b>, we have dedicated ourselves to specialized construction activities that bring architectural visions to life.
                    </p>
                    <p style="color:#666; line-height:1.9; font-size:15px;">
                        Registered under the Ministry of MSME, we pride ourselves on being a local firm with a commitment to high-end building completion and interior finishing across the district.
                    </p>
                    <div class="sharma-interior-udyam-badge" data-aos="fade-right" data-aos-delay="600">
                        <i class="fas fa-shield-check" style="color:#AF8F5E;"></i> 
                        Udyam ID: UDYAM-JH-04-0076051
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sharma-interior-pillar-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="sharma-interior-pillar-card">
                        <i class="fas fa-compass"></i>
                        <h4>Our Mission</h4>
                        <p>To provide specialized interior completion services that integrate high-quality materials with master craftsmanship for every client in Dhanbad.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="sharma-interior-pillar-card">
                        <i class="fas fa-lightbulb"></i>
                        <h4>Our Vision</h4>
                        <p>To be the premier choice for luxury renovations, setting the standard for ceilings, wall coverings, and modern finishing in Jharkhand.</p>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="sharma-interior-pillar-card">
                        <i class="fas fa-layer-group"></i>
                        <h4>Our Scope</h4>
                        <p>Our expertise covers interior completion, including ceilings, wooden wall coverings, and professional parquet and wood floor laying.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sharma-interior-details-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto text-center">
                    <div class="sharma-interior-gold-divider"></div>
                    <h2 style="font-family:'Playfair Display'; font-size:36px; margin-bottom:40px; color:#192D46;">Specialized Interior Finishing</h2>
                    <p style="font-size:16px; color:#555; line-height:2.1; text-align:justify;" data-aos="fade-up">
                        Sharma Interior specializes in the critical finishing stages of construction (NIC Code 43302). This includes the expert installation of <b>False Ceilings (Gypsum/PVC)</b>, which add architectural depth and ambient lighting to any room. We extend our services to <b>Home and Office Renovations</b>, managing everything from movable partitions to complete decorative overhauls. Our modular solutions for <b>Kitchens and Wardrobes</b> are designed to optimize space without sacrificing style. Furthermore, our <b>Wall Panelling and Molding</b> services use premium wooden coverings and ceramic tiling to protect and beautify your walls. Whether it is laying intricate parquet flooring or installing modern furniture, we ensure every project reflects our signature blend of simplicity and elegance.
                    </p>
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
        duration: 1000,
        once: true,
        offset: 100
    });
</script>