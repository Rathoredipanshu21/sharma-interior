<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    /* CRITICAL: KILL ALL HORIZONTAL SCROLL */
    .clients-section { 
        padding: 80px 0; 
        background: #ffffff; 
        overflow-x: hidden !important; 
    }

    .client-slider-container { 
        padding: 50px 0; 
    }

    /* REMOVED GRAYSCALE: DIRECT FULL COLOR DISPLAY */
    .client-logo-item { 
        height: 120px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        cursor: pointer; 
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        padding: 15px;
    }

    /* Subtle hover lift instead of color change */
    .client-logo-item:hover { 
        transform: translateY(-10px) scale(1.05); 
    }

    .client-logo-item img { 
        max-width: 100%; 
        max-height: 90px; 
        object-fit: contain; 
        /* Clean shadow for a premium floating feel */
        filter: drop-shadow(0 5px 15px rgba(0,0,0,0.05));
    }

    /* CENTERED CLIENT MODAL */
    .client-modal { 
        display: none; 
        position: fixed; 
        z-index: 10001; 
        left: 0; 
        top: 0; 
        width: 100%; 
        height: 100%; 
        background: rgba(25, 45, 70, 0.92); 
        backdrop-filter: blur(10px);
    }

    .client-modal-content { 
        background: #fff; 
        position: absolute; 
        top: 50%; 
        left: 50%; 
        transform: translate(-50%, -50%); 
        width: 90%; 
        max-width: 550px; 
        padding: 60px 40px; 
        border-radius: 0px; /* Sharp edges for luxury look */
        text-align: center;
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
        border-top: 5px solid #AF8F5E;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .clients-section { padding: 50px 0; }
        .client-logo-item { height: 100px; }
    }
</style>

<section class="clients-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-down">
            <span style="color:#AF8F5E; letter-spacing:5px; font-weight:700; font-size:11px; text-transform:uppercase; display:block; margin-bottom:15px;">Partners in Excellence</span>
            <h2 style="font-family:'Playfair Display', serif; font-size:clamp(30px, 5vw, 45px); color:#192D46; font-weight:700; position:relative; display:inline-block; padding-bottom:15px;">
                Our Respected Clients
            </h2>
        </div>

        <div class="swiper clientSwiper client-slider-container">
            <div class="swiper-wrapper">
                <?php
                // Fetching from your 'clients' table
                $res = $conn->query("SELECT * FROM clients ORDER BY id DESC");
                if($res->num_rows > 0):
                    while($row = $res->fetch_assoc()):
                ?>
                <div class="swiper-slide">
                    <div class="client-logo-item" onclick="openClient(<?= $row['id'] ?>)" data-aos="zoom-in">
                        <img src="uploads/clients/<?= $row['client_logo'] ?>" alt="<?= htmlspecialchars($row['client_name']) ?>">
                    </div>
                    
                    <div id="client-data-<?= $row['id'] ?>" style="display:none;">
                        <img src="uploads/clients/<?= $row['client_logo'] ?>" style="max-height:80px; margin-bottom:30px; object-fit:contain;">
                        <h3 style="font-family:'Playfair Display', serif; color:#192D46; font-size:28px; font-weight:700;"><?= htmlspecialchars($row['client_name']) ?></h3>
                        <div style="width:50px; height:2px; background:#AF8F5E; margin:25px auto;"></div>
                        <p style="color:#666; line-height:1.9; font-size:15px; text-align:justify;">
                            <?= nl2br(htmlspecialchars($row['client_details'])) ?>
                        </p>
                    </div>
                </div>
                <?php 
                    endwhile; 
                endif; 
                ?>
            </div>
        </div>
    </div>
</section>

<div id="clientModal" class="client-modal" onclick="closeClient()">
    <div class="client-modal-content" onclick="event.stopPropagation()">
        <span style="position:absolute; top:20px; right:25px; cursor:pointer; font-size:28px; color:#192D46;" onclick="closeClient()">&times;</span>
        <div id="modal-target"></div>
        <div style="margin-top:30px;">
            <button onclick="closeClient()" style="background:#192D46; color:#fff; border:none; padding:12px 30px; font-size:11px; font-weight:700; letter-spacing:2px; text-transform:uppercase; cursor:pointer;">Close Detail</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true
    });

    // High-End Infinite Slider Configuration
    var swiper = new Swiper(".clientSwiper", {
        slidesPerView: 2,
        spaceBetween: 40,
        loop: true,
        speed: 1000,
        autoplay: { 
            delay: 3000, 
            disableOnInteraction: false,
            pauseOnMouseEnter: true 
        },
        breakpoints: {
            640: { slidesPerView: 3 },
            1024: { slidesPerView: 5 }
        }
    });

    // Modal Control Functions
    function openClient(id) {
        const modal = document.getElementById('clientModal');
        const target = document.getElementById('modal-target');
        const sourceData = document.getElementById('client-data-' + id);
        
        target.innerHTML = sourceData.innerHTML;
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevent scroll when open
    }

    function closeClient() {
        document.getElementById('clientModal').style.display = 'none';
        document.body.style.overflow = 'auto'; // Re-enable scroll
    }

    // Close on Escape Key
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") closeClient();
    });
</script>