<?php
include 'db.php';
session_start();

// --- ADD DISEASE ---
if(isset($_POST['add'])) {
    $name = $_POST['disease_name'];
    $crop = $_POST['crop'];
    $type = $_POST['disease_type'];
    $symptoms = $_POST['symptoms'];
    $solution = $_POST['solution'];

    // Handle file upload
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $sql = "INSERT INTO diseases (disease_name, crop, disease_type, symptoms, solution, image_url)
            VALUES ('$name', '$crop', '$type', '$symptoms', '$solution', '$image')";
    $conn->query($sql);
    header("Location: admin.php");
    exit();
}

// --- DELETE DISEASE ---
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM diseases WHERE id=$id");
    header("Location: admin.php");
    exit();
}

// --- UPDATE DISEASE ---
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['disease_name'];
    $crop = $_POST['crop'];
    $type = $_POST['disease_type'];
    $symptoms = $_POST['symptoms'];
    $solution = $_POST['solution'];

    // Handle image upload (optional)
    $image = $_POST['current_image'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $sql = "UPDATE diseases SET 
                disease_name='$name', crop='$crop', disease_type='$type',
                symptoms='$symptoms', solution='$solution', image_url='$image'
            WHERE id=$id";
    $conn->query($sql);
    header("Location: admin.php");
    exit();
}

// --- FETCH ALL DISEASES ---
$result = $conn->query("SELECT * FROM diseases ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Farm Ease Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { padding-top: 70px; background-color: #f8f9fa; font-family: 'Arial', sans-serif; }
.navbar { border-bottom: 3px solid #146c43; }
.table th, .table td { text-align: center; vertical-align: middle; }
.badge { font-size: 0.9em; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="#">🌱 Farm Ease Admin</a>
<ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <a href="index.php" target="_blank" class="btn btn-outline-light btn-sm rounded-pill">View Site</a>
    </li>
</ul>
</div>
</nav>

<main class="container my-5">
<h2 class="text-success mb-4">Manage Crop Diseases</h2>

<!-- ADD FORM -->
<div class="card mb-5 shadow-sm">
<div class="card-header bg-success text-white">Add New Disease</div>
<div class="card-body">
<form method="POST" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-4"><input type="text" name="disease_name" class="form-control" placeholder="Disease Name" required></div>
<div class="col-md-4"><input type="text" name="crop" class="form-control" placeholder="Affected Crops" required></div>
<div class="col-md-4">
<select name="disease_type" class="form-select" required>
<option value="">Select Type</option>
<option>Fungal</option>
<option>Bacterial</option>
<option>Deficiency</option>
<option>Viral</option>
<option>Other</option>
</select>
</div>
</div>
<div class="row g-3 mt-3">
<div class="col-md-6"><textarea name="symptoms" class="form-control" placeholder="Symptoms" required></textarea></div>
<div class="col-md-6"><textarea name="solution" class="form-control" placeholder="Solution" required></textarea></div>
</div>
<div class="row g-3 mt-3">
<div class="col-md-6"><input type="file" name="image" class="form-control" accept="image/*"></div>
<div class="col-md-6 d-flex align-items-end">
<button type="submit" name="add" class="btn btn-success w-100">Add Disease</button>
</div>
</div>
</form>
</div>
</div>

<!-- DISEASE TABLE -->
<div class="card shadow-sm">
<div class="card-header bg-success text-white">Existing Diseases</div>
<div class="card-body p-0">
<table class="table table-striped table-hover mb-0">
<thead class="table-success">
<tr>
<th>#</th><th>Disease</th><th>Crops</th><th>Type</th><th>Symptoms</th><th>Solution</th><th>Image</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['disease_name']) ?></td>
<td><?= htmlspecialchars($row['crop']) ?></td>
<td><span class="badge bg-info"><?= htmlspecialchars($row['disease_type']) ?></span></td>
<td><?= htmlspecialchars($row['symptoms']) ?></td>
<td><?= htmlspecialchars($row['solution']) ?></td>
<td>
<?php if($row['image_url'] != ''): ?>
<img src="<?= htmlspecialchars($row['image_url']) ?>" width="100" height="60" style="object-fit:cover;">
<?php endif; ?>
</td>
<td>
<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal<?= $row['id'] ?>">Update</button>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this disease?')">Delete</a>
</td>
</tr>

<!-- Update Modal -->
<div class="modal fade" id="updateModal<?= $row['id'] ?>" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<form method="POST" enctype="multipart/form-data">
<div class="modal-header bg-success text-white">
<h5 class="modal-title">Update Disease</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<input type="hidden" name="current_image" value="<?= $row['image_url'] ?>">
<div class="row g-3">
<div class="col-md-4"><input type="text" name="disease_name" value="<?= htmlspecialchars($row['disease_name']) ?>" class="form-control" required></div>
<div class="col-md-4"><input type="text" name="crop" value="<?= htmlspecialchars($row['crop']) ?>" class="form-control" required></div>
<div class="col-md-4">
<select name="disease_type" class="form-select" required>
<option <?= $row['disease_type']=='Fungal'?'selected':'' ?>>Fungal</option>
<option <?= $row['disease_type']=='Bacterial'?'selected':'' ?>>Bacterial</option>
<option <?= $row['disease_type']=='Deficiency'?'selected':'' ?>>Deficiency</option>
<option <?= $row['disease_type']=='Viral'?'selected':'' ?>>Viral</option>
<option <?= $row['disease_type']=='Other'?'selected':'' ?>>Other</option>
</select>
</div>
</div>
<div class="row g-3 mt-3">
<div class="col-md-6"><textarea name="symptoms" class="form-control" required><?= htmlspecialchars($row['symptoms']) ?></textarea></div>
<div class="col-md-6"><textarea name="solution" class="form-control" required><?= htmlspecialchars($row['solution']) ?></textarea></div>
</div>
<div class="row g-3 mt-3">
<div class="col-md-6"><input type="file" name="image" class="form-control" accept="image/*"></div>
<?php if($row['image_url'] != ''): ?>
<div class="col-md-6"><img src="<?= htmlspecialchars($row['image_url']) ?>" width="100" height="60" style="object-fit:cover;"></div>
<?php endif; ?>
</div>
</div>
<div class="modal-footer">
<button type="submit" name="update" class="btn btn-primary">Save Changes</button>
</div>
</form>
</div>
</div>
</div>

<?php } ?>
</tbody>
</table>
</div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
