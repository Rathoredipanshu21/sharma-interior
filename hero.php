<?php include 'config/db.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<style>
    #hero-main-container {
        --h-dark: #192D46; 
        --h-gold: #AF8F5E; 
        --h-white: #FFFFFF;
        --h-font-brand: 'Playfair Display', serif;
        --h-font-ui: 'Montserrat', sans-serif;
        
        background-color: var(--h-white);
        width: 100%;
        overflow-x: hidden;
        position: relative;
        font-family: var(--h-font-ui);
    }

    /* Smooth Slide Transitions */
    .swiper-slide {
        transition: opacity 0.6s ease-in-out;
    }

    #hero-main-container .hero-main-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
        padding: 60px 0;
    }

    /* TEXT CONTENT */
    #hero-main-container .hero-text-side {
        max-width: 650px;
        z-index: 10;
    }

    #hero-main-container .hero-badge {
        display: inline-block;
        color: var(--h-gold);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 4px;
        margin-bottom: 15px;
    }

    #hero-main-container .hero-main-title {
        font-family: var(--h-font-brand);
        font-size: clamp(34px, 5vw, 56px);
        font-weight: 700;
        color: var(--h-dark);
        line-height: 1.15;
        margin-bottom: 25px;
    }

    #hero-main-container .hero-main-desc {
        color: #666;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 35px;
        padding-left: 20px;
        border-left: 3px solid var(--h-gold);
    }

    /* BUTTONS */
    #hero-main-container .hero-main-btn {
        padding: 16px 45px;
        background: var(--h-dark);
        color: #fff !important;
        text-decoration: none;
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        display: inline-block;
        position: relative;
        z-index: 1;
    }

    #hero-main-container .hero-main-btn:hover {
        background: var(--h-gold);
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(25, 45, 70, 0.15);
    }

    /* IMAGE STACK */
    #hero-main-container .hero-img-side {
        position: relative;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    #hero-main-container .hero-main-img {
        width: 90%;
        height: 55vh;
        object-fit: cover;
        box-shadow: 25px 25px 0px -5px var(--h-gold);
        transition: transform 0.8s ease;
    }

    /* SWIPER ELEMENTS */
    #hero-main-container .swiper-pagination-bullet {
        background: var(--h-dark);
        opacity: 0.3;
    }
    #hero-main-container .swiper-pagination-bullet-active {
        background: var(--h-gold) !important;
        width: 35px;
        border-radius: 10px;
        opacity: 1;
    }

    /* RESPONSIVE LOGIC */
    @media (max-width: 991px) {
        #hero-main-container .hero-main-wrapper {
            min-height: auto;
            padding: 0px 20px 60px 20px; /* Added Top Padding for Navbar clearance */
            text-align: center;
            flex-direction: column;
        }
        #hero-main-container .hero-text-side {
            order: 2;
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        #hero-main-container .hero-img-side {
            order: 1;
            width: 100%;
            justify-content: center;
        }
        #hero-main-container .hero-main-img {
            width: 100%;
            height: 40vh;
            box-shadow: 15px 15px 0px var(--h-gold);
        }
        #hero-main-container .hero-main-desc {
            border-left: none;
            border-top: 3px solid var(--h-gold);
            padding: 20px 0 0 0;
            max-width: 90%;
        }
        #hero-main-container .hero-main-title {
            font-size: 32px;
            margin-bottom: 20px;
        }
    }
</style>

<section id="hero-main-container">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php
            $query = "SELECT * FROM hero_slides ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="swiper-slide">
                <div class="container hero-main-wrapper">
                    <div class="row align-items-center w-100 g-0">
                        <div class="col-lg-6">
                            <div class="hero-text-side">
                                <span class="hero-badge" data-aos="fade-down">Premium Interior Solutions</span>
                                <h1 class="hero-main-title" data-aos="fade-up" data-aos-delay="200">
                                    <?php echo $row['title']; ?>
                                </h1>
                                <p class="hero-main-desc" data-aos="fade-up" data-aos-delay="400">
                                    <?php echo $row['description']; ?>
                                </p>
                                <div class="hero-btn-group" data-aos="fade-up" data-aos-delay="600">
                                    <a href="<?php echo $row['btn_link']; ?>" class="hero-main-btn">Explore Projects</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-5 mt-lg-0">
                            <div class="hero-img-side" data-aos="fade-left" data-aos-delay="300">
                                <img src="uploads/hero-banner/<?php echo $row['image_path']; ?>" alt="Sharma Interior Design" class="hero-main-img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                }
            }
            ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS with a smoother ease
    AOS.init({ 
        duration: 1200, 
        once: true,
        easing: 'ease-in-out-cubic'
    });

    var heroMainSwiper = new Swiper(".heroSwiper", {
        loop: true,
        effect: "fade", // Smoother transition effect
        fadeEffect: { crossFade: true },
        speed: 1500,
        autoplay: { 
            delay: 5000, 
            disableOnInteraction: false 
        },
        pagination: { 
            el: ".swiper-pagination", 
            clickable: true 
        },
        on: {
            slideChangeTransitionStart: function () {
                // Refresh AOS animations on slide change
                const activeSlide = this.slides[this.activeIndex];
                const aosElements = activeSlide.querySelectorAll('[data-aos]');
                aosElements.forEach(el => {
                    el.classList.remove('aos-animate');
                    setTimeout(() => el.classList.add('aos-animate'), 50);
                });
            }
        }
    });
</script>