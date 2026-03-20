<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lname = $_POST["lname"];
    $amount = $_POST["amount"];
    $term = $_POST["term"];
    $rate = $_POST["rate"];
    $sdate = $_POST["sdate"];
    $edate = $_POST["edate"];
    $oname = $_POST["oname"];
    $ophn = $_POST["ophn"];
    $address = $_POST["address"];
    $mid = $_POST["mid"];


    // Insert into database
    $sql = "INSERT INTO business_loans (loanName, amount, term, rate,startDate,endDate,ownerName,ownerContact,details,empId) 
    VALUES ('$lname','$amount','$term','$rate','$sdate','$edate','$oname','$ophn','$address','$mid')";
    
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
    <title> BusinessLoan</title>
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
            <a href="./financial.php" class="active">Financial</a>
            <a href="./humanresourse.php" >Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add Loans</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
              
            <form action="" method="POST" class="form">
                    <!-- Loan Name -->
                    <div class="form-group">
                        <label for="loanName">Loan Name:</label>
                        <input type="text" id="loanName" name="lname" placeholder="Enter Loan Name" required>
                    </div>

                    <!-- Loan Amount -->
                    <div class="form-group">
                        <label for="loanAmount">Loan Amount (in LKR):</label>
                        <input type="number" id="loanAmount" name="amount" placeholder="Enter Loan Amount" required>
                    </div>

                    <!-- Loan Term -->
                    <div class="form-group">
                        <label for="loanTerm">Loan Term (in months):</label>
                        <input type="number" id="loanTerm" name="term" placeholder="Enter Loan Term" required>
                    </div>

                    <!-- Interest Rate -->
                    <div class="form-group">
                        <label for="interestRate">Interest Rate (Annual %):</label>
                        <input type="number" id="interestRate" name="rate" placeholder="Enter Interest Rate" step="0.01" required>
                    </div>

                    <!-- Start Date -->
                    <div class="form-group">
                        <label for="startDate">Start Date:</label>
                        <input type="date" id="startDate" name="sdate" required>
                    </div>

                    <!-- End Date -->
                    <div class="form-group">
                        <label for="endDate">End Date:</label>
                        <input type="date" id="endDate" name="edate" required>
                    </div>

                    <!-- Owner's Name -->
                    <div class="form-group">
                        <label for="ownerName">Owner's Name:</label>
                        <input type="text" id="ownerName" name="oname" placeholder="Enter Owner's Name" required>
                    </div>

                    <!-- Contact Number -->
                    <div class="form-group">
                        <label for="contactNumber">Contact Number:</label>
                        <input type="tel" id="contactNumber" name="ophn" placeholder="Enter Contact Number" required>
                    </div>

                    <!-- Business Address -->
                    <div class="form-group">
                        <label for="businessAddress">Business Address:</label>
                        <textarea id="businessAddress" name="address" placeholder="Enter Business Address" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="loanName">Your Manager ID:</label>
                        <input type="text" id="mid" name="mid" placeholder="EMPF-XXX" required>
                    </div>

                    <!-- Submit and Reset Buttons -->
                    <div class="form-group">
                        <button type="submit">Submit Loan</button>
                        <button type="reset">Reset</button>
                    </div>
                </form>
              
                <br><br>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
