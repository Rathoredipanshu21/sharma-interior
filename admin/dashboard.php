<?php
include '../config/db.php';

// --- Data Aggregation ---

// 1. Total Enquiries
$enquiry_res = $conn->query("SELECT COUNT(*) as total FROM contact_enquiries");
$total_enquiries = $enquiry_res->fetch_assoc()['total'];

// 2. Total Services
$service_res = $conn->query("SELECT COUNT(*) as total FROM services");
$total_services = $service_res->fetch_assoc()['total'];

// 3. Total Gallery Images
$gallery_res = $conn->query("SELECT COUNT(*) as total FROM gallery_images");
$total_gallery = $gallery_res->fetch_assoc()['total'];

// 4. Total Hero Slides
$hero_res = $conn->query("SELECT COUNT(*) as total FROM hero_slides");
$total_slides = $hero_res->fetch_assoc()['total'];

// 5. Total Projects (New)
$project_res = $conn->query("SELECT COUNT(*) as total FROM projects");
$total_projects = $project_res->fetch_assoc()['total'];

// 6. Total Clients (New)
$client_res = $conn->query("SELECT COUNT(*) as total FROM clients");
$total_clients = $client_res->fetch_assoc()['total'];

// 7. Monthly Enquiries Chart Data (Last 6 Months)
$chart_query = "SELECT DATE_FORMAT(created_at, '%M') as month, COUNT(*) as count 
                FROM contact_enquiries 
                GROUP BY MONTH(created_at) 
                ORDER BY created_at ASC LIMIT 6";
$chart_res = $conn->query($chart_query);
$months = [];
$counts = [];
while($row = $chart_res->fetch_assoc()){
    $months[] = $row['month'];
    $counts[] = $row['count'];
}

// 8. Latest 5 Enquiries for the table
$latest_enquiries = $conn->query("SELECT name, subject, created_at FROM contact_enquiries ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Analytics | Sharma Interior</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #AF8F5E;
            --dark: #192D46;
            --light-bg: #f8f9fa;
            --white: #ffffff;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--light-bg);
            color: #333;
            margin: 0;
            overflow-x: hidden;
        }

        .main-content { padding: 40px; }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .dashboard-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
        }

        /* --- STAT CARDS --- */
        .stat-card {
            background: var(--white);
            border-radius: 15px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            border-color: var(--gold);
            box-shadow: 0 15px 40px rgba(175, 143, 94, 0.1);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            background: var(--dark);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .stat-icon.gold-bg {
            background: var(--gold);
            color: white;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            line-height: 1;
        }

        .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #999;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* --- CHART BOXES --- */
        .content-box {
            background: var(--white);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            height: 100%;
        }

        .box-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .box-title i { color: var(--gold); }

        .table-custom thead th {
            background: #fafafa;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
            color: #aaa;
            padding: 15px;
            border: none;
        }

        .table-custom td {
            padding: 18px 15px;
            font-size: 13px;
            vertical-align: middle;
        }

        .status-pill {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="main-content">
    <div class="container-fluid">
        <div class="dashboard-header" data-aos="fade-down">
            <div>
                <h1 class="dashboard-title">Platform Insights</h1>
                <p class="text-muted small">Managing the legacy of Dharmendra Sharma</p>
            </div>
            <div class="text-end">
                <span class="badge bg-dark p-2 px-3"><?php echo date('l, d M Y'); ?></span>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4 col-xl-2" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <p class="stat-label">Enquiries</p>
                        <h2 class="stat-value"><?php echo $total_enquiries; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-2" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon gold-bg"><i class="fas fa-briefcase"></i></div>
                    <div>
                        <p class="stat-label">Projects</p>
                        <h2 class="stat-value"><?php echo $total_projects; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-2" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div>
                        <p class="stat-label">Clients</p>
                        <h2 class="stat-value"><?php echo $total_clients; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-2" data-aos="zoom-in" data-aos-delay="400">
                <div class="stat-card">
                    <div class="stat-icon gold-bg"><i class="fas fa-couch"></i></div>
                    <div>
                        <p class="stat-label">Services</p>
                        <h2 class="stat-value"><?php echo $total_services; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-2" data-aos="zoom-in" data-aos-delay="500">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-images"></i></div>
                    <div>
                        <p class="stat-label">Gallery</p>
                        <h2 class="stat-value"><?php echo $total_gallery; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-2" data-aos="zoom-in" data-aos-delay="600">
                <div class="stat-card">
                    <div class="stat-icon gold-bg"><i class="fas fa-desktop"></i></div>
                    <div>
                        <p class="stat-label">Slides</p>
                        <h2 class="stat-value"><?php echo $total_slides; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8" data-aos="fade-right">
                <div class="content-box">
                    <h3 class="box-title"><i class="fas fa-chart-line"></i> Client Enquiry Performance</h3>
                    <div style="height: 350px;">
                        <canvas id="enquiryChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-left">
                <div class="content-box">
                    <h3 class="box-title"><i class="fas fa-th-large"></i> Content Overview</h3>
                    <div style="height: 350px;">
                        <canvas id="distributionChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12" data-aos="fade-up">
                <div class="content-box">
                    <h3 class="box-title"><i class="fas fa-history"></i> Recent Lead Activity</h3>
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Client Name</th>
                                    <th>Subject</th>
                                    <th>Received On</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($enq = $latest_enquiries->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo $enq['name']; ?></td>
                                    <td class="text-muted"><?php echo $enq['subject']; ?></td>
                                    <td><span class="badge bg-light text-dark border"><?php echo date('M d, Y', strtotime($enq['created_at'])); ?></span></td>
                                    <td class="text-end"><span class="status-pill">Active Lead</span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({ duration: 1000, once: true });

    // 1. Professional Bar Chart (Enquiries)
    const ctxBar = document.getElementById('enquiryChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Monthly Enquiries',
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: '#192D46',
                hoverBackgroundColor: '#AF8F5E',
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: '#f0f0f0', drawBorder: false },
                    ticks: { font: { family: 'Montserrat', size: 11 } }
                },
                x: { 
                    grid: { display: false },
                    ticks: { font: { family: 'Montserrat', weight: 'bold', size: 11 } }
                }
            }
        }
    });

    // 2. Premium Doughnut Chart (Comparative Distribution)
    const ctxPie = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Projects', 'Clients', 'Services', 'Gallery'],
            datasets: [{
                data: [
                    <?php echo $total_projects; ?>, 
                    <?php echo $total_clients; ?>, 
                    <?php echo $total_services; ?>, 
                    <?php echo $total_gallery; ?>
                ],
                backgroundColor: ['#AF8F5E', '#192D46', '#D7BD7C', '#e0e0e0'],
                borderWidth: 5,
                borderColor: '#ffffff',
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { 
                    position: 'bottom', 
                    labels: { 
                        usePointStyle: true, 
                        padding: 25,
                        font: { family: 'Montserrat', weight: '600', size: 10 }
                    } 
                }
            }
        }
    });
</script>

</body>
</html>