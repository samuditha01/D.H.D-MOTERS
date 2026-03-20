<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST["type"];
    $sdate = $_POST["sdate"];
    $edate = $_POST["edate"];
    $fid = $_POST["fid"];
    $dp = $_POST["dp"];
    $income = $_POST["income"];
    $expenses = $_POST["expenses"];
    $profit = $_POST["profit"];
    $roi = $_POST["roi"];
    

    // Insert into database
    $sql = "INSERT INTO financemanager_report (reportType, startDate, endDate, employerId, department,grossIncome,operatingExpenses,netProfit,roi) 
    VALUES ('$type','$sdate','$edate','$fid','$dp','$income','$expenses','$profit','$roi')";
    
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
    <title> addFinanceManagerReport</title>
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
                <h2>Add Finance Report</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form action="" method="POST" class="form">
                    <!-- Report Type -->
                    <div class="form-group">
                        <label for="reportType">Report Type:</label>
                        <select id="reportType" name="type" required>
                            <option value="Weekly report">Weekly Report</option>
                            <option value="monthly report">Monthly Report</option>
                            <option value="year End Report">Year End Report</option>

                        </select>
                    </div>
    
                    <!-- Date Range -->
                    <div class="form-group">
                        <label for="startDate">Start Date:</label>
                        <input type="date" id="startDate" name="sdate" required>
                    </div>
                    <div class="form-group">
                        <label for="endDate">End Date:</label>
                        <input type="date" id="endDate" name="edate" required>
                    </div>
    
                    <!-- Finance Manager ID -->
                    <div class="form-group">
                        <label for="financeManagerID">Your Finance Manager ID:</label>
                        <input type="text" id="financeManagerID" name="fid" placeholder="EMPF-XXX" required>
                    </div>
    
                    <!-- Department Filter (optional) -->
                    <div class="form-group">
                        <label for="department">Department :</label>
                        <select id="department" name="dp">
                            <option value="">All Departments</option>
                            <option value="Sales">Sales</option>
                            <option value="Stock">Stock</option>
                            <option value="Repair Oparation">Repair Oparation</option>
                            <option value="HR">HR</option>
                            <option value="Finance">Finance</option>



                        </select>
                    </div>
    

                    <div class="form-group">
                        <label for="grossMargin">Gross Income <label>
                        <input type="number" step="0.1" id="grossMargin" name="income" required><br>
            
                        <label for="operatingMargin">Operating Expenses :</label>
                        <input type="number" step="0.1" id="operatingMargin" name="expenses" required><br>
            
                        <label for="netProfitMargin">Net Profit :</label>
                        <input type="number" step="0.1" id="netProfitMargin" name="profit" required><br>
            
            
                        <label for="roi">Return on Investment (%):</label>
                        <input type="number" step="0.1" id="roi" name="roi" required>
                    </div>
    
                    <!-- Submit Button -->
                    <div class="form-group">
                        <button type="submit">Generate Report</button>
                        <button type="reset">Reset</button>

                    </div>
                </form>
                   </div>
                
           <br><br>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
    <script>
    // Function to calculate Net Profit dynamically
    function calculateNetProfit() {
        const incomeField = document.getElementById("grossMargin");
        const expensesField = document.getElementById("operatingMargin");
        const profitField = document.getElementById("netProfitMargin");

        // Get the values from the inputs
        const income = parseFloat(incomeField.value) || 0; // Default to 0 if field is empty
        const expenses = parseFloat(expensesField.value) || 0;

        // Calculate Net Profit
        const profit = income - expenses;

        // Update the Net Profit field
        profitField.value = profit.toFixed(2); // Format to 2 decimal places
    }

    // Add event listeners to income and expenses fields
    document.getElementById("grossMargin").addEventListener("input", calculateNetProfit);
    document.getElementById("operatingMargin").addEventListener("input", calculateNetProfit);
</script>

</body>

</html>
