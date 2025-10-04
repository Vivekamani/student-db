<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM form";
$result = $conn->query($sql);

// Add Font Awesome link and CSS
echo "
<head>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
        }
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            margin: auto;
            margin-bottom: 15px;
        }
        h1 {
            color: #333;
            text-align:center;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 90%;
            background: white;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }
        th {
            background-color: #afa54cff;
            color: white;
        }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:nth-child(odd) { background-color: #ffffff; }
        button {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.9;
        }
    </style>
</head>
";


echo "<h1 style='text-align: center; margin-bottom: 10px;'>Student Records</h1>";
echo "<div style='text-align: right; margin-bottom: 10px; margin-right:100px;'>
        <a href='index.php' style='text-decoration:none;'>
        <button style='background-color: green; font-size:15px;'><i class='fa fa-plus'></i> Add</button>
    </a>
</div>
";

echo "<table>";
echo "<tr>
        <th>ID</th><th>Name</th><th>Email</th><th>DOB</th><th>Gender</th>
        <th>Contact</th><th>Degree</th><th>Branch</th><th>District</th>
        <th>Nationality</th>  <th>Actions</th>
      </tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['firstname']} {$row['lastname']}</td>
                <td>{$row['email']}</td>
                <td>{$row['dob']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['contact']}</td>
                <td>{$row['degree']}</td>
                <td>{$row['branch']}</td>
                <td>{$row['district']}</td>
                <td>{$row['nationality']}</td>
                <td>
                    <a href='open.php?id={$row['id']}' style='text-decoration:none;'>
                        <button style='background-color: blue;  border-radius:15px;'><i class='fa fa-eye'></i> </button>
                    </a>
                    <a href='edit.php?id={$row['id']}' style='text-decoration:none;'>
                        <button style='background-color: orange;  border-radius:15px;'><i class='fa fa-edit'></i></button>
                    </a>
                    <a href='delete.php?id={$row['id']}' style='text-decoration:none;' onclick='return confirm(\"Are you sure you want to delete this record?\");'>
                        <button style='background-color: red; border-radius:15px;'><i class='fa fa-trash'></i></button>
                    </a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='11'>No records found</td></tr>";
}

echo "</table>";
$conn->close();
?>
