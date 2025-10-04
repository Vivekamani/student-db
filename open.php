<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM form WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Student Details</h1>

<table>
    <tr>
        <th>First Name</th>
        <td><?php echo $row['firstname']; ?></td>
    
    
        <th>Last Name</th>
        <td><?php echo $row['lastname']; ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo $row['email']; ?></td>
   
        <th>Date of Birth</th>
        <td><?php echo $row['dob']; ?></td>
    </tr>
    <tr>
        <th>Gender</th>
        <td><?php echo $row['gender']; ?></td>
    
        <th>Contact</th>
        <td><?php echo $row['contact']; ?></td>
    </tr>
    <tr>
        <th>Degree</th>
        <td><?php echo $row['degree']; ?></td>
   
        <th>Branch</th>
        <td><?php echo $row['branch']; ?></td>
    </tr>
    <tr>
        <th>District</th>
        <td><?php echo $row['district']; ?></td>
    
        <th>Nationality</th>
        <td><?php echo $row['nationality']; ?></td>
    </tr>
    
</table>

<div style="text-align:center; margin-top:15px;">
    <a href="view.php">
        <button type="button">Back to Records</button>
    </a>
</div>

</body>
</html>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 20px;
        padding: 20px;
    }

    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }

   table {
    width: 90%;
    margin: 30px auto; 
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
    height: 60vh;
}

th, td {
    padding: 20px 15px; 
    text-align: left;
    width: 15%;
      border-bottom: 1px solid #ddd;
      vertical-align: middle;
}

tr:nth-child(even) {
    background-color: #f9f9f9;

}

tr:last-child td {
    border-bottom: none;
     width: 45%;
}

    

    button {
        padding: 8px 15px;
        background-color: #2ecc71;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    button:hover {
        background-color: #27ae60;
    }

    .back-btn {
        text-align: center;
        margin-top: 20px;
    }
</style>

        <?php
    } else {
        echo "No record found.";
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>



