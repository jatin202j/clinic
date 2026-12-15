<?php
$conn = new mysqli("127.0.0.1", "root", "", "clinic_db", 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
