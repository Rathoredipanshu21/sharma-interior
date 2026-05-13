<?php 
include 'navbar.php'; 
include 'config/db.php'; 
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="Assets/logo.png">

<style>
    #gallery-interior-main-wrapper {
        max-width: 100%;
        overflow-x: hidden;
        background: #ffffff;
        font-family: 'Montserrat', sans-serif;
    }

    /* --- HERO --- */
    .gallery-interior-hero {
        height: 50vh;
        background: linear-gradient(rgba(25, 45, 70, 0.8), rgba(25, 45, 70, 0.8)), url('Assets/gallery-hero.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
    }
    .gallery-interior-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(34px, 7vw, 60px);
        font-weight: 900;
    }
    .gallery-interior-hero span {
        color: #AF8F5E;
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 6px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    /* --- GALLERY GRID --- */
    .gallery-interior-section {
        padding: 80px 0;
    }
    .gallery-item-sharma {
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
        border-radius: 4px;
        cursor: pointer;
    }
    .gallery-item-sharma img {
        width: 100%;
        height: 350px;
        object-fit: cover;
        transition: transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .gallery-overlay-sharma {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(25, 45, 70, 0.8);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.5s ease;
        padding: 20px;
        text-align: center;
    }
    .gallery-item-sharma:hover img { transform: scale(1.1); }
    .gallery-item-sharma:hover .gallery-overlay-sharma { opacity: 1; }

    .gallery-overlay-sharma h4 {
        color: #AF8F5E;
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        margin-bottom: 10px;
        transform: translateY(20px);
        transition: 0.5s;
    }
    .gallery-item-sharma:hover h4 { transform: translateY(0); }
    
    .gallery-zoom-icon {
        width: 50px;
        height: 50px;
        border: 1px solid #AF8F5E;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin-top: 15px;
    }

    @media (max-width: 768px) {
        .gallery-item-sharma img { height: 280px; }
    }
</style>

<div id="gallery-interior-main-wrapper">

    <section class="gallery-interior-hero" data-aos="fade-in">
        <div class="container">
            <span data-aos="fade-up">Portfolio</span>
            <h1 data-aos="fade-up" data-aos-delay="200">Our <b>Gallery.</b></h1>
        </div>
    </section>

    <section class="gallery-interior-section">
        <div class="container">
            <div class="row">
                <?php
                $result = mysqli_query($conn, "SELECT * FROM gallery_images ORDER BY id DESC");
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="col-lg-4 col-md-6" data-aos="fade-up">
                            <div class="gallery-item-sharma">
                                <img src="<?php echo $row['image_path']; ?>" alt="Sharma Interior Project">
                                <div class="gallery-overlay-sharma">
                                    <h4><?php echo $row['caption']; ?></h4>
                                    <div class="gallery-zoom-icon">
                                        <i class="fas fa-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5'>
                            <p class='text-muted'>No projects showcased yet. Check back soon!</p>
                          </div>";
                }
                ?>
            </div>
        </div>
    </section>

</div>

<?php include 'footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>