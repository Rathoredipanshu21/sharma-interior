<?php
include '../config/db.php';

// Fetch Enquiries
$query = "SELECT `id`, `name`, `email`, `phone`, `subject`, `message`, `created_at` FROM `contact_enquiries` ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiry Management | Admin Portal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #AF8F5E;
            --dark: #192D46;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--light-bg);
            color: #333;
            padding-bottom: 50px;
        }

        /* --- Header Section --- */
        .admin-header {
            background: var(--dark);
            padding: 60px 0;
            margin-bottom: -50px;
            color: #fff;
            text-align: center;
        }

        .admin-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .header-tag {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 12px;
            font-weight: 700;
        }

        /* --- Table Styling --- */
        .enquiry-container {
            background: #fff;
            border-radius: 0;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            padding: 40px;
            border-top: 5px solid var(--gold);
        }

        .table {
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        .table thead th {
            border: none;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1px;
            color: #888;
            padding: 15px;
        }

        .enquiry-row {
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .enquiry-row:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .enquiry-row td {
            background: #fff;
            padding: 20px 15px;
            vertical-align: middle;
            border-top: 1px solid #f1f1f1;
            border-bottom: 1px solid #f1f1f1;
        }

        .enquiry-row td:first-child { border-left: 1px solid #f1f1f1; border-radius: 8px 0 0 8px; }
        .enquiry-row td:last-child { border-right: 1px solid #f1f1f1; border-radius: 0 8px 8px 0; }

        /* --- Components --- */
        .id-badge {
            background: var(--dark);
            color: var(--gold);
            padding: 5px 12px;
            font-weight: 700;
            font-size: 12px;
            border-radius: 4px;
        }

        .icon-circle {
            width: 35px;
            height: 35px;
            background: rgba(175, 143, 94, 0.1);
            color: var(--gold);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 10px;
            font-size: 14px;
        }

        .msg-text {
            font-size: 13px;
            color: #666;
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            transition: 0.3s;
            border: none;
            background: #f8f9fa;
            color: #dc3545;
        }

        .btn-action:hover {
            background: #dc3545;
            color: #fff;
        }

        .timestamp {
            font-size: 11px;
            color: #aaa;
            display: block;
        }
    </style>
</head>
<body>

<section class="admin-header">
    <div class="container">
        <span class="header-tag" data-aos="fade-down">Admin Dashboard</span>
        <h1 data-aos="zoom-in">Contact Enquiries</h1>
    </div>
</section>

<div class="container">
    <div class="enquiry-container" data-aos="fade-up">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sender Details</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="enquiry-row" data-aos="fade-up">
                            <td><span class="id-badge">#<?php echo $row['id']; ?></span></td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo $row['name']; ?></div>
                                <div class="small text-muted">
                                    <i class="fa-regular fa-envelope me-1"></i><?php echo $row['email']; ?>
                                </div>
                                <div class="small text-muted">
                                    <i class="fa-solid fa-phone-flip me-1" style="font-size:10px;"></i><?php echo $row['phone']; ?>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold small text-uppercase" style="color:var(--gold)">
                                    <?php echo $row['subject']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="msg-text" title="<?php echo $row['message']; ?>">
                                    <?php echo $row['message']; ?>
                                </div>
                            </td>
                            <td>
                                <span class="timestamp">
                                    <i class="fa-regular fa-clock me-1"></i>
                                    <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn-action" title="Delete">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No enquiries found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ 
        duration: 800, 
        once: true,
        easing: 'ease-in-out'
    });
</script>
</body>
</html>