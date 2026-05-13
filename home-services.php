<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* SCOPED CONTAINER TO PREVENT GLOBAL OVERFLOW ISSUES */
    .hsi-wrapper {
        width: 100%;
        overflow-x: hidden;
        background: #ffffff;
        font-family: 'Montserrat', sans-serif;
        padding: 80px 0;
    }

    .hsi-header {
        text-align: center;
        margin-bottom: 60px;
    }
    .hsi-subtitle {
        color: #AF8F5E;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 5px;
        font-weight: 700;
        display: block;
        margin-bottom: 12px;
    }
    .hsi-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 5vw, 48px);
        color: #192D46;
        font-weight: 700;
        position: relative;
        display: inline-block;
        padding-bottom: 20px;
    }
    .hsi-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 2px;
        background: #AF8F5E;
    }

    /* CARD ARCHITECTURE */
    .hsi-card {
        background: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.4s ease;
        border: 1px solid #f0f0f0;
        cursor: pointer;
        position: relative;
    }

    /* BOUNCY IMAGE ANIMATION */
    .hsi-img-container {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: #192D46;
    }
    .hsi-img-main, .hsi-img-hover {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        transition: transform 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55), opacity 0.5s ease;
    }
    .hsi-img-hover {
        opacity: 0;
        transform: scale(1.2) translateY(20px); /* Start slightly larger and lower */
    }
    
    .hsi-card:hover .hsi-img-main {
        opacity: 0;
        transform: scale(0.8) rotate(-2deg);
    }
    .hsi-card:hover .hsi-img-hover {
        opacity: 1;
        transform: scale(1.05) translateY(0); /* Bouncy pop-in */
    }

    /* INFO SECTION */
    .hsi-content {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: #fff;
    }
    .hsi-content h3 {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        color: #192D46;
        margin-bottom: 12px;
        font-weight: 700;
    }
    .hsi-description {
        font-size: 14px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    /* MODERN ARROW DESIGN */
    .hsi-footer {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 15px;
        border-top: 1px solid #f9f9f9;
    }
    .hsi-link-text {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #AF8F5E;
    }
    .hsi-arrow-box {
        width: 40px;
        height: 40px;
        background: #f8f8f8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .hsi-arrow-box i {
        font-size: 14px;
        color: #192D46;
        transition: transform 0.3s ease;
    }

    /* HOVER STATES */
    .hsi-card:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        border-color: #AF8F5E;
        transform: translateY(-5px);
    }
    .hsi-card:hover .hsi-arrow-box {
        background: #AF8F5E;
    }
    .hsi-card:hover .hsi-arrow-box i {
        color: #fff;
        transform: translateX(3px);
    }

    /* MOBILE RESPONSIVENESS */
    @media (max-width: 768px) {
        .hsi-wrapper { padding: 50px 0; }
        .hsi-img-container { height: 240px; }
    }
</style>

<section class="hsi-wrapper">
    <div class="container">
        <div class="hsi-header" data-aos="fade-down">
            <span class="hsi-subtitle">What We Do</span>
            <h2 class="hsi-title">Bespoke Services</h2>
        </div>

        <div class="row g-4 d-flex align-items-stretch">
            <?php
            // Updated query to include short_desc
            $query = "SELECT s.id, s.service_name, s.short_desc, 
                      (SELECT image_path FROM service_images WHERE service_id = s.id LIMIT 1) as img1, 
                      (SELECT image_path FROM service_images WHERE service_id = s.id LIMIT 1 OFFSET 1) as img2 
                      FROM services s ORDER BY id DESC";
            
            $res = mysqli_query($conn, $query);

            if (mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)):
                    // 10 Word Limit Logic
                    $words = explode(' ', $row['short_desc']);
                    $shortened = count($words) > 10 ? implode(' ', array_slice($words, 0, 10)) . '...' : $row['short_desc'];
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="hsi-card" onclick="window.location='service_details.php?id=<?php echo $row['id']; ?>'">
                    <div class="hsi-img-container">
                        <img src="uploads/service/<?php echo $row['img1']; ?>" 
                             alt="<?php echo htmlspecialchars($row['service_name']); ?>" class="hsi-img-main">
                        
                        <?php if(!empty($row['img2'])): ?>
                            <img src="uploads/service/<?php echo $row['img2']; ?>" class="hsi-img-hover">
                        <?php else: ?>
                            <img src="uploads/service/<?php echo $row['img1']; ?>" class="hsi-img-hover" style="filter: grayscale(1) brightness(0.7);">
                        <?php endif; ?>
                    </div>
                    
                    <div class="hsi-content">
                        <h3><?php echo htmlspecialchars($row['service_name']); ?></h3>
                        <p class="hsi-description"><?php echo htmlspecialchars($shortened); ?></p>
                        
                        <div class="hsi-footer">
                            <span class="hsi-link-text">Explore Service</span>
                            <div class="hsi-arrow-box">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            }
            ?>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS with a slight delay to ensure smooth rendering
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 50,
            disable: 'mobile' // Optional: disables animations on mobile for better performance
        });
    });
</script>