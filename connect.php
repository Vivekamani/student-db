<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$first = $_POST['firstname'] ?? '';
$last = $_POST['lastname'] ?? '';
$email = $_POST['email'] ?? '';
$dob = $_POST['dob'] ?? '';
$gender = $_POST['gender'] ?? '';
$contact = $_POST['contact'] ?? '';
$degree = $_POST['degree'] ?? '';
$branch = $_POST['branch'] ?? '';
$district = $_POST['district'] ?? '';
$nationality = $_POST['nationality'] ?? '';

if (!empty($first) && !empty($last) && !empty($email) && !empty($dob) &&
    !empty($gender) && !empty($contact) && !empty($degree) &&
    !empty($branch) && !empty($district) && !empty($nationality)) {

    $sql = "INSERT INTO form (firstname, lastname, email, dob, gender, contact, degree, branch, district, nationality)
            VALUES ('$first', '$last', '$email', '$dob', '$gender', '$contact', '$degree', '$branch', '$district', '$nationality')";

 if ($conn->query($sql) === TRUE) {
    echo "<script>
        alert('Upload Successful');
        window.location.href='view.php';
    </script>";
} else {
    echo "<script>
        alert('Error: " . $conn->error . "');
        window.location.href='index.php';
    </script>";
}

    }
    $conn->close();
?>





