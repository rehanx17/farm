<?php
session_start();
include 'db.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $_SESSION['username'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Farm Ease Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: url('https://placehold.co/1200x800/80e780/ffffff') no-repeat center center fixed; background-size: cover; display: flex; justify-content: center; align-items: center; height: 100vh; }
.card { background-color: rgba(255,255,255,0.9); padding: 20px; border-radius: 10px; }
</style>
</head>
<body>
<div class="card shadow">
    <h3 class="text-center mb-3">Admin Login</h3>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-success w-100">Login</button>
    </form>
</div>
</body>
</html>
