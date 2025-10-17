<?php
include 'db.php';
$result = $conn->query("SELECT * FROM diseases ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Farm Ease - Crop Diseases</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.card img { object-fit: cover; height: 150px; width: 100%; }
</style>
</head>
<body>
<div class="container my-5">
    <h2 class="text-success mb-4">Crop Diseases</h2>
    <div class="row">
        <?php while($row = $result->fetch_assoc()) { ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['disease_name']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['disease_name']) ?></h5>
                    <p><strong>Crops:</strong> <?= htmlspecialchars($row['crop']) ?></p>
                    <p><strong>Type:</strong> <?= htmlspecialchars($row['disease_type']) ?></p>
                    <p><strong>Symptoms:</strong> <?= htmlspecialchars($row['symptoms']) ?></p>
                    <p><strong>Solution:</strong> <?= htmlspecialchars($row['solution']) ?></p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
