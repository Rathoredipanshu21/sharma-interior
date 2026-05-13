<style>
    /* --- TESTIMONIAL SCOPE --- */
    #hsi-testimonials {
        background: #0f1a2a; /* Matching your luxury dark theme */
        padding: 100px 0;
        font-family: 'Montserrat', sans-serif;
        color: #ffffff;
        overflow: hidden;
        position: relative;
    }

    .hsi-gold { color: #AF8F5E; }
    
    .hsi-testi-header {
        text-align: center;
        margin-bottom: 70px;
    }
    
    .hsi-testi-subtitle {
        text-transform: uppercase;
        letter-spacing: 5px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 15px;
        display: block;
    }

    .hsi-testi-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(30px, 5vw, 45px);
        font-weight: 900;
    }

    /* --- TESTIMONIAL CARDS --- */
    .hsi-testi-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(175, 143, 94, 0.2);
        padding: 40px;
        height: 100%;
        position: relative;
        transition: all 0.5s ease;
        backdrop-filter: blur(5px);
    }

    .hsi-testi-card:hover {
        background: rgba(255, 255, 255, 0.07);
        border-color: #AF8F5E;
        transform: translateY(-10px);
    }

    /* QUOTE ICON */
    .hsi-quote-icon {
        position: absolute;
        top: 30px;
        right: 30px;
        font-size: 40px;
        opacity: 0.1;
        color: #AF8F5E;
    }

    .hsi-stars {
        margin-bottom: 20px;
        font-size: 13px;
        color: #AF8F5E;
    }

    .hsi-review-text {
        font-size: 15px;
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.8);
        font-style: italic;
        margin-bottom: 30px;
    }

    /* CLIENT INFO */
    .hsi-client-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 25px;
    }

    .hsi-client-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #AF8F5E;
    }

    .hsi-client-name {
        font-weight: 700;
        font-size: 14px;
        margin: 0;
        color: #fff;
    }

    .hsi-client-role {
        font-size: 11px;
        color: #AF8F5E;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* BACKGROUND DECOR */
    .hsi-bg-text {
        position: absolute;
        font-family: 'Playfair Display', serif;
        font-size: 200px;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.02);
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 0;
        pointer-events: none;
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        #hsi-testimonials { padding: 60px 0; }
        .hsi-testi-card { padding: 30px; }
    }
</style>

<section id="hsi-testimonials">
    <div class="hsi-bg-text">REVIEWS</div>
    
    <div class="container position-relative" style="z-index: 1;">
        <div class="hsi-testi-header" data-aos="fade-up">
            <span class="hsi-testi-subtitle hsi-gold">Client Perspectives</span>
            <h2 class="hsi-testi-title">Voice of Excellence</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="hsi-testi-card">
                    <i class="fas fa-quote-right hsi-quote-icon"></i>
                    <div class="hsi-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="hsi-review-text">"The transformation of our home's false ceiling and modular kitchen exceeded all expectations. The precision in the Gypsum work is truly world-class."</p>
                    <div class="hsi-client-meta">
                        <img src="Assets/1.jpg" class="hsi-client-img" alt="Client">
                        <div>
                            <h5 class="hsi-client-name">Rajesh Kumar</h5>
                            <span class="hsi-client-role">Home Owner</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="hsi-testi-card">
                    <i class="fas fa-quote-right hsi-quote-icon"></i>
                    <div class="hsi-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="hsi-review-text">"Our office renovation was handled with surgical efficiency. The modern furniture designs and wall panelling have completely changed the workspace vibe."</p>
                    <div class="hsi-client-meta">
                        <img src="Assets/2.jpg" class="hsi-client-img" alt="Client">
                        <div>
                            <h5 class="hsi-client-name">Anjali Singh</h5>
                            <span class="hsi-client-role">Project Manager</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="hsi-testi-card">
                    <i class="fas fa-quote-right hsi-quote-icon"></i>
                    <div class="hsi-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="hsi-review-text">"From the initial concept to the final handover, the professionalism was outstanding. The modular wardrobe and bed designs are both functional and artistic."</p>
                    <div class="hsi-client-meta">
                        <img src="Assets/3.jpg" class="hsi-client-img" alt="Client">
                        <div>
                            <h5 class="hsi-client-name">Vikram Rathore</h5>
                            <span class="hsi-client-role">Villa Owner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 pt-5 text-center opacity-50" data-aos="fade-up">
            <div class="col-4 col-md-2 offset-md-3">
                <i class="fas fa-shield-alt fa-2x mb-2"></i>
                <p class="small fw-bold">Verified Review</p>
            </div>
            <div class="col-4 col-md-2">
                <i class="fas fa-award fa-2x mb-2"></i>
                <p class="small fw-bold">Award Winning</p>
            </div>
            <div class="col-4 col-md-2">
                <i class="fas fa-handshake fa-2x mb-2"></i>
                <p class="small fw-bold">Trusted Partner</p>
            </div>
        </div>
    </div>
</section>