<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Console | Sharma Interior</title>
    <link rel="icon" type="image/png" href="../Assets/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-dark: #192D46; /* Navy */
            --brand-gold: #AF8F5E; /* Gold */
            --brand-gray: #555555;
            --sidebar-bg: #142438; /* Darker Navy */
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            overflow: hidden;
        }

        /* --- Sidebar --- */
        .sidebar {
            background: var(--sidebar-bg);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100vh;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(175, 143, 94, 0.1);
        }
        
        .sidebar-nav {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1.5rem 1rem;
        }

        .logo-box {
            padding: 1.75rem;
            background: var(--brand-dark);
            border-bottom: 1px solid rgba(175, 143, 94, 0.2);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            color: rgba(255,255,255,0.5);
            font-weight: 500;
            font-size: 0.75rem;
            border-radius: 2px;
            transition: all 0.3s ease;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .sidebar-link:hover {
            background: rgba(175, 143, 94, 0.1);
            color: var(--brand-gold);
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: var(--brand-gold);
            color: white;
            box-shadow: 0 8px 15px rgba(175, 143, 94, 0.25);
        }
        
        .sidebar-link i { width: 30px; font-size: 0.95rem; }

        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            color: var(--brand-gold);
            padding: 25px 18px 10px;
            font-weight: 700;
            letter-spacing: 0.2em;
            opacity: 0.6;
        }

        /* --- Header & Content --- */
        .glass-header {
            background: white;
            border-bottom: 1px solid #eee;
        }

        .top-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--brand-dark), var(--brand-gold), #D7BD7C);
            width: 100%;
        }

        .user-pill {
            background: rgba(0,0,0,0.15);
            border-top: 1px solid rgba(175, 143, 94, 0.1);
            padding: 15px;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -100%; z-index: 100; width: 280px; }
            .sidebar.active { left: 0; }
        }
    </style>
</head>
<body>

    <div id="overlay" class="fixed inset-0 bg-black/60 z-[90] hidden backdrop-blur-sm"></div>

    <div class="flex h-screen">
        <aside id="sidebar" class="sidebar w-72 flex-shrink-0">
            <div class="logo-box">
                <div class="flex items-center gap-4">
                    <img src="../Assets/logo.png" alt="Logo" class="w-10 h-10">
                    <div>
                        <h1 class="text-white font-bold text-base leading-none tracking-widest uppercase">Sharma</h1>
                        <span class="text-[var(--brand-gold)] text-[8px] font-black uppercase tracking-[0.3em]">Management Panel</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Core View</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fa-solid fa-gauge-high"></i> Overview
                </a>

                <div class="nav-label">Design Assets</div>
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images"></i> Hero Banners
                </a>
               
                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-couch"></i> Manage Services
                </a>
                <a href="manage_projects.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-couch"></i> Manage Projects
                </a>
                <a href="manage_clients.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-couch"></i> Manage Clients
                </a>
               
                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-camera-retro"></i> Gallery
                </a> 
        

                <div class="nav-label">Engagement</div>
               
                <a href="enquiries.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-paper-plane"></i> Enquiries
                </a>

                <div class="nav-label">Settings</div>
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-shield-halved"></i> Security
                </a>
            </nav>

            <div class="user-pill">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=AF8F5E&color=fff" class="w-10 h-10 rounded-sm">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-var(--sidebar-bg) rounded-full"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-bold text-white truncate uppercase tracking-widest">Administrator</p>
                        <a href="logout.php" class="text-[9px] text-[var(--brand-gold)] hover:text-white flex items-center gap-1 font-bold uppercase tracking-tighter transition">
                            <i class="fa-solid fa-power-off"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <div class="top-accent"></div>
            <header class="glass-header h-20 flex items-center justify-between px-8">
                <div class="flex items-center gap-6">
                    <button id="menu-toggle" class="md:hidden w-10 h-10 flex items-center justify-center rounded bg-gray-100 text-[var(--brand-dark)]">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                    <div class="flex flex-col">
                        <h2 id="page-title" class="text-lg font-bold text-[var(--brand-dark)] uppercase tracking-widest">Dashboard</h2>
                        <p class="text-[9px] text-gray-400 font-semibold uppercase tracking-[0.2em]">Sharma Interior Systems</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="../index.php" target="_blank" class="hidden lg:flex items-center gap-2 text-[10px] font-bold text-[var(--brand-dark)] hover:bg-[var(--brand-dark)] hover:text-white transition-all border-2 border-[var(--brand-dark)] px-6 py-2.5 uppercase tracking-widest">
                        <i class="fa-solid fa-external-link"></i> Live Site
                    </a>
                    <button onclick="toggleFullScreen()" class="w-10 h-10 rounded-sm bg-gray-50 border border-gray-200 text-gray-500 flex items-center justify-center transition-all hover:border-[var(--brand-gold)]">
                        <i id="fullscreen-icon" class="fa-solid fa-expand"></i>
                    </button>
                </div>
            </header>

            <main class="flex-1 relative overflow-hidden bg-white">
                <iframe id="content-frame" name="content-frame" src="dashboard.php" class="w-full h-full border-none" allowfullscreen></iframe>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        links.forEach(link => {
            link.addEventListener('click', function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if(pageTitle) pageTitle.textContent = this.textContent.trim();
                if(window.innerWidth < 768) toggleSidebar();
            });
        });

        function toggleFullScreen() {
            const icon = document.getElementById('fullscreen-icon');
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                icon.classList.replace('fa-expand', 'fa-compress');
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                    icon.classList.replace('fa-compress', 'fa-expand');
                }
            }
        }
    </script>
</body>
</html>