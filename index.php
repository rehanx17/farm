<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Farm Ease</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Arial', sans-serif; }
.hero { background: url('https://placehold.co/1200x500/80e780/ffffff?text=Farm+Ease') center center no-repeat; background-size: cover; height: 500px; display: flex; justify-content: center; align-items: center; color: white; font-size: 3rem; font-weight: bold; text-shadow: 2px 2px 5px black; }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="#">🌱 Farm Ease</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="diseases.php">Crop Diseases</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Admin Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero">
    Welcome to Farm Ease
</div>

<div class="container text-center my-5">
    <h3 class="text-success mb-4">Explore Crop Diseases and Solutions</h3>
    <a href="diseases.php" class="btn btn-success btn-lg">View Diseases</a>
</div>
</body>
</html>
