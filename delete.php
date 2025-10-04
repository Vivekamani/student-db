<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM form WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<script>
        alert('Record deleted successfully');
        window.location.href = 'view.php';
    </script>";
} else {
    echo "<script>
        alert('Error deleting record: " . $conn->error . "');
        window.location.href = 'view.php';
    </script>";
}

$conn->close();
?>
