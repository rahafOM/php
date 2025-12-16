<!DOCTYPE html>
<html lang="en">
<head>
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Text&display=swap" rel="stylesheet">
<style>
body {

    display:block;
}
.dashboard-box{
  background: #b5b5b5e7;
  padding: 35px;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

h2{
  color:rgba(54, 54, 53, 1);
  font-weight: bold;
  letter-spacing: 1px;
}

.btn-success{
  background: linear-gradient(135deg, #D4AF37, #BFA23A);
  border: none;
  color: #fff !important;
}

.btn-success:hover{
  background: linear-gradient(135deg, #BFA23A, #D4AF37);
}

.btn-danger{
  background: #8b0000;
  border: none;
  color: #fff !important;
}

.btn-warning{
  background: #C9A24D;
  border: none;
  color: #fff !important;
}

table{
  border-radius: 12px;
  overflow: hidden;
}
.table th{
  color: #141414ff;
  font-weight: 500;
  font-size: 25px;
}

.table td{
  vertical-align:middle;
  color: white;
  font-size: 20px !important;
}
.table {
  background-color: #757575ff !important;
}

.table thead tr,
.table tbody tr {
  background-color: #757575ff!important;
}

.table th,
.table td {
  background-color: #cec9c460 !important;
}


table img{
  border: 2px solid #383736ff;
  padding: 2px;
  width: 100px;
}
.badge{
  font-weight:400 !important ;
  padding: 10px !important;
  width: 100px !important;
  }

</style>
</head>

<body>

<?php
session_start();
include "db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "admin"){
  header("Location:index.php");
  exit();
}

$res = mysqli_query($conn,"SELECT * FROM users");
?>

<div class="container mt-5 dashboard-box">

<h2 class="mb-4">Admin Dashboard</h2>

<a href="adduser.php" class="btn btn-success mb-3">Add User</a>
<a href="logout.php" class="btn btn-danger mb-3 ms-2">Logout</a>

<table class="table table-hover">
  <thead>
    <tr>
      <th>ID</th>
      <th>Photo</th>
      <th>Username</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
  </thead>

  <tbody>
  <?php while($row = mysqli_fetch_assoc($res)){ ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td>
        <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" width="50" class="rounded-circle">
      </td>
      <td><?php echo htmlspecialchars($row['username']); ?></td>
      <td><?php echo htmlspecialchars($row['email']); ?></td>
      <td>
        <span class="badge bg-<?php echo ($row['role']=="admin") ? "dark" : "secondary"; ?>">
          <?php echo htmlspecialchars($row['role']); ?>
        </span>
      </td>
      <td>
        <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm "
           onclick="return confirm('Are you sure you want to delete this user?');">
           Delete
        </a>
      </td>
    </tr>
  <?php } ?>
  </tbody>
</table>

</div>

</body>
</html>
