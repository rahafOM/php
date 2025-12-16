<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


  if($user && password_verify($password, $user['password'])){
    $_SESSION['user'] = $user;
    if($user['role']=="admin"){
      header("Location: dashboard.php");
    }else{
      header("Location: user_email.php");
    }
  }else{
    echo "<script>alert('Wrong Email or Password');window.location='index.php'</script>";
  }
}
?>