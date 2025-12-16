<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:50%;
    border:3px solid #77736cff;
  }
  a,p{
    color: white !important;
  }
</style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<?php
session_start();
include "db.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "user"){
    header("Location:index.php");
    exit();
}

$username = $_SESSION['user']['username'];
$email    = $_SESSION['user']['email'];
$photo    = $_SESSION['user']['photo'];
$role     = $_SESSION['user']['role'];
?>

<div class="box p-4 text-center shadow">

  <img src="uploads/<?php echo htmlspecialchars($photo); ?>" alt="User Photo" class="mx-auto mb-3">

  <h4 style="color:rgb(26, 25, 24) ; font-size: 50px;"><?php echo htmlspecialchars($username); ?></h4>
  <p class="text-muted mb-2"><?php echo htmlspecialchars($email); ?></p>

  <span class="btn btn-light butt mb-2"><?php echo htmlspecialchars($role); ?></span>

  <a href="logout.php" class="btn btn-danger butt ">Logout</a>

</div>

</body>
</html>
