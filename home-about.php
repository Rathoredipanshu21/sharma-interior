<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    #about-collage-section {
        --about-dark: #192D46; /* Matching Navy */
        --about-gold: #AF8F5E; /* Matching Gold */
        --about-bg: #FFFFFF;
        
        background-color: var(--about-bg);
        width: 100%;
        /* Fix: Use overflow: clip or visible for Y-axis to prevent scroll-stuck issues */
        overflow: hidden; 
        position: relative;
        font-family: 'Montserrat', sans-serif;
        display: flex;
        align-items: center;
        /* Fix: Use min-height so content never gets cut off or creates gaps */
        min-height: 80vh; 
        padding: 80px 0;
        border-bottom: 1px solid #f0f0f0;
        /* Ensures smooth rendering during scroll */
        backface-visibility: hidden;
    }

    /* Collage Album Design */
    .collage-wrapper {
        position: relative;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        /* Fix: Ensure container height doesn't collapse */
        min-height: 50vh;
    }

    .img-main {
        width: 75%;
        height: 45vh;
        object-fit: cover;
        z-index: 2;
        border: 8px solid #fff;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        position: relative;
        will-change: transform;
    }

    .img-secondary {
        width: 55%;
        height: 35vh;
        object-fit: cover;
        position: absolute;
        top: 15%;
        left: -5%;
        z-index: 1;
        border: 8px solid #fff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        filter: brightness(0.8);
        will-change: transform;
    }

    /* Decorative Gold Border Frame */
    .collage-frame {
        position: absolute;
        width: 60%;
        height: 50vh;
        border: 2px solid var(--about-gold);
        top: 10%;
        right: 10%;
        z-index: 0;
        pointer-events: none;
    }

    /* Text Styling */
    .about-content {
        padding-left: 50px;
    }

    .section-tag {
        color: var(--about-gold);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 4px;
        display: block;
        margin-bottom: 15px;
    }

    .about-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(28px, 4vw, 42px);
        color: var(--about-dark);
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .about-title span { color: var(--about-gold); }

    .about-text {
        font-size: 14px;
        color: #666;
        line-height: 1.8;
        margin-bottom: 30px;
        max-width: 500px;
    }

    /* Feature Icons */
    .about-features {
        display: flex;
        gap: 30px;
        margin-bottom: 35px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .feature-item i {
        color: var(--about-gold);
        font-size: 20px;
    }

    .feature-item span {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--about-dark);
        letter-spacing: 1px;
    }

    .btn-about-more {
        display: inline-block;
        padding: 14px 35px;
        border: 1.5px solid var(--about-dark);
        color: var(--about-dark);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: all 0.4s;
    }

    .btn-about-more:hover {
        background: var(--about-dark);
        color: #fff;
    }

    /* Responsive Logic */
    @media (max-width: 991px) {
        #about-collage-section {
            height: auto; 
            min-height: auto; 
            padding: 80px 0;
        }
        .about-content {
            padding-left: 15px;
            text-align: center;
            margin-top: 60px;
        }
        .collage-wrapper { 
            margin-bottom: 40px; 
            min-height: 400px;
        }
        .img-main { height: 350px; }
        .img-secondary { height: 250px; left: 0; }
        .collage-frame { height: 400px; width: 80%; }
        .about-features { justify-content: center; flex-wrap: wrap; }
        .about-text { margin-left: auto; margin-right: auto; }
    }
</style>

<section id="about-collage-section">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-lg-6">
                <div class="collage-wrapper">
                    <div class="collage-frame" data-aos="fade-in"></div>
                    <img src="Assets/3.jpg" class="img-secondary" alt="Interior Detail" data-aos="fade-right">
                    <img src="Assets/5.jpg" class="img-main" alt="Sharma Interior Living" data-aos="fade-up">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content">
                    <span class="section-tag" data-aos="fade-up">Est. 2000</span>
                    <h2 class="about-title" data-aos="fade-up">
                        Crafting <span>Simple, Elegant</span> & Timeless Spaces
                    </h2>
                    <p class="about-text" data-aos="fade-up">
                        At Sharma Interior, we believe every home has a story to tell. With over two decades of excellence in Dhanbad, we specialize in high-end false ceilings, modular kitchens, and bespoke modern furniture. Our mission is to blend luxury with functionality, creating spaces that are as comfortable as they are beautiful.
                    </p>
                    
                    <div class="about-features">
                        <div class="feature-item" data-aos="zoom-in">
                            <i class="fas fa-gem"></i>
                            <span>Premium Quality</span>
                        </div>
                        <div class="feature-item" data-aos="zoom-in">
                            <i class="fas fa-pencil-ruler"></i>
                            <span>Expert Design</span>
                        </div>
                    </div>

                    <a href="about.php" class="btn-about-more" data-aos="fade-up">Discover Our Story</a>
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Optimized AOS init to prevent scroll "stickiness"
    AOS.init({
        duration: 800, // Reduced duration for snapier, smoother feel
        once: true,
        disable: 'mobile', // Optional: disable on mobile if it still feels jumpy
        offset: 100 // Trigger earlier to prevent gaps
    });
</script>