<!DOCTYPE html>
<html lang="en">
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<?php
include "db.php";

function clean_input($data){
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {

    $username = clean_input($_POST['username']);
    $email    = clean_input($_POST['email']);
    $password = $_POST['password'];
    $role     = clean_input($_POST['role']);

    $allowed_roles = ['admin','user'];
    if (!in_array($role, $allowed_roles)) {
        die("Invalid role");
    }

    /* ===== فحص الإيميل ===== */
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {

        $message = '<div class="alert alert-danger mt-3 w-50 text-center">
                      Email already exists!
                    </div>';

    } else {

        /* ===== تشفير الباسورد ===== */
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        /* ===== رفع الصورة ===== */
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0) {
            die("Photo upload error");
        }

        $allowed_ext = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            die("Invalid image type");
        }

        $photo_name = "user_" . time() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo_name);

        /* ===== إدخال البيانات ===== */
        $stmt = $conn->prepare(
            "INSERT INTO users (username,email,password,role,photo)
             VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param("sssss", $username, $email, $hashed_pass, $role, $photo_name);

        if ($stmt->execute()) {
            // ✅ تحويل بعد النجاح
            header("Location: dashboard.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger mt-3">'.$stmt->error.'</div>';
        }
    }
}
?>


<div class="d-flex flex-column align-items-center">
<form method="POST" enctype="multipart/form-data" class="box p-4 rounded" style="width:600px; height: 550px;">
<h3 class="text-center mb-4" style="color:rgb(26, 25, 24) ; font-size: 100px;">ADD USER</h3>

<input class="form-control mb-2" type="text" name="username" placeholder="Username" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

<select class="form-select mb-2" name="role">
  <option value="admin">Admin</option>
  <option value="user">User</option>
</select>

<input class="form-control mb-3" type="file" name="photo" required>
<button class="btn btn-light butt" name="register" type="submit">Create</button>
<a href="index.php" class="d-block text-center mt-2">Back</a>
</form>

</div>
</body>
</html>
