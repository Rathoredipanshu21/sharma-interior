<?php 
// Added output buffering to prevent header issues with includes
ob_start(); 
include 'config/db.php'; 

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Fetch Service Data
$service_query = $conn->query("SELECT * FROM services WHERE id = $id");
if($service_query->num_rows == 0) { 
    header("Location: index.php"); 
    exit(); 
}
$s = $service_query->fetch_assoc();

// Fetch Images for Gallery and Hero
$img_query = $conn->query("SELECT image_path FROM service_images WHERE service_id = $id");
$images = [];
while($row = $img_query->fetch_assoc()) { 
    $images[] = $row['image_path']; 
}
$hero_bg = !empty($images) ? 'uploads/service/'.$images[0] : 'assets/img/default-hero.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $s['service_name']; ?> | Bespoke Interior Excellence</title>
    
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="icon" type="image/png" href="Assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #AF8F5E;
            --dark: #192D46;
            --light-bg: #fdfcf9;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--light-bg);
            overflow-x: hidden;
            color: #444;
            margin: 0;
            padding: 0;
        }

        /* --- HERO SECTION --- */
        .sd-hero {
            position: relative;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            overflow: hidden;
            background: var(--dark);
        }

        .sd-hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('<?php echo $hero_bg; ?>') center/cover no-repeat;
            filter: brightness(0.4) contrast(1.1);
            animation: heroZoom 15s infinite alternate;
        }

        @keyframes heroZoom {
            from { transform: scale(1); }
            to { transform: scale(1.1); }
        }

        .sd-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .sd-hero-tag {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 8px;
            font-weight: 700;
            font-size: 13px;
            display: block;
            margin-bottom: 20px;
        }

        .sd-hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(35px, 7vw, 75px);
            font-weight: 900;
            line-height: 1.1;
        }

        /* --- CONTENT DESIGN --- */
        .sd-main-section { padding: 80px 0; }

        .sd-card-glass {
            background: #fff;
            padding: 40px;
            border-left: 5px solid var(--gold);
            box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        }

        .sd-section-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark);
            font-size: 30px;
            margin-bottom: 20px;
        }

        .sd-long-desc {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
        }

        /* --- SIDEBAR ELEMENTS --- */
        .sd-feature-box {
            background: var(--dark);
            padding: 40px;
            color: #fff;
        }

        .sd-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: 0.3s;
        }

        .sd-feature-item:hover {
            border-color: var(--gold);
            background: rgba(175, 143, 94, 0.1);
        }

        .sd-feature-item i { color: var(--gold); font-size: 14px; }

        /* --- GALLERY --- */
        .sd-gallery-item {
            height: 300px;
            overflow: hidden;
            margin-bottom: 24px;
            position: relative;
        }

        .sd-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s ease;
        }

        .sd-gallery-item:hover img { transform: scale(1.1); }

        @media (max-width: 768px) {
            .sd-hero { height: 50vh; }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="sd-hero">
    <div class="sd-hero-bg"></div>
    <div class="container sd-hero-content">
        <span class="sd-hero-tag" data-aos="fade-down">Interior Masterpiece</span>
        <h1 class="sd-hero-title" data-aos="zoom-in"><?php echo $s['service_name']; ?></h1>
    </div>
</section>

<section class="sd-main-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="sd-card-glass">
                    <h2 class="sd-section-title">Overview</h2>
                    <div class="sd-long-desc">
                        <?php echo nl2br($s['long_desc']); ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-left">
                <div class="sd-feature-box">
                    <h4 style="font-family:'Playfair Display';" class="mb-4">Key Features</h4>
                    <?php 
                    $feats = explode(',', $s['key_features']);
                    foreach($feats as $f): if(trim($f) != ""):
                    ?>
                        <div class="sd-feature-item">
                            <i class="fas fa-check"></i>
                            <span class="small fw-semibold"><?php echo trim($f); ?></span>
                        </div>
                    <?php endif; endforeach; ?>
                    
                    <div class="mt-4 pt-3 border-top border-secondary">
                        <p class="small text-uppercase text-muted mb-1">Speciality</p>
                        <p class="fw-bold" style="color:var(--gold)"><?php echo $s['speciality']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <h3 class="sd-section-title text-center mb-5" data-aos="fade-up">Gallery Showcase</h3>
    <div class="row">
        <?php foreach($images as $img): ?>
        <div class="col-md-4" data-aos="fade-up">
            <div class="sd-gallery-item">
                <img src="uploads/service/<?php echo $img; ?>" alt="Gallery">
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>
</body>
</html>
<?php ob_end_flush(); ?>