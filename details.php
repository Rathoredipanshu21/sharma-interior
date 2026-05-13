<style>
    /* --- SIGNATURE SHOWCASE SCOPE --- */
    #hsi-signature-showcase {
        background: #0f1a2a; /* Deep luxury dark background */
        color: #ffffff;
        padding: 120px 0;
        font-family: 'Montserrat', sans-serif;
        overflow: hidden;
    }

    .hsi-accent { color: #AF8F5E; font-weight: 700; text-transform: uppercase; letter-spacing: 4px; font-size: 11px; }
    
    .hsi-main-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(35px, 6vw, 55px);
        margin: 20px 0 60px;
        line-height: 1.2;
    }

    /* --- THE UNIQUE COLLAGE ALBUM --- */
    .hsi-album-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        grid-auto-rows: 150px;
        gap: 15px;
    }

    .hsi-album-card {
        position: relative;
        overflow: hidden;
        border-radius: 2px;
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .hsi-album-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: grayscale(30%) brightness(0.8);
        transition: 0.8s ease;
    }

    .hsi-album-card:hover img {
        filter: grayscale(0%) brightness(1);
        transform: scale(1.08);
    }

    .hsi-overlay {
        position: absolute;
        bottom: -100%;
        left: 0;
        width: 100%;
        padding: 30px;
        background: linear-gradient(to top, rgba(15, 26, 42, 0.95), transparent);
        transition: 0.5s ease;
    }

    .hsi-album-card:hover .hsi-overlay { bottom: 0; }

    /* --- MASONRY SIZING --- */
    .hsi-w-6 { grid-column: span 6; grid-row: span 3; }
    .hsi-w-3 { grid-column: span 3; grid-row: span 3; }
    .hsi-w-4 { grid-column: span 4; grid-row: span 4; }
    .hsi-w-8 { grid-column: span 8; grid-row: span 4; }
    .hsi-w-5 { grid-column: span 5; grid-row: span 3; }
    .hsi-w-7 { grid-column: span 7; grid-row: span 3; }

    /* --- CONTENT BLOCKS --- */
    .hsi-concept-block {
        margin-top: 100px;
        border-left: 1px solid rgba(175, 143, 94, 0.3);
        padding-left: 40px;
    }

    .hsi-number {
        font-family: 'Playfair Display', serif;
        font-size: 80px;
        color: rgba(175, 143, 94, 0.15);
        position: absolute;
        top: -40px;
        left: -10px;
        z-index: -1;
    }

    @media (max-width: 991px) {
        .hsi-album-grid { grid-template-columns: repeat(6, 1fr); }
        .hsi-w-3, .hsi-w-4, .hsi-w-5, .hsi-w-6, .hsi-w-7, .hsi-w-8 { grid-column: span 6; grid-row: span 2; }
    }
</style>

<section id="hsi-signature-showcase">
    <div class="container">
        <div class="row align-items-end" data-aos="fade-up">
            <div class="col-lg-7">
                <span class="hsi-accent">Curation No. 01</span>
                <h2 class="hsi-main-title">The Masterpiece <br> Collection</h2>
            </div>
            <div class="col-lg-5 text-lg-end pb-5">
                <p class="opacity-50 small">A conceptual deep-dive into luxury living, focusing on architectural symmetry and bespoke materiality.</p>
            </div>
        </div>

        <div class="hsi-album-grid">
            <div class="hsi-album-card hsi-w-6" data-aos="zoom-in">
                <img src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=1000" alt="Ceiling">
                <div class="hsi-overlay">
                    <span class="hsi-accent">Aura & Light</span>
                    <h4 class="mt-2">Architectural Ceilings</h4>
                    <p class="small opacity-70">Layered Gypsum designs with integrated ambient lighting arrays.</p>
                </div>
            </div>

            <div class="hsi-album-card hsi-w-3" data-aos="zoom-in" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800" alt="Furniture">
                <div class="hsi-overlay">
                    <span class="hsi-accent">Form</span>
                    <h4 class="mt-2">Bespoke Furniture</h4>
                </div>
            </div>

            <div class="hsi-album-card hsi-w-3" data-aos="zoom-in" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1616046229478-9901c5536a45?auto=format&fit=crop&w=800" alt="Wall">
                <div class="hsi-overlay">
                    <span class="hsi-accent">Texture</span>
                    <h4 class="mt-2">Wall Panelling</h4>
                </div>
            </div>

            <div class="hsi-album-card hsi-w-8" data-aos="zoom-in" data-aos-delay="300">
                <img src="Assets/kitchen.jpg" alt="Kitchen">
                <div class="hsi-overlay">
                    <span class="hsi-accent">Utility & Grace</span>
                    <h4 class="mt-2">Modular Culinary Systems</h4>
                    <p class="small opacity-70">High-gloss finishes meeting ergonomic wardrobe and kitchen layouts.</p>
                </div>
            </div>

            <div class="hsi-album-card hsi-w-4" data-aos="zoom-in" data-aos-delay="400">
                <img src="Assets/bedroom.jpg" alt="Bedroom">
                <div class="hsi-overlay">
                    <span class="hsi-accent">Sanctuary</span>
                    <h4 class="mt-2">Premium Bedding</h4>
                </div>
            </div>
        </div>

        <div class="row mt-5 pt-5 g-5">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="hsi-concept-block position-relative">
                    <span class="hsi-number">01</span>
                    <h5 class="fw-bold mb-3">Modern Sculpting</h5>
                    <p class="small opacity-50">Our renovations focus on structural aesthetics, using molding and panelling to redefine existing boundaries.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="hsi-concept-block position-relative">
                    <span class="hsi-number">02</span>
                    <h5 class="fw-bold mb-3">Material Integrity</h5>
                    <p class="small opacity-50">From premium Gypsum to anti-rust hardware in our modular kitchens, we select materials that age gracefully.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="hsi-concept-block position-relative" style="border:none">
                    <span class="hsi-number">03</span>
                    <h5 class="fw-bold mb-3">Lighting Harmony</h5>
                    <p class="small opacity-50">Every false ceiling we install is a light-study, designed to balance natural shadows with artificial brilliance.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 pt-5" data-aos="fade-up">
            <a href="gallery.php" class="btn px-5 py-3 rounded-0 fw-bold" style="background: #AF8F5E; color:#fff; letter-spacing:3px; font-size:12px;">VIEW FULL ALBUM</a>
        </div>
    </div>
</section>