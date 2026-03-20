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
    $gender = $_POST["gender"];
    $address = $_POST["address"];
    $hiredate = $_POST["hiredate"];
    $birthdate = $_POST["birthdate"];
    $dp = $_POST["dp"];
    $spec = $_POST["specs"];
    $nvq = $_POST["nvq"];

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert into employee table
        $sql1 = "INSERT INTO employee (empId, firstName, lastName, email, phone, gender, address, doh, dob, department) 
                VALUES ('$empid','$fname','$lname','$email','$phone','$gender','$address','$hiredate','$birthdate','$dp')";
        
        if (!$conn->query($sql1)) {
            throw new Exception("Error inserting into employee: " . $conn->error);
        }

        // Insert into repair_team table
        $sql2 = "INSERT INTO repair_team (empId, specialization, certifications) 
                VALUES ('$empid', '$spec', '$nvq')";
        
        if (!$conn->query($sql2)) {
            throw new Exception("Error inserting into repair_team: " . $conn->error);
        }

        // Commit transaction if both queries succeed
        $conn->commit();
        echo "<script>alert('Data Added Successfully to both tables');</script>";
    } catch (Exception $e) {
        // Rollback transaction if any error occurs
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> addNewRepairManager</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">


  
</head>
<body>

    <header>
        <h1>D.H.D MOTORS & PARTS</h1>
       
    </header>
    <div class="container">
        <aside class="sidebar">
            <h2>Menu</h2>
            <!-- <a href="./dashboard.html">Dashboard</a> -->
            <a href="./customer.php" >Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php" class="active">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Repair Team Member</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
            <form action="" method="POST" class="form">
                 

                <div class="form-group">
                           <label for="firstName">EMP ID:</label>
                           <input type="text" id="firstname" name="empid" placeholder="EMPR-XX" required>
                       </div>
                      
                       <div class="form-group">
                           <label for="firstName">First Name:</label>
                           <input type="text" id="firstname" name="fname" placeholder="Enter First name" required>
                       </div>
                       <div class="form-group">
                           <label for="lastName">Last Name:</label>
                           <input type="text" id="lastname" name="lname" placeholder="Enter Last name" required>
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
                               <select id="financegender" name="gender" required>
                                   <option value="Male">Male</option>
                                   <option value="Female">Female</option>
                               </select> <br><br>
                       <div class="form-group">
                           <label for="address">Address:</label>
                           <textarea id="address" name="address" placeholder="Enter address" rows="4" required></textarea>
                       </div>
                       <div class="form-group">
                           <label for="employeeID"> Date of hire:</label>
                           <input type="date" id="employeeID" name="hiredate" placeholder="Enter hire date" required>
                       </div>
                       <div class="form-group">
                           <label for="employeeID"> Date of birth:</label>
                           <input type="date" id="employeeID" name="birthdate" placeholder="Enter hire birth" required>
                       </div>

                       <div class="form-group">
                        <label for="department">Department :</label>
                        <select id="department" name="dp">
                           
                            <option value="Repair ">Repair Operation</option>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="position">Specialization:</label>
                        <select id="specs" name="specs" required>
                            <option value="ac">AC</option>
                            <option value="mechanic">Mechanic</option>
                            <option value="paint">Paint</option>

                        </select> <br><br>
                        <div class="form-group">
                           <label for="lastName">Certifications:</label>
                           <input type="text" id="nvq" name="nvq" placeholder="NVQ" required>
                       </div>
                   
                  
                    
                    <div class="form-group">
                        <button type="submit">Add Member</button>
                        <button type="reset">Reset</button>
                        <br><br>
                    </div>
             </form>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
