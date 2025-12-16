<?php
include "db.php";

$id = $_GET['id'];
$role = $_POST['role'];
mysqli_query($conn, "DELETE FROM users WHERE id=$id and role != 'admin'");

header("Location: dashboard.php");
?>