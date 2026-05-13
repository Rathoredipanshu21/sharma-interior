<?php 
include 'config/db.php';
include 'navbar.php'; 
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="Assets/logo.png">
<style>
    #projects-wrapper { overflow-x: hidden; background: #fff; font-family: 'Montserrat', sans-serif; }
    
    /* HERO */
    .project-hero {
        height: 70vh;
        background: linear-gradient(rgba(25, 45, 70, 0.8), rgba(25, 45, 70, 0.8)), url('Assets/project-hero.jpg');
        background-size: cover;
        background-position: center;
        display: flex; align-items: center; justify-content: center; text-align: center; color: #fff;
    }

    /* GRID */
    .project-card { cursor: pointer; position: relative; margin-bottom: 30px; overflow: hidden; border: 1px solid #f2f2f2; transition: 0.4s; }
    .project-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
    .project-img { height: 300px; width: 100%; object-fit: cover; }
    .project-info { padding: 25px; }
    .project-info h4 { font-family: 'Playfair Display', serif; color: #192D46; margin-bottom: 5px; }
    .project-info span { color: #AF8F5E; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; }

    /* DETAIL MODAL */
    .project-detail-modal { display: none; position: fixed; z-index: 10001; left: 0; top: 0; width: 100%; height: 100%; background: rgba(25, 45, 70, 0.95); overflow-y: auto; padding: 50px 20px; }
    .detail-modal-content { background: #fff; max-width: 900px; margin: 0 auto; padding: 50px; position: relative; }
    .detail-close { position: absolute; top: 20px; right: 20px; font-size: 30px; cursor: pointer; color: #192D46; }
    .detail-gallery img { width: 100%; height: 400px; object-fit: cover; margin-bottom: 20px; }
</style>

<div id="projects-wrapper">
    <section class="project-hero" data-aos="zoom-out">
        <div>
            <h1 style="font-family:'Playfair Display'; font-size: clamp(40px, 8vw, 70px); font-weight: 900;">Our Portfolio</h1>
            <p style="text-transform:uppercase; letter-spacing:5px; font-size:12px; color:#AF8F5E;">Excellence in Interior Architecture</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-5">
            <div class="row g-4">
                <?php
                $res = $conn->query("SELECT * FROM projects ORDER BY id DESC");
                while($row = $res->fetch_assoc()):
                    $pid = $row['id'];
                    $thumb = $conn->query("SELECT image_path FROM project_images WHERE project_id = $pid LIMIT 1")->fetch_assoc();
                ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="project-card" onclick="openProject(<?php echo $pid; ?>)">
                        <img src="uploads/projects/<?php echo $thumb['image_path']; ?>" class="project-img">
                        <div class="project-info">
                            <span><?php echo $row['project_location']; ?></span>
                            <h4><?php echo $row['project_name']; ?></h4>
                        </div>
                    </div>

                    <div id="data-<?php echo $pid; ?>" class="d-none">
                        <h2 style="font-family:'Playfair Display'; font-size:35px;"><?php echo $row['project_name']; ?></h2>
                        <p style="color:#AF8F5E; font-weight:700; margin-bottom:20px;"><?php echo $row['project_location']; ?> | Client: <?php echo $row['client_name'] ?: 'Private'; ?></p>
                        <p style="line-height:2; color:#555;"><?php echo nl2br($row['long_desc']); ?></p>
                        <div class="row mt-4">
                            <?php 
                            $gallery = $conn->query("SELECT image_path FROM project_images WHERE project_id = $pid");
                            while($img = $gallery->fetch_assoc()):
                            ?>
                            <div class="col-12 mb-3"><img src="uploads/projects/<?php echo $img['image_path']; ?>" style="width:100%; border:1px solid #eee;"></div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <div id="globalModal" class="project-detail-modal">
        <div class="detail-modal-content">
            <span class="detail-close" onclick="document.getElementById('globalModal').style.display='none'">&times;</span>
            <div id="modal-body"></div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1200, once: true });

    function openProject(id) {
        const content = document.getElementById('data-' + id).innerHTML;
        document.getElementById('modal-body').innerHTML = content;
        document.getElementById('globalModal').style.display = 'block';
    }
</script>