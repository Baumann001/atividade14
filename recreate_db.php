<?php
$servername = "localhost";
$username = "root";
$password = "root";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = file_get_contents('db.sql');

if ($conn->multi_query($sql)) {
    echo "Database and tables created successfully.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
