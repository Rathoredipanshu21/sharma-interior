<?php
include '../config/db.php';

// Create folder if it doesn't exist
$target_dir = "../uploads/gallery/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$status_msg = "";

// Handle Upload
if (isset($_POST['upload'])) {
    $caption = !empty($_POST['caption']) ? mysqli_real_escape_string($conn, $_POST['caption']) : "Sharma Interior Project";
    $file_name = time() . '_' . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    $db_path = "uploads/gallery/" . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO gallery_images (image_path, caption) VALUES ('$db_path', '$caption')";
        mysqli_query($conn, $sql);
        header("Location: manage_gallery.php?success=1");
        exit();
    } else {
        $status_msg = "Error uploading file.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = mysqli_query($conn, "SELECT image_path FROM gallery_images WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $file_to_delete = "../" . $row['image_path'];
        if (file_exists($file_to_delete)) {
            unlink($file_to_delete);
        }
        mysqli_query($conn, "DELETE FROM gallery_images WHERE id=$id");
    }
    header("Location: manage_gallery.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Gallery Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sharma-dark: #192D46;
            --sharma-gold: #AF8F5E;
            --sharma-white: #ffffff;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Montserrat', sans-serif;
            color: var(--sharma-dark);
        }

        /* Top Header Area */
        .admin-header-sharma {
            background: var(--sharma-dark);
            padding: 30px 0;
            margin-bottom: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .admin-header-sharma h2 {
            font-family: 'Playfair Display', serif;
            color: var(--sharma-white);
            margin: 0;
        }
        .btn-sharma-gold {
            background: var(--sharma-gold);
            color: white;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-sharma-gold:hover {
            background: #967a50;
            color: white;
            transform: translateY(-2px);
        }

        /* Gallery Cards */
        .gallery-card-admin {
            background: white;
            border: none;
            border-radius: 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.4s;
            overflow: hidden;
            height: 100%;
        }
        .gallery-card-admin:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .img-container-admin {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        .img-container-admin img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .card-body-sharma {
            padding: 20px;
            text-align: center;
        }
        .card-body-sharma p {
            font-size: 14px;
            color: #666;
            font-weight: 500;
            margin-bottom: 15px;
        }

        /* Modal Customization */
        .modal-content {
            border-radius: 0;
            border: none;
        }
        .modal-header {
            background: var(--sharma-dark);
            color: white;
            border-radius: 0;
        }
        .modal-title { font-family: 'Playfair Display', serif; }
        .form-control:focus {
            border-color: var(--sharma-gold);
            box-shadow: none;
        }

        .btn-delete-sharma {
            color: #dc3545;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .btn-delete-sharma:hover { color: #a71d2a; }
    </style>
</head>
<body>

<header class="admin-header-sharma">
    <div class="container d-flex justify-content-between align-items-center">
        <h2><i class="fas fa-images me-3"></i>Gallery Manager</h2>
        <div>
            <a href="../gallery.php" class="btn btn-outline-light btn-sm me-3">View Site</a>
            <button class="btn btn-sharma-gold" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
                <i class="fas fa-plus me-2"></i> Add New Image
            </button>
        </div>
    </div>
</header>

<div class="container mb-5">
    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4">Image uploaded to gallery successfully!</div>
    <?php endif; ?>

    <div class="row g-4">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM gallery_images ORDER BY id DESC");
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="gallery-card-admin">
                        <div class="img-container-admin">
                            <img src="../<?php echo $row['image_path']; ?>" alt="Project">
                        </div>
                        <div class="card-body-sharma">
                            <p><?php echo $row['caption']; ?></p>
                            <hr class="my-2" style="opacity: 0.1;">
                            <a href="?delete=<?php echo $row['id']; ?>" 
                               class="btn-delete-sharma" 
                               onclick="return confirm('Permanently remove this image from gallery?')">
                                <i class="fas fa-trash-alt me-1"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='col-12 text-center py-5'><p class='text-muted'>No images found in gallery.</p></div>";
        }
        ?>
    </div>
</div>

<div class="modal fade" id="addGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title">New Gallery Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                        <p class="small text-muted">Select a high-resolution image of your project.</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Image *</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Caption (Optional)</label>
                        <input type="text" name="caption" class="form-control" placeholder="e.g. Modern PVC Ceiling">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="upload" class="btn btn-sharma-gold px-4">Upload Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>