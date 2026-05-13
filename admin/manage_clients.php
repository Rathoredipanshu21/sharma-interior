<?php
include '../config/db.php';

// --- 1. HANDLE ADD NEW CLIENT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_client'])) {
    $name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $details = mysqli_real_escape_string($conn, $_POST['client_details']);
    
    $target_dir = "../uploads/clients/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $file_name = time() . "_" . basename($_FILES["client_logo"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["client_logo"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO clients (client_name, client_details, client_logo) VALUES ('$name', '$details', '$file_name')";
        if ($conn->query($sql)) {
            echo "<script>alert('Client Added Successfully'); window.location='manage_clients.php';</script>";
        }
    }
}

// --- 2. HANDLE UPDATE CLIENT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_client'])) {
    $id = intval($_POST['client_id']);
    $name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $details = mysqli_real_escape_string($conn, $_POST['client_details']);
    
    // Check if new logo is uploaded
    if (!empty($_FILES["client_logo"]["name"])) {
        $target_dir = "../uploads/clients/";
        $file_name = time() . "_" . basename($_FILES["client_logo"]["name"]);
        move_uploaded_file($_FILES["client_logo"]["tmp_name"], $target_dir . $file_name);
        
        $sql = "UPDATE clients SET client_name='$name', client_details='$details', client_logo='$file_name' WHERE id=$id";
    } else {
        $sql = "UPDATE clients SET client_name='$name', client_details='$details' WHERE id=$id";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Client Updated Successfully'); window.location='manage_clients.php';</script>";
    }
}

// --- 3. HANDLE DELETION ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT client_logo FROM clients WHERE id=$id");
    if($row = $res->fetch_assoc()) {
        $path = "../uploads/clients/" . $row['client_logo'];
        if (file_exists($path)) unlink($path);
    }
    $conn->query("DELETE FROM clients WHERE id=$id");
    echo "<script>alert('Client Removed'); window.location='manage_clients.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Clients | Sharma Interior</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --c-navy: #192D46; --c-gold: #AF8F5E; }
        body { font-family: 'Montserrat', sans-serif; background: #f8f9fa; padding: 40px; margin: 0; }
        
        .client-admin-card { background: #fff; max-width: 1100px; margin: 0 auto; padding: 40px; border-top: 5px solid var(--c-gold); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        
        .add-btn { background: var(--c-navy); color: #fff; padding: 12px 25px; border: none; font-weight: 700; text-transform: uppercase; font-size: 11px; cursor: pointer; transition: 0.3s; letter-spacing: 1px; }
        .add-btn:hover { background: var(--c-gold); transform: translateY(-2px); }

        /* CLIENT GRID BOXES */
        .client-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 25px; margin-top: 20px; }
        .client-box { background: #fff; border: 1px solid #f0f0f0; padding: 30px; text-align: center; position: relative; transition: 0.4s; }
        .client-box:hover { border-color: var(--c-gold); box-shadow: 0 10px 25px rgba(0,0,0,0.05); transform: translateY(-5px); }
        .client-box img { max-width: 120px; height: 60px; object-fit: contain; margin-bottom: 20px; }
        
        /* ACTION ICONS */
        .action-overlay { position: absolute; top: 10px; right: 10px; display: flex; gap: 8px; }
        .action-icon { width: 30px; height: 30px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--c-navy); cursor: pointer; transition: 0.3s; border: none; font-size: 12px; text-decoration: none; }
        .edit-icon:hover { background: var(--c-gold); color: #fff; }
        .del-icon:hover { background: #ff4d4d; color: #fff; }

        /* CENTERED MODAL */
        .modal { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(25, 45, 70, 0.85); backdrop-filter: blur(5px); overflow-y: auto; }
        .modal-content { background: #fff; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100%; max-width: 550px; padding: 40px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 700; font-size: 11px; text-transform: uppercase; color: var(--c-navy); margin-bottom: 8px; letter-spacing: 1px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; outline: none; font-family: inherit; font-size: 14px; }
        .save-btn { width: 100%; padding: 15px; background: var(--c-gold); color: #fff; border: none; font-weight: 700; text-transform: uppercase; cursor: pointer; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="client-admin-card">
    <div class="header-flex">
        <h2 style="margin:0; font-weight:700; color:var(--c-navy); text-transform:uppercase; font-size:18px;"><i class="fas fa-users-cog me-2"></i> Client Portfolio</h2>
        <button class="add-btn" onclick="openAddModal()"><i class="fas fa-plus me-2"></i> Add New Client</button>
    </div>

    <div class="client-grid">
        <?php
        $res = $conn->query("SELECT * FROM clients ORDER BY id DESC");
        while($row = $res->fetch_assoc()):
        ?>
        <div class="client-box">
            <div class="action-overlay">
                <button class="action-icon edit-icon" onclick='openEditModal(<?= json_encode($row); ?>)' title="Edit Client">
                    <i class="fas fa-pen"></i>
                </button>
                <a href="?delete=<?= $row['id'] ?>" class="action-icon del-icon" onclick="return confirm('Permanently remove this client?')" title="Delete Client">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
            <img src="../uploads/clients/<?= $row['client_logo'] ?>" alt="Logo">
            <h6 style="font-weight:700; color:var(--c-navy); margin:0;"><?= htmlspecialchars($row['client_name']) ?></h6>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div id="clientModal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle" style="margin-top:0; margin-bottom:25px; font-weight:700; color:var(--c-navy); text-transform:uppercase; font-size:16px;">Client Entry</h3>
        <form id="cForm" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="client_id" id="f_id">
            
            <div class="form-group">
                <label>Client / Brand Name</label>
                <input type="text" name="client_name" id="f_name" required>
            </div>
            
            <div class="form-group">
                <label id="logoLabel">Brand Logo</label>
                <input type="file" name="client_logo" id="f_logo">
                <small id="logoHint" style="display:none; color:#999; margin-top:5px;">Leave empty to keep existing logo.</small>
            </div>

            <div class="form-group">
                <label>About Client / Testimonial</label>
                <textarea name="client_details" id="f_details" rows="4" required></textarea>
            </div>
            
            <button type="submit" name="add_client" id="btnSubmit" class="save-btn">Save Client Profile</button>
            <p onclick="closeModal()" style="text-align:center; margin-top:20px; font-size:11px; color:#999; cursor:pointer; font-weight:700;">CANCEL</p>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('clientModal');
    const form = document.getElementById('cForm');
    const btn = document.getElementById('btnSubmit');

    function openAddModal() {
        form.reset();
        document.getElementById('modalTitle').innerText = "Register New Client";
        btn.innerText = "Add Client";
        btn.name = "add_client";
        document.getElementById('f_logo').required = true;
        document.getElementById('logoHint').style.display = "none";
        modal.style.display = "block";
    }

    function openEditModal(data) {
        form.reset();
        document.getElementById('modalTitle').innerText = "Update Client Details";
        btn.innerText = "Save Changes";
        btn.name = "update_client";
        
        document.getElementById('f_id').value = data.id;
        document.getElementById('f_name').value = data.client_name;
        document.getElementById('f_details').value = data.client_details;
        
        document.getElementById('f_logo').required = false;
        document.getElementById('logoHint').style.display = "block";
        modal.style.display = "block";
    }

    function closeModal() { modal.style.display = "none"; }
    window.onclick = function(e) { if(e.target == modal) closeModal(); }
</script>

</body>
</html>