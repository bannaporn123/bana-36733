<?php
// test_db.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo "DB connect failed: " . $conn->connect_error;
    exit;
}
echo "DB connected OK<br>";
$result = $conn->query("SELECT COUNT(*) AS c FROM student");
if ($result) {
    $row = $result->fetch_assoc();
    echo "student rows = " . $row['c'];
} else {
    echo "Query failed: " . $conn->error;
}
$conn->close();
