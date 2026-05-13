<?php
include '../config/db.php';

// DELETE SERVICE LOGIC
if (isset($_GET['delete'])) {
    $del_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $conn->query("DELETE FROM services WHERE id = $del_id");
    $conn->query("DELETE FROM service_images WHERE service_id = $del_id");
    echo "<script>alert('Service Deleted'); window.location='manage_services.php';</script>";
}

// DELETE SINGLE IMAGE LOGIC (AJAX)
if (isset($_POST['delete_image'])) {
    $img_id = $_POST['image_id'];
    $conn->query("DELETE FROM service_images WHERE id = $img_id");
    exit;
}

// ADD / UPDATE SERVICE LOGIC
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_service'])) {
    $name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $short = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $spec = mysqli_real_escape_string($conn, $_POST['speciality']);
    $features = mysqli_real_escape_string($conn, $_POST['key_features']);
    $id = $_POST['service_id'];

    if (!empty($id)) {
        // Update existing
        $sql = "UPDATE services SET service_name='$name', short_desc='$short', long_desc='$long', speciality='$spec', key_features='$features' WHERE id=$id";
        $service_id = $id;
    } else {
        // Insert new
        $sql = "INSERT INTO services (service_name, short_desc, long_desc, speciality, key_features) VALUES ('$name', '$short', '$long', '$spec', '$features')";
    }
    
    if ($conn->query($sql)) {
        if (empty($id)) $service_id = $conn->insert_id;

        // Handle Image Uploads
        $target_dir = "../uploads/service/";
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                $file_name = time() . "_" . $_FILES['images']['name'][$key];
                if (move_uploaded_file($tmp_name, $target_dir . $file_name)) {
                    $conn->query("INSERT INTO service_images (service_id, image_path) VALUES ('$service_id', '$file_name')");
                }
            }
        }
        echo "<script>alert('Service Saved Successfully'); window.location='manage_services.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --nav-dark: #192D46; --nav-gold: #AF8F5E; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; padding: 40px; margin: 0; color: #333; }
        
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .add-btn { background: var(--nav-dark); color: #fff; padding: 15px 30px; border: none; font-weight: 700; text-transform: uppercase; font-size: 12px; cursor: pointer; border-radius: 4px; }
        
        /* GRID CARDS */
        .service-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .service-card { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; border-bottom: 3px solid transparent; }
        .service-card:hover { transform: translateY(-10px); border-color: var(--nav-gold); }
        .card-img { width: 100%; height: 200px; object-fit: cover; background: #eee; }
        .card-body { padding: 20px; }
        .card-tag { font-size: 10px; text-transform: uppercase; color: var(--nav-gold); font-weight: 700; letter-spacing: 1px; }
        .card-title { font-size: 18px; margin: 5px 0 10px; font-weight: 700; color: var(--nav-dark); }
        .card-actions { display: flex; gap: 10px; margin-top: 20px; border-top: 1px solid #eee; pt: 15px; }
        .btn-edit { color: var(--nav-dark); text-decoration: none; font-size: 13px; font-weight: 700; flex: 1; text-align: center; padding: 10px; background: #f0f2f5; border-radius: 4px; cursor: pointer; }
        .btn-del { color: #ff4d4d; text-decoration: none; font-size: 13px; font-weight: 700; width: 40px; text-align: center; padding: 10px; background: #fff1f1; border-radius: 4px; }

        /* MODAL */
        .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(10, 20, 35, 0.8); backdrop-filter: blur(8px); }
        .modal-content { background: #fff; margin: 30px auto; width: 700px; max-height: 85vh; overflow-y: auto; padding: 40px; border-radius: 8px; position: relative; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 700; font-size: 11px; text-transform: uppercase; color: var(--nav-dark); margin-bottom: 8px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; box-sizing: border-box; }
        .save-btn { width: 100%; padding: 15px; background: var(--nav-gold); color: #fff; border: none; font-weight: 700; cursor: pointer; text-transform: uppercase; border-radius: 4px; }

        /* IMAGE PREVIEW IN MODAL */
        .preview-area { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .preview-box { position: relative; width: 100px; height: 100px; }
        .preview-box img { width: 100%; height: 100%; object-fit: cover; border-radius: 4px; }
        .remove-img { position: absolute; top: -5px; right: -5px; background: red; color: #fff; border-radius: 50%; width: 20px; height: 20px; font-size: 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="admin-header">
    <div>
        <h2 style="margin:0; font-weight:700; color:var(--nav-dark);">Service Inventory</h2>
        <p style="font-size:12px; color:#888;">Manage your premium interior offerings</p>
    </div>
    <button class="add-btn" onclick="openModal()"><i class="fas fa-plus"></i> Add Service</button>
</div>

<div class="service-grid">
    <?php
    $res = $conn->query("SELECT * FROM services ORDER BY id DESC");
    while($row = $res->fetch_assoc()):
        $sid = $row['id'];
        $img_res = $conn->query("SELECT image_path FROM service_images WHERE service_id = $sid LIMIT 1");
        $img = $img_res->fetch_assoc();
        $thumb = ($img) ? '../uploads/service/'.$img['image_path'] : 'https://via.placeholder.com/300x200';
    ?>
    <div class="service-card" data-aos="fade-up">
        <img src="<?php echo $thumb; ?>" class="card-img">
        <div class="card-body">
            <span class="card-tag"><?php echo $row['speciality']; ?></span>
            <h3 class="card-title"><?php echo $row['service_name']; ?></h3>
            <p style="font-size:13px; color:#666; line-height:1.5;"><?php echo $row['short_desc']; ?></p>
            
            <div class="card-actions">
                <div class="btn-edit" onclick='editService(<?php echo json_encode($row); ?>)'>
                    <i class="fas fa-edit"></i> Edit Details
                </div>
                <a href="?delete=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Delete this service?')">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div id="serviceModal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle" style="margin-top:0; color:var(--nav-dark);">Add New Service</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="service_id" id="form_service_id">
            
            <div class="form-group">
                <label>Service Name</label>
                <input type="text" name="service_name" id="form_name" required>
            </div>
            <div class="row" style="display:flex; gap:15px;">
                <div class="form-group" style="flex:1;">
                    <label>Speciality</label>
                    <input type="text" name="speciality" id="form_spec" placeholder="e.g. 5-Year Warranty">
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Key Features (Comma Separated)</label>
                    <input type="text" name="key_features" id="form_features" placeholder="Fireproof, Eco-friendly">
                </div>
            </div>
            <div class="form-group">
                <label>Short Description</label>
                <textarea name="short_desc" id="form_short" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label>Long Description</label>
                <textarea name="long_desc" id="form_long" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label>Upload New Images</label>
                <input type="file" name="images[]" multiple>
            </div>

            <div id="existingImagesArea" style="display:none;">
                <label>Existing Images (Click X to remove)</label>
                <div class="preview-area" id="imagePreviewContainer"></div>
            </div>

            <input type="hidden" name="save_service" value="1">
            <button type="submit" class="save-btn">Save Service</button>
            <p onclick="closeModal()" style="text-align:center; cursor:pointer; font-size:11px; margin-top:15px; color:#999; letter-spacing:1px;">CANCEL</p>
        </form>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    const modal = document.getElementById('serviceModal');

    function openModal() {
        document.getElementById('modalTitle').innerText = "Add New Service";
        document.getElementById('form_service_id').value = "";
        document.querySelector('form').reset();
        document.getElementById('existingImagesArea').style.display = "none";
        modal.style.display = 'block';
    }

    function closeModal() { modal.style.display = 'none'; }

    function editService(data) {
        document.getElementById('modalTitle').innerText = "Edit Service Details";
        document.getElementById('form_service_id').value = data.id;
        document.getElementById('form_name').value = data.service_name;
        document.getElementById('form_spec').value = data.speciality;
        document.getElementById('form_features').value = data.key_features;
        document.getElementById('form_short').value = data.short_desc;
        document.getElementById('form_long').value = data.long_desc;

        // Fetch Images via Fetch API
        const container = document.getElementById('imagePreviewContainer');
        container.innerHTML = "Loading images...";
        document.getElementById('existingImagesArea').style.display = "block";
        
        fetch('fetch_images.php?id=' + data.id)
            .then(response => response.json())
            .then(images => {
                container.innerHTML = "";
                images.forEach(img => {
                    const div = document.createElement('div');
                    div.className = 'preview-box';
                    div.id = 'img_box_' + img.id;
                    div.innerHTML = `
                        <img src="../uploads/service/${img.image_path}">
                        <button type="button" class="remove-img" onclick="deleteImage(${img.id})">×</button>
                    `;
                    container.appendChild(div);
                });
            });

        modal.style.display = 'block';
    }

    function deleteImage(imgId) {
        if(confirm('Remove this image?')) {
            const formData = new FormData();
            formData.append('delete_image', true);
            formData.append('image_id', imgId);

            fetch('manage_services.php', {
                method: 'POST',
                body: formData
            }).then(() => {
                document.getElementById('img_box_' + imgId).remove();
            });
        }
    }

    window.onclick = function(event) { if (event.target == modal) closeModal(); }
</script>
</body>
</html>