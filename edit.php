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
$result = $conn->query("SELECT * FROM form WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['firstname'];
    $last = $_POST['lastname'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $degree = $_POST['degree'];
    $branch = $_POST['branch'];
    $district = $_POST['district'];
    $nationality = $_POST['nationality'];
   

    $sql = "UPDATE form SET 
        firstname='$first', lastname='$last', email='$email', dob='$dob',
        gender='$gender', contact='$contact', degree='$degree',
        branch='$branch', district='$district', nationality='$nationality'
        WHERE id=$id";


    if ($conn->query($sql) === TRUE) {
        $alert = "Record updated successfully.";
        $alertType = "success";
        // optionally you can reload or redirect after some seconds with JS
    } else {
        $alert = "Error updating record: " . $conn->error;
        $alertType = "error";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
<style>
.alert-overlay {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0,0,0,0.4);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.alert-box {
  background: white;
  padding: 20px 30px;
  border-radius: 8px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.3);
  max-width: 90%;
  width: 350px;
  text-align: center;
}



.alert-error {
  border-left: 6px solid #dc3545;
}

.alert-box p {
  font-size: 18px;
  margin: 0 0 20px;
  color: #333;
}

.alert-box button {
  background-color: #007bff;
  color: white;
  border: none;
  padding: 8px 25px;
  font-size: 16px;
  border-radius: 5px;
  cursor: pointer;
}

.alert-box button:hover {
  background-color: #0056b3;
}
</style>

<h1>Student Registration Form</h1>

<form action="edit.php?id=<?= $id ?>" method="POST">
    <table>
        <tr>
            <td>
                <label for="fname">First Name</label>
                <input type="text" name="firstname" id="firstname"  value="<?= $row['firstname'] ?>" required>
            </td>
            <td>
                <label for="lname">Last Name</label>
                <input type="text" name="lastname" id="lastname"  value="<?= $row['lastname'] ?>" required>
            </td>
        </tr>

        <tr>
            <td>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?= $row['email'] ?>" required>
            </td>
            <td>
                <label for="dob">Date of Birth</label>
                <input type="date" name="dob" id="dob"  value="<?= $row['dob'] ?>" required>
            </td>
        </tr>

        <tr>
            <td>
                <label style="margin-bottom:20px;">Gender</label>
              <input type="radio" name="gender" value="Male" <?= $row['gender'] == "Male" ? "checked" : "" ?> required> Male
<input type="radio" name="gender" value="Female" <?= $row['gender'] == "Female" ? "checked" : "" ?> required> Female

            </td>
            <td>
                <label for="contact">Contact Number</label>
                <input type="tel" name="contact" id="contact" pattern="[0-9]{10}" value="<?= $row['contact'] ?>" required>
            </td>
        </tr>

        <tr>
            <td>
              <label for="degree">Degree</label>
                <input type="text" name="degree" id="degree" value="<?= $row['degree'] ?>" required>
            </td>
            <td>
                <label for="branch">Branch</label>
                <input type="text" name="branch" id="branch" value="<?= $row['branch'] ?>" required>
            </td>
        </tr>

        <tr>
            <td>
                <label for="district">District</label>
                <input type="text" name="district" id="district" value="<?= $row['district'] ?>" required>
            </td>
            <td>
                <label for="nationality">Nationality</label>
                <input type="text" name="nationality" id="nationality" value="<?= $row['nationality'] ?>" required>
            </td>
        </tr>

        <tr>
            <td colspan="2" style="text-align: center;">
               <input type="submit" value="Update">
            </td>
        </tr>
    </table>
</form>

<?php if (isset($alert) && $alert): ?>
<div class="alert-overlay" id="customAlert">
  <div class="alert-box <?= $alertType == 'success' ? 'alert-success' : 'alert-error' ?>">
    <p><?= htmlspecialchars($alert) ?></p>
    <button onclick="closeAlert()">OK</button>
  </div>
</div>

<script>
  function closeAlert() {
    document.getElementById('customAlert').style.display = 'none';
    <?php if ($alertType == 'success'): ?>
      window.location.href = 'view.php';
    <?php endif; ?>
  }
</script>
<?php endif; ?>
</body>
</html>

