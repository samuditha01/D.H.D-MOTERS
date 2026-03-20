<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $empid = $_POST["empid"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $spec = $_POST["spec"];
    $gender = $_POST["gender"];
    $address = $_POST["address"];
    $hiredate = $_POST["hiredate"];
    $birthdate = $_POST["birthdate"];
    $rsr = $_POST["rsr"];





    // Insert into database
    $sql = "INSERT INTO emp (empid, fname, lname, email, phone,position,spec,gender,address,doh,dob,rsr) 
    VALUES ('$empid','$fname','$lname','$email','$phone','$position','$spec','$gender','$address','$hiredate','$birthdate','$rsr')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data Added Successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>







<form action="add_finance_manager.php" method="POST" class="form">
                   
                   <div class="form-group">
                       <label for="firstName">EMP ID:</label>
                       <input type="text" id="firstname" name="firstname" placeholder="STM-XX" required>
                   </div>
                   <div class="form-group">
                       <label for="firstName">First Name:</label>
                       <input type="text" id="firstname" name="firstname" placeholder="Enter First name" required>
                   </div>
                   <div class="form-group">
                       <label for="lastName">Last Name:</label>
                       <input type="text" id="lastname" name="lastname" placeholder="Enter Last name" required>
                   </div>
                   <div class="form-group">
                       <label for="email">Email Address:</label>
                       <input type="email" id="email" name="email" placeholder="Enter email address" required>
                   </div>
                   <div class="form-group">
                       <label for="phone">Phone Number:</label>
                       <input type="tel" id="phone" name="phone" placeholder="Enter phone number" pattern="[0-9]{10}" required>
                   </div>
                   
                       <div class="form-group">
                           <label for="position">Gender:</label>
                           <select id="financegender" name="financegender" required>
                               <option value="male">Male</option>
                               <option value="female">Female</option>
                           </select> <br><br>
                   <div class="form-group">
                       <label for="address">Address:</label>
                       <textarea id="address" name="address" placeholder="Enter address" rows="4" required></textarea>
                   </div>
                   <div class="form-group">
                       <label for="employeeID"> Date of hire:</label>
                       <input type="date" id="employeeID" name="employeeID" placeholder="Enter hire date" required>
                   </div>
                   <div class="form-group">
                       <label for="employeeID"> Date of birth:</label>
                       <input type="date" id="employeeID" name="employeeID" placeholder="Enter hire birth" required>
                   </div>
                   <div class="form-group">
                       <label for="position">Specialization:</label>
                       <select id="financegender" name="financegender" required>
                        option value="ac">Inventory</option>
                           <option value="macanic">Warehouse</option>

                       </select> <br><br>
                   <div class="form-group">
                       <label for="experience">Inventory Accurate Rate%:</label>
                       <input type="number" id="empcount" name="empcount" placeholder=" Inventory Accurate Rate" min="0" required>
                   </div>
                 
                   
                   <div class="form-group">
                       <button type="submit">Add Manager</button>
                       <button type="reset">Reset</button>
                       <br><br>
                   </div>
           </div>
               </form>