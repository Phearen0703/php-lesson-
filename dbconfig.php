<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("ការភ្ជាប់បរាជ័យ: " . $conn->connect_error);
}
?>
