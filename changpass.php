<?php
session_start();
include('db.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.html");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f6fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .form-container {
        background: white;
        padding: 25px;
        width: 380px;
        border-radius: 10px;
        box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
        text-align: left;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    a {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
    }
</style>
</head>
<body>
<div class="form-container">
    <h2>Change Password</h2>
    <form action="change_password.php" method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label>New Password:</label>
        <input type="password" name="newpass" required>
        <button type="submit" class="btn btn-primary w-100 mt-3">Update</button>
    </form>
    <a href="admin_dashboard.php" class="btn btn-secondary w-100 mt-2">Back</a>
</div>
</body>
</html>
<?php
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id   = (int)$_POST['id'];
    $pass = $_POST['newpass'];
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $pass, $id);
    if ($stmt->execute()) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>