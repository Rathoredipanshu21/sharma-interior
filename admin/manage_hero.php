<?php
include '../config/db.php'; 

// IMAGE UPLOAD LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_banner'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $link = mysqli_real_escape_string($conn, $_POST['btn_link']);
    $target_dir = "../uploads/hero-banner/";
    
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $file_name = time() . "_" . basename($_FILES["hero_img"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["hero_img"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO hero_slides (title, description, image_path, btn_link) 
                VALUES ('$title', '$desc', '$file_name', '$link')";
        if ($conn->query($sql)) {
            echo "<script>alert('Slide Published Successfully'); window.location='manage_hero.php';</script>";
        }
    }
}

// DELETE LOGIC
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $get_img = $conn->query("SELECT image_path FROM hero_slides WHERE id = $id");
    $img_data = $get_img->fetch_assoc();
    if($img_data) { 
        $path = "../uploads/hero-banner/".$img_data['image_path'];
        if(file_exists($path)) { unlink($path); } 
    }
    $conn->query("DELETE FROM hero_slides WHERE id = $id");
    header("Location: manage_hero.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Hero Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --nav-dark: #192D46; --nav-gold: #AF8F5E; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; padding: 30px; margin: 0; }
        .admin-card { background: white; max-width: 1100px; margin: 0 auto; padding: 40px; border-top: 5px solid var(--nav-gold); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        h2 { color: var(--nav-dark); font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin:0; }
        
        .add-new-btn { background: var(--nav-dark); color: white; padding: 12px 25px; border: none; font-weight: 700; text-transform: uppercase; font-size: 12px; cursor: pointer; transition: 0.3s; }
        .add-new-btn:hover { background: var(--nav-gold); transform: translateY(-2px); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #fcfcfc; padding: 20px; font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #eee; }
        td { padding: 20px; border-bottom: 1px solid #f2f2f2; font-size: 14px; color: #444; }
        .preview-img { width: 120px; height: 75px; object-fit: cover; border: 1px solid #ddd; }
        .delete-btn { color: #dc3545; font-size: 18px; transition: 0.3s; }
        .delete-btn:hover { color: var(--nav-dark); }

        /* --- FIXED SCROLLABLE MODAL --- */
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 10000; 
            left: 0; top: 0; 
            width: 100%; height: 100%; 
            background: rgba(25, 45, 70, 0.85); 
            backdrop-filter: blur(8px);
            overflow-y: auto; /* Allows the background to scroll if needed */
            padding: 20px 10px;
        }
        
        .modal-content { 
            background: white; 
            margin: 2% auto; /* Reduced margin to show more content */
            padding: 40px; 
            width: 100%;
            max-width: 550px; 
            border-radius: 4px; 
            position: relative;
            max-height: 90vh; /* Limits height so it doesn't go off-screen */
            overflow-y: auto; /* MAKES THE FORM SCROLLABLE */
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 700; font-size: 11px; text-transform: uppercase; color: var(--nav-dark); letter-spacing: 1px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; outline: none; transition: 0.3s; font-family: inherit; border-radius: 2px; }
        input:focus, textarea:focus { border-color: var(--nav-gold); background: #fcfcfc; }
        
        .save-btn { background: var(--nav-gold); color: white; border: none; padding: 16px; width: 100%; font-weight: 700; text-transform: uppercase; cursor: pointer; transition: 0.3s; letter-spacing: 1px; margin-top: 10px; }
        .save-btn:hover { background: var(--nav-dark); }
        
        .cancel-link { display: block; text-align: center; margin-top: 15px; font-size: 11px; color: #999; text-decoration: none; text-transform: uppercase; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-card">
    <div class="header-flex">
        <h2>Hero Slide Manager</h2>
        <button class="add-new-btn" onclick="openModal()"><i class="fas fa-plus me-2"></i> Add New Slide</button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Slide Image</th>
                <th>Heading</th>
                <th>Description Preview</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM hero_slides ORDER BY id DESC");
            if($res->num_rows > 0){
                while($row = $res->fetch_assoc()):
                ?>
                <tr>
                    <td><img src="../uploads/hero-banner/<?php echo $row['image_path']; ?>" class="preview-img"></td>
                    <td style="font-weight: 600;"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars(substr($row['description'], 0, 60)); ?>...</td>
                    <td>
                        <a href="manage_hero.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Remove this slide?')"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php 
                endwhile;
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding:40px; color:#999;'>No slides found. Click 'Add New' to start.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<div id="heroModal" class="modal">
    <div class="modal-content">
        <h2 style="font-size: 18px; margin-bottom: 25px; border-bottom: 2px solid var(--nav-gold); padding-bottom: 10px;">Create Hero Slide</h2>
        
        <form action="manage_hero.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Main Heading</label>
                <input type="text" name="title" placeholder="e.g. Modern Kitchen Design" required>
            </div>
            
            <div class="form-group">
                <label>Short Description</label>
                <textarea name="desc" rows="4" placeholder="Briefly describe this service..." required></textarea>
            </div>
            
            <div class="form-group">
                <label>Banner Image</label>
                <input type="file" name="hero_img" accept="image/*" required>
                <small style="color:#888; font-size:10px; display:block; margin-top:5px;">Recommended size: 1920x1080px</small>
            </div>
            
            <div class="form-group">
                <label>Button Link Target</label>
                <input type="text" name="btn_link" value="services.php">
            </div>
            
            <input type="hidden" name="add_banner" value="1">
            <button type="submit" class="save-btn">Publish to Hero Section</button>
            <span class="cancel-link" onclick="closeModal()">Close & Cancel</span>
        </form>
    </div>
</div>

<script>
    function openModal() { 
        document.getElementById("heroModal").style.display = "block"; 
        document.body.style.overflow = "hidden"; // Prevent main page from scrolling while modal is open
    }
    function closeModal() { 
        document.getElementById("heroModal").style.display = "none"; 
        document.body.style.overflow = "auto"; // Re-enable main page scrolling
    }
    
    // Close modal if user clicks outside of the modal content
    window.onclick = function(event) {
        let modal = document.getElementById("heroModal");
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
</body>
</html>