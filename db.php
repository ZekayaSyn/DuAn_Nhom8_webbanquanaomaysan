<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "qlbanquanao1";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
//echo "Kết nối thành công";
$conn->set_charset("utf8");
?>