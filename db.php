<?php
$conn = mysqli_connect("localhost", "root", "", "users_system");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
    // اذا فشل الاتصال بقاعدة البيانات يرسل للسيرفر تنبيه
}
?>