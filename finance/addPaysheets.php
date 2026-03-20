<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch employee data from database
$employee_options = '';
$employee_data = array();
$sql = "SELECT empid, CONCAT(firstName, ' ', lastName) AS full_name, department FROM employee";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $employee_options .= '<option value="'.$row['empid'].'">'.$row['full_name'].'</option>';
        $employee_data[$row['empid']] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["id"];
    $bsal = $_POST["bsal"];
    $allowance = $_POST["allowance"];
    $deductions = $_POST["deductions"];
    $netsal = $_POST["netsal"];
    $date = $_POST["date"];

    // Insert into database
    $sql = "INSERT INTO paysheets (id, basicSalary, allowance,deductions,netSalary,date) 
    VALUES ('$id','$bsal','$allowance','$deductions','$netsal','$date')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data Added Successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Get today's date in YYYY-MM-DD format
$today_date = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> addNewHRM</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header>
        <h1>D.H.D MOTORS & PARTS</h1>
    </header>
    <div class="container">
        <aside class="sidebar">
            <h2>Menu</h2>
            <a href="./customer.php">Customer</a>
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" class="active">Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./humanresourse.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Paysheet</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form class="form" action="" method="POST">
                    <div class="form-group">
                        <label for="employeeName">Employee Name:</label>
                        <select id="employeeName"  required>
                            <option value="">Select Employee</option>
                            <?php echo $employee_options; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="employeeId">Employee ID:</label>
                        <input type="text" id="employeeId" name="id" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <input type="text" id="department" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="basicSalary">Basic Salary (Rs.):</label>
                        <input type="number" id="basicSalary" name="bsal" required>
                    </div>
                    <div class="form-group">
                        <label for="allowances">Allowances (Rs.):</label>
                        <input type="number" id="allowances" name="allowance" required>
                    </div>
                    <div class="form-group">
                        <label for="deductions">Deductions (Rs.):</label>
                        <input type="number" id="deductions" name="deductions" required>
                        <button type="button" onclick="calculateNetSalary()">Calculate Net Salary</button>

                    </div>
                    
                    <div class="form-group">
                        
                        <label for="netSalary">Net Salary (Rs.):</label>
                        <input type="number" id="netSalary" name="netsal" required >
                    </div>
                    <div class="form-group">
                        <label for="paymentDate">Payment Date:</label>
                        <input type="date" id="paymentDate" name="date" value="<?php echo $today_date; ?>" required >
                    </div>
                    <div class="form-group">
                        <button type="submit">Generate Paysheet</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <script>
        // Convert PHP employee data to JavaScript object
        const employeeData = <?php echo json_encode($employee_data); ?>;

        function calculateNetSalary() {
            const basicSalary = parseFloat(document.getElementById('basicSalary').value) || 0;
            const allowances = parseFloat(document.getElementById('allowances').value) || 0;
            const deductions = parseFloat(document.getElementById('deductions').value) || 0;
            const netSalary = basicSalary + allowances - deductions;
            document.getElementById('netSalary').value = netSalary.toFixed(2);
        }

        // Auto-fill employee details when name is selected
        document.getElementById('employeeName').addEventListener('change', function() {
            const empId = this.value;
            if (empId && employeeData[empId]) {
                const employee = employeeData[empId];
                document.getElementById('employeeId').value = employee.empid;
                document.getElementById('department').value = employee.department;
            } else {
                document.getElementById('employeeId').value = '';
                document.getElementById('department').value = '';
            }
        });
    </script>
</body>
</html>