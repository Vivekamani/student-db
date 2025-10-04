<?php

include"connect.php"

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student form</title>
    <link rel=stylesheet href=style.css>
</head>
<body>

<form action="" method="POST">
        <div class="container">
         <h1>Student Form</h1>
         <table>
            <tr><td>
              <label >First Name:</label>
              <input  id="First Name" type="text" name="firstname" placeholder="Enter First Name" required >
              </td><td>
              <label >Last Name:</label>
               <input  id="Last Name" type="text" name="lastname" placeholder="Enter Last Name" required >
            </td></tr>
            <tr><td>
                <label >Email ID:</label>
               <input  id="email" type="text" name="email" placeholder="Enter Email" required >
               </td><td>
               <label >Date of Birth:</label>
                  <input type="date" id="dob" name="dob" required>
                  </td></tr>
                   <tr><td>
                        <label style="margin-bottom:20px;"  >Gender:</label>
                   <input type="radio" name="gender" value="Male" required> Male
                   <input type="radio" name="gender" value="Female" required> Female
                   <input type="radio" name="gender" value="Other" required> Other
                    </td><td>
                 <label>Contact Number:</label>
                 <input  id="contact" type="tel" name="contact" placeholder="Enter 10 Digit Number" required >
                  </td></tr>
                  <tr><td>
                      <label>Select Degree:</label>
                       <select name="degree" id="degree" required>
                           <option value="">--Select--</option>
                           <option value="B.E">B.E</option>
                           <option value="B.Tech">B.Tech</option>
                           <option value="M.Sc">M.Sc</option>
                           <option value="MBA">MBA</option>
                        </select>
                         </td><td>
                <label for="branch">Select Branch:</label>
                      <select name="branch" id="branch" required>
                         <option value="">--Select Branch--</option>
                         <option value="CSE">Computer Science (CSE)</option>
                         <option value="ECE">Electronics (ECE)</option>
                         <option value="EEE">Electrical (EEE)</option>
                         <option value="MECH">Mechanical (MECH)</option>
                         <option value="CIVIL">Civil Engineering</option>
                         <option value="IT">Information Technology</option>
                      </select>
                       </td></tr>
                        <tr><td>
                           <label for="district">Select District:</label>
                        <select name="district" id="district" required>
                           <option value="">--Select District--</option>
                           <option value="Salem">Salem</option>
                            <option value="Namakkal">Namakkal</option>
                           <option value="Erode">Erode</option>
                           <option value="Coimbatore">Coimbatore</option>
                           <option value="Dharmapuri">Dharmapuri</option>
                            <option value="Chennai">Chennai</option>
                          <option value="Madurai">Madurai</option>
                        </select>
                          </td><td>
                       <label for="nationality">Nationality:</label>
                         <input type="text" id="nationality" name="nationality" required placeholder="Enter Your Nationality">
                              </td></tr>

                              <tr > <td colspan="2" style="text-align: center;">
                             <a href='view.php'>
                              <button type="submit">submit</button></a> 
                          <button  type="reset">Cancel</button> 
                              </td></tr>
              </table>
        </div>
      </form>
</body>
</html>