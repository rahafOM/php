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

$message = ""; // متغير لعرض الرسائل

if(isset($_POST['register'])){
  $username = $_POST['username'];
  $email    = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role     = $_POST['role'];

  // فحص إذا الإيميل موجود مسبقًا
  $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

  if(mysqli_num_rows($check) > 0){
      // إيميل موجود
      $message = '<div class="alert alert-danger mt-3 w-50 text-center">Email already exists!</div>';
  } else {
      // رفع الصورة
      $photo = $_FILES['photo']['name'];
      move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo);

      // إدخال البيانات
      mysqli_query($conn, "INSERT INTO users(username,email,password,role,photo)
                           VALUES('$username','$email','$password','$role','$photo')");

      $message = '<div class="alert alert-success mt-3 w-50 text-center">User registered successfully!</div>';
  }
}
?>
<div class="d-flex flex-column align-items-center">
<form method="POST" enctype="multipart/form-data" class="box p-4 rounded" style="width:600px; height: 550px;">
<h3 class="text-center mb-4" style="color:rgb(26, 25, 24) ; font-size: 100px;">Register</h3>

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

<!-- عرض الرسالة تحت البوكس -->
<?php echo $message; ?>
</div>
</body>
</html>
