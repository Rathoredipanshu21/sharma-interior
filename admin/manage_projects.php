<?php
include '../config/db.php';

// --- 1. HANDLE ADD NEW PROJECT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_project'])) {
    $name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $loc = mysqli_real_escape_string($conn, $_POST['project_location']);
    $short = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $client = mysqli_real_escape_string($conn, $_POST['client_name']);

    $sql = "INSERT INTO projects (project_name, project_location, short_desc, long_desc, client_name) 
            VALUES ('$name', '$loc', '$short', '$long', '$client')";
    
    if ($conn->query($sql)) {
        $project_id = $conn->insert_id;
        handleImages($conn, $project_id);
        echo "<script>alert('Project Published Successfully!'); window.location='manage_projects.php';</script>";
    }
}

// --- 2. HANDLE UPDATE PROJECT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_project'])) {
    $id = intval($_POST['project_id']);
    $name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $loc = mysqli_real_escape_string($conn, $_POST['project_location']);
    $short = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $client = mysqli_real_escape_string($conn, $_POST['client_name']);

    $sql = "UPDATE projects SET 
            project_name='$name', project_location='$loc', 
            short_desc='$short', long_desc='$long', client_name='$client' 
            WHERE id=$id";
    
    if ($conn->query($sql)) {
        if (!empty($_FILES['images']['name'][0])) {
            handleImages($conn, $id);
        }
        echo "<script>alert('Project Updated Successfully!'); window.location='manage_projects.php';</script>";
    }
}

// --- 3. HANDLE DELETE PROJECT ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $img_res = $conn->query("SELECT image_path FROM project_images WHERE project_id = $id");
    while($img = $img_res->fetch_assoc()) {
        $path = "../uploads/projects/" . $img['image_path'];
        if (file_exists($path)) unlink($path);
    }
    if ($conn->query("DELETE FROM projects WHERE id = $id")) {
        echo "<script>alert('Project Removed'); window.location='manage_projects.php';</script>";
    }
}

function handleImages($conn, $project_id) {
    $target_dir = "../uploads/projects/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
        if (!empty($tmp_name)) {
            $file_name = time() . "_" . $_FILES['images']['name'][$key];
            if (move_uploaded_file($tmp_name, $target_dir . $file_name)) {
                $conn->query("INSERT INTO project_images (project_id, image_path) VALUES ('$project_id', '$file_name')");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Management | Sharma Interior Projects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --nav-dark: #192D46; --nav-gold: #AF8F5E; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; padding: 40px; margin: 0; }
        
        .sharma-admin-card { background: white; max-width: 1200px; margin: 0 auto; padding: 40px; border-top: 5px solid var(--nav-gold); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        h2 { color: var(--nav-dark); font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin: 0; font-size: 20px; }
        
        .add-project-btn { background: var(--nav-dark); color: white; padding: 12px 25px; border: none; font-weight: 700; text-transform: uppercase; font-size: 11px; cursor: pointer; transition: 0.3s; letter-spacing: 1px; }
        .add-project-btn:hover { background: var(--nav-gold); transform: translateY(-2px); }

        /* PROFESSIONAL BOX GRID */
        .project-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; margin-top: 20px; }
        .project-box { background: white; border: 1px solid #f0f0f0; position: relative; overflow: hidden; transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); }
        .project-box:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); border-color: var(--nav-gold); }
        
        .img-container { height: 200px; width: 100%; overflow: hidden; background: #eee; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
        
        .project-details { padding: 20px; }
        .p-name { font-weight: 700; font-size: 15px; color: var(--nav-dark); margin-bottom: 5px; display: block; }
        .p-loc { font-size: 10px; color: var(--nav-gold); text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }

        /* ACTION OVERLAY */
        .box-actions { position: absolute; top: 10px; right: 10px; display: flex; gap: 8px; z-index: 5; }
        .action-icon { width: 32px; height: 32px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--nav-dark); transition: 0.3s; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: none; font-size: 13px; }
        .edit-trigger:hover { background: var(--nav-gold); color: white; }
        .del-trigger:hover { background: #dc3545; color: white; }

        /* MODAL STYLING */
        .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(25, 45, 70, 0.85); backdrop-filter: blur(5px); overflow-y: auto; }
        .modal-content { background: white; margin: 2% auto; width: 100%; max-width: 600px; padding: 40px; position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 700; font-size: 11px; text-transform: uppercase; color: var(--nav-dark); letter-spacing: 1px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; outline: none; font-family: inherit; font-size: 14px; }
        input:focus, textarea:focus { border-color: var(--nav-gold); }
        .submit-btn { width: 100%; padding: 16px; background: var(--nav-gold); color: white; border: none; font-weight: 700; text-transform: uppercase; cursor: pointer; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="sharma-admin-card">
    <div class="header-flex">
        <h2><i class="fas fa-th-large me-2"></i> Project Portfolio Manager</h2>
        <button class="add-project-btn" onclick="openAddModal()">
            <i class="fas fa-plus me-2"></i> New Project Entry
        </button>
    </div>

    <div class="project-grid">
        <?php
        $res = $conn->query("SELECT p.*, (SELECT image_path FROM project_images WHERE project_id = p.id LIMIT 1) as thumb FROM projects p ORDER BY id DESC");
        if($res->num_rows > 0):
            while($row = $res->fetch_assoc()):
        ?>
            <div class="project-box">
                <div class="box-actions">
                    <button class="action-icon edit-trigger" onclick='openEditModal(<?= json_encode($row); ?>)' title="Edit">
                        <i class="fas fa-pen"></i>
                    </button>
                    <a href="?delete=<?= $row['id']; ?>" class="action-icon del-trigger" onclick="return confirm('Delete this project forever?')" title="Delete">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
                <div class="img-container">
                    <img src="../uploads/projects/<?= $row['thumb']; ?>" alt="Project Thumbnail">
                </div>
                <div class="project-details">
                    <span class="p-loc"><?= $row['project_location']; ?></span>
                    <span class="p-name"><?= $row['project_name']; ?></span>
                </div>
            </div>
        <?php 
            endwhile;
        else:
            echo "<p style='grid-column: 1/-1; text-align:center; padding:50px; color:#aaa;'>No projects added yet.</p>";
        endif; 
        ?>
    </div>
</div>

<div id="projectModal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle" style="margin-top:0; margin-bottom:30px; font-weight:700; color:var(--nav-dark); text-transform:uppercase; font-size:18px;">Project Entry</h3>
        <form id="pForm" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="project_id" id="f_id">
            
            <div class="form-group">
                <label>Project Name</label>
                <input type="text" name="project_name" id="f_name" required>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Location</label>
                    <input type="text" name="project_location" id="f_loc" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Client Name (Optional)</label>
                    <input type="text" name="client_name" id="f_client">
                </div>
            </div>
            <div class="form-group">
                <label>Short Summary</label>
                <textarea name="short_desc" id="f_short" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label>Detailed Description</label>
                <textarea name="long_desc" id="f_long" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label id="fileLabel">Upload Project Images</label>
                <input type="file" name="images[]" multiple>
                <small id="fileHint" style="display:none; color:#999; margin-top:5px;">Select images to replace the current gallery.</small>
            </div>
            
            <button type="submit" name="add_project" id="btnSubmit" class="submit-btn">Save Project</button>
            <p onclick="closeModal()" style="text-align:center; margin-top:20px; font-size:11px; color:#999; cursor:pointer; font-weight:700;">CANCEL</p>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('projectModal');
    const form = document.getElementById('pForm');
    const btn = document.getElementById('btnSubmit');

    function openAddModal() {
        form.reset();
        document.getElementById('modalTitle').innerText = "Create New Project";
        btn.innerText = "Publish Project";
        btn.name = "add_project";
        document.getElementById('fileHint').style.display = "none";
        modal.style.display = "block";
    }

    function openEditModal(data) {
        form.reset();
        document.getElementById('modalTitle').innerText = "Edit Project Details";
        btn.innerText = "Update Project";
        btn.name = "update_project";
        
        document.getElementById('f_id').value = data.id;
        document.getElementById('f_name').value = data.project_name;
        document.getElementById('f_loc').value = data.project_location;
        document.getElementById('f_client').value = data.client_name;
        document.getElementById('f_short').value = data.short_desc;
        document.getElementById('f_long').value = data.long_desc;
        
        document.getElementById('fileHint').style.display = "block";
        modal.style.display = "block";
    }

    function closeModal() { modal.style.display = "none"; }
    window.onclick = function(e) { if(e.target == modal) closeModal(); }
</script>

</body>
</html>