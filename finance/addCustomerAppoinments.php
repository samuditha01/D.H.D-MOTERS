
<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nic = $_POST["nic"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $vehicleno = $_POST["vehicleno"];
    $phone = $_POST["phone"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $reason = $_POST["reason"];
    $vehiclename = $_POST["vehiclename"];
    $status = $_POST["status"];

   


    // Insert into database
    $sql = "INSERT INTO customer_appoinments (nic, firstName, lastName, vehicleNo, phone,date,time,reason,vehicleModel,status) 
    VALUES ('$nic','$fname','$lname','$vehicleno','$phone','$date','$time','$reason','$vehiclename','$status')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data Added Successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> addCustomerAppoinment</title>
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
            <a href="./customer.php" class="active">Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" >Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Customer Appoinment</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form action="" method="POST" class="form">
                    <div class="form-group">
                        <label for="firstName">First Name:</label>
                        <input type="text" id="firstname" name="fname" placeholder="Enter First name" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name:</label>
                        <input type="text" id="lastname" name="lname" placeholder="Enter Last name" required>
                    </div>
                    <div class="form-group">
                        <label for="experience"> Customer NIC:</label>
                        <input type="text" id="empcount" name="nic" placeholder=" Enter Customer NIC" min="" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Vehicle Number:</label>
                        <input type="text" id="phone" name="vehicleno" placeholder="Enter Vehicle number" required>
                    </div>
                   
                   
                    
                    <div class="form-group">
                        <label for="experience"> Phone Number </label>
                        <input type="number" id="empcount" name="phone" placeholder=" Enter Phone Number" min="" required>
                    </div>
                    <div class="form-group">
                        <label for="appointmentDate">Appointment Date:</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="appointmentTime">Appointment Time:</label>
                        <input type="time" id="time" name="time" required>
                    </div>
                   

                    <div class="form-group">
                        <label for="phone">Reason:</label>
                        <input type="text" id="phone" name="reason" placeholder="Notes" >
                    </div>

                    <div class="form-group">
                        <label for="phone">Vehicle Name:</label>
                        <input type="text" id="phone" name="vehiclename" placeholder="Vahicle Brand And Model" >
                    </div>
                   
                   <div class="form-group"> <label for="serviceType">Status:</label>
        <select id="serviceType" name="status" required>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
          
        </select>
    </div>

                   
                    
                    <div class="form-group">
                        <button type="submit">Book</button>
                        <button type="reset">Reset</button>
                        <br><br>
                    </div>
                
            </form> <br><br>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
