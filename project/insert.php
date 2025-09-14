

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// insert.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library3";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("DB connect failed: " . $conn->connect_error);
}

// แสดงข้อมูลที่รับมา
var_dump($_POST);

// ทดสอบ insert แบบ prepared (แสดง error ด้วย)
$fullname = $_POST['fullname'] ?? null;
$email = $_POST['email'] ?? null;
$phone = $_POST['phone'] ?? null;
$class_no = $_POST['class_no'] ?? null;

if (!$fullname || !$email) {
    echo "กรุณากรอก fullname และ email";
    exit;
}

$stmt = $conn->prepare("INSERT INTO student (fullname, email, phone, class_no) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("ssss", $fullname, $email, $phone, $class_no);
if ($stmt->execute()) {
    echo "Insert OK, id=" . $stmt->insert_id;
} else {
    echo "Execute failed: " . $stmt->error;
}
$stmt->close();
$conn->close();
