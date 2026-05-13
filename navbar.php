<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$current_page = basename($_SERVER['PHP_SELF'], ".php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nav-dark: #192D46; 
            --nav-gold: #AF8F5E; 
            --nav-gold-light: #D7BD7C; 
            --nav-white: #FFFFFF;
            --nav-bg-glass: rgba(255, 255, 255, 0.95);
            --brand-font: 'Playfair Display', serif;
            --ui-font: 'Montserrat', sans-serif;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Prevent X-axis overflow and ensure content doesn't hide under fixed nav */
        html, body {
            overflow-x: hidden !important;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        /* This ensures your page content starts after the navbar */
        body {
            padding-top: 120px; /* Adjust this value if your header height changes */
        }

        /* FORCE FIXED POSITION: This will never move, even if parent tags have overflow:hidden */
        #sharma-nav-wrapper {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            z-index: 999999 !important; 
            font-family: var(--ui-font);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            background: var(--nav-white);
        }

        /* --- Elegant Top Bar --- */
        .top-bar-sharma {
            background-color: var(--nav-dark);
            color: var(--nav-white);
            padding: 10px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 0.5px;
        }
        .top-bar-sharma a { color: var(--nav-white); text-decoration: none; margin-left: 15px; transition: var(--transition); }
        .top-bar-sharma a:hover { color: var(--nav-gold-light); }
        .top-bar-sharma i { color: var(--nav-gold-light); margin-right: 6px; }

        /* --- Main Navbar --- */
        .sharma-nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 8%;
            background: var(--nav-bg-glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        /* Branding */
        .nav-brand-box {
            display: flex;
            align-items: center;
            text-decoration: none;
            flex-shrink: 0;
        }
        .nav-brand-box img { height: 50px; margin-right: 15px; transition: var(--transition); }
        
        .brand-text-stack { display: flex; flex-direction: column; }
        .nav-brand-name { 
            color: var(--nav-dark);
            font-family: var(--brand-font);
            font-size: clamp(20px, 4vw, 26px); 
            font-weight: 700; 
            line-height: 1;
        }
        .nav-brand-slogan { 
            color: var(--nav-gold); 
            font-size: 10px; 
            text-transform: uppercase; 
            letter-spacing: 2.5px; 
            font-weight: 600;
            margin-top: 4px;
        }

        /* Desktop Menu */
        .desktop-menu-list { display: flex; list-style: none; margin: 0; padding: 0; }
        .desktop-menu-list li { margin: 0 18px; position: relative; }
        .desktop-menu-list a { 
            text-decoration: none; 
            color: var(--nav-dark); 
            font-size: 13px; 
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 5px 0;
            transition: var(--transition);
        }
        .desktop-menu-list a::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 2px;
            background: var(--nav-gold);
            transition: var(--transition);
        }
        .desktop-menu-list a:hover::after, 
        .desktop-menu-list a.active::after { width: 100%; }
        .desktop-menu-list a.active { color: var(--nav-gold); }

        /* Action Buttons */
        .nav-right-actions { display: flex; align-items: center; gap: 20px; }
        .btn-enquiry {
            background: var(--nav-gold);
            color: #fff !important;
            padding: 12px 24px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 2px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(175, 143, 94, 0.3);
        }
        .btn-enquiry:hover { background: var(--nav-dark); transform: translateY(-2px); }

        /* Mobile Controls */
        #v-menu-toggle { display: none; }
        .v-menu-btn { font-size: 24px; cursor: pointer; color: var(--nav-dark); display: none; }

        /* Modern Drawer */
        .v-drawer {
            position: fixed;
            top: 0; right: -100%; 
            width: 300px;
            height: 100vh;
            background: var(--nav-white);
            z-index: 1000000;
            transition: 0.5s cubic-bezier(0.77,0.2,0.05,1.0);
            padding: 60px 0;
            display: flex;
            flex-direction: column;
        }
        #v-menu-toggle:checked ~ .v-drawer { right: 0; }
        .v-drawer-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(25, 45, 70, 0.6);
            backdrop-filter: blur(4px);
            visibility: hidden; opacity: 0; z-index: 999999; transition: 0.4s;
        }
        #v-menu-toggle:checked ~ .v-drawer-overlay { visibility: visible; opacity: 1; }
        .v-close-drawer { position: absolute; top: 25px; right: 25px; font-size: 28px; cursor: pointer; color: var(--nav-dark); }

        .v-drawer-list { list-style: none; padding: 0; margin-top: 20px; }
        .v-drawer-list a {
            display: block;
            padding: 18px 40px;
            text-decoration: none;
            color: var(--nav-dark);
            text-transform: uppercase;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1px;
            border-bottom: 1px solid #f9f9f9;
            transition: 0.3s;
        }
        .v-drawer-list a:hover { padding-left: 50px; color: var(--nav-gold); background: #fcfcfc; }

        /* RESPONSIVENESS */
        @media (max-width: 1024px) {
            .desktop-menu-list, .top-bar-sharma .addr-hide { display: none; }
            .v-menu-btn { display: block; }
            .sharma-nav-container { padding: 12px 6%; }
            .nav-brand-box img { height: 42px; }
            body { padding-top: 100px; }
        }

        @media (max-width: 576px) {
            .btn-enquiry { display: none; } 
            .top-bar-sharma { justify-content: center; font-size: 11px; }
            .top-bar-sharma div:last-child { display: none; }
            body { padding-top: 80px; }
        }
    </style>
</head>
<body>

<header id="sharma-nav-wrapper">
    <div class="top-bar-sharma">
        <div>
            <span><i class="fas fa-phone-alt"></i> +91 72770 62522</span>
            <span class="ms-4 addr-hide"><i class="fas fa-map-marker-alt"></i> Dhansar, Dhanbad</span>
        </div>
        <div>
            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>

    <nav class="sharma-nav-container">
        <a href="index" class="nav-brand-box">
            <img src="Assets/logo.png" alt="Sharma Interior Logo">
            <div class="brand-text-stack">
                <span class="nav-brand-name">Sharma Interior</span>
                <span class="nav-brand-slogan">Simple. Elegant. Timeless.</span>
            </div>
        </a>

        <ul class="desktop-menu-list">
            <li><a href="index" class="<?= ($current_page == 'index') ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about" class="<?= ($current_page == 'about') ? 'active' : ''; ?>">About</a></li>
            <li><a href="services" class="<?= ($current_page == 'services') ? 'active' : ''; ?>">Services</a></li>
            <li><a href="projects" class="<?= ($current_page == 'projects') ? 'active' : ''; ?>">Projects</a></li>
            <li><a href="gallery" class="<?= ($current_page == 'gallery') ? 'active' : ''; ?>">Gallery</a></li>
            <li><a href="contact" class="<?= ($current_page == 'contact') ? 'active' : ''; ?>">Contact</a></li>
        </ul>

        <div class="nav-right-actions">
            <a href="enquiry" class="btn-enquiry">Get Quote</a>
            
            <input type="checkbox" id="v-menu-toggle">
            <label for="v-menu-toggle" class="v-menu-btn">
                <i class="fas fa-bars-staggered"></i>
            </label>

            <div class="v-drawer">
                <label for="v-menu-toggle" class="v-close-drawer">&times;</label>
                <div class="px-5 mb-4">
                    <div class="nav-brand-name" style="font-size: 22px;">Sharma Interior</div>
                    <div class="nav-brand-slogan" style="letter-spacing: 1px;">Interior Excellence</div>
                </div>
                <ul class="v-drawer-list">
                    <li><a href="index">Home</a></li>
                    <li><a href="about">About Us</a></li>
                    <li><a href="services">Our Services</a></li>
                    <li><a href="projects">Projects</a></li>
                    <li><a href="gallery">Gallery</a></li>
                    <li><a href="contact">Contact</a></li>
                    <li><a href="enquiry" style="color: var(--nav-gold); font-weight: 700;">Request Enquiry</a></li>
                </ul>
                <div class="mt-auto px-5 pb-4">
                    <p style="font-size: 10px; text-transform: uppercase; color: #aaa; letter-spacing: 1px;">Follow Us</p>
                    <div style="font-size: 18px;">
                        <a href="#" class="me-3" style="color: var(--nav-dark);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--nav-dark);"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <label for="v-menu-toggle" class="v-drawer-overlay"></label>
        </div>
    </nav>
</header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.sharma-nav-container');
        if (window.scrollY > 50) {
            nav.style.padding = '10px 8%';
            nav.style.background = 'rgba(255, 255, 255, 0.98)';
        } else {
            nav.style.padding = '15px 8%';
            nav.style.background = 'var(--nav-bg-glass)';
        }
    });
</script>
</body>
</html>