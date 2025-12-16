<?php
include "db.php";

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {

  $username = $_POST['username'];
  $email    = $_POST['email'];
  $role     = $_POST['role'];

  // ====== تعديل الباسوورد (اختياري) ======
  if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password='$password' WHERE id=$id");
  }

  // ====== تعديل الصورة (اختياري) ======
  if (!empty($_FILES['photo']['name'])) {
    $photo = time() . "_" . $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/$photo");
    mysqli_query($conn, "UPDATE users SET photo='$photo' WHERE id=$id");
  }

  // ====== تحديث البيانات الأساسية ======
  mysqli_query($conn, "UPDATE users SET 
    username='$username',
    email='$email',
    role='$role'
    WHERE id=$id
  ");

  header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./style.css">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<form method="POST" enctype="multipart/form-data"
      class="p-4 bg-white rounded shadow"
      style="width:600px">

  <h3 class="text-center mb-4">UPDATE USER</h3>

  <!-- الصورة الحالية -->
  <div class="text-center mb-3">
    <img src="uploads/<?= $user['photo'] ?>" width="100" class="rounded-circle">
  </div>

  <!-- تغيير الصورة -->
  <input type="file" class="form-control mb-3" name="photo">

  <input class="form-control mb-2" name="username"
         value="<?= $user['username'] ?>" required>

  <input class="form-control mb-2" name="email"
         value="<?= $user['email'] ?>" required>

  <!-- باسوورد جديد -->
  <input type="password" class="form-control mb-3"
         name="password" placeholder="New Password (optional)">

  <select class="form-select mb-3" name="role">
    <option value="admin" <?= $user['role']=="admin"?"selected":"" ?>>Admin</option>
    <option value="user" <?= $user['role']=="user"?"selected":"" ?>>User</option>
  </select>

  <button class="btn btn-primary w-100" name="update">Update</button>

</form>

</body>
</html>