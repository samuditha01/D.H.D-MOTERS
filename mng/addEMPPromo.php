<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["id"];
    $fname = $_POST["fname"];
    $cd = $_POST["cd"];
    $nd = $_POST["nd"];
    $csal = $_POST["csal"];
    $newsal = $_POST["newsal"];
    $date = $_POST["date"];
    $reason = $_POST["reason"];
    




    // Insert into database
    $sql = "INSERT INTO employee_promotion (id, firstName, currentDesignation, newDesignation, currentSalary,newSalary,date,reason) 
    VALUES ('$id','$fname','$cd','$nd','$csal','$newsal','$date','$reason')";
    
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
    <title> addEMPPromo</title>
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
            <a href="./humanresourse.php" class="active">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add EMP Promotion</h2>
            </div>
           <div> <P></P> <P> </P></div>
           <form class="form" action="" method="POST">
            <div class="form-group">
                <label for="employeeId">Employee ID:</label>
                <input type="text" id="employeeId" name="id" required>
            </div>
            <div class="form-group">
                <label for="employeeName">Employee Name:</label>
                <input type="text" id="employeeName" name="fname" required>
            </div>
            <div class="form-group">
                <label for="currentDesignation">Current Designation:</label>
                <input type="text" id="currentDesignation" name="cd" required>
            </div>
            <div class="form-group">
                <label for="newDesignation">New Designation:</label>
                <input type="text" id="newDesignation" name="nd" required>
            </div>
            <div class="form-group">
                <label for="currentSalary">Current Salary (Rs.):</label>
                <input type="number" id="currentSalary" name="csal" required>
            </div>
            <div class="form-group">
                <label for="newSalary">New Salary (Rs.):</label>
                <input type="number" id="newSalary" name="newsal" required>
            </div>
            <div class="form-group">
                <label for="effectiveDate">Effective Date:</label>
                <input type="date" id="effectiveDate" name="date" required>
            </div>
            <div class="form-group">
                <label for="reason">Reason for Promotion:</label>
                <textarea id="reason" name="reason" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <button type="submit">Submit Promotion</button>
                <button type="reset">Submit Promotion</button>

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
