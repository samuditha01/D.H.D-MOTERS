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
$sql = "SELECT empid, CONCAT(firstName, ' ', lastName) AS full_name, department FROM employee WHERE department = 'Finance' ";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $employee_options .= '<option value="'.$row['empid'].'">'.$row['full_name'].'</option>';
        $employee_data[$row['empid']] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $empid = $_POST["id"];
    $sdate = $_POST["startDate"];
    $edate = $_POST["endDate"];
    $total = $_POST["total"];
    $reason = $_POST["reason"];
    $leave_type = $_POST["leave_type"]; // Added for leave type (full/half day)
    $half_day_period = isset($_POST["half_day_period"]) ? $_POST["half_day_period"] : null; // Added for half day period (AM/PM)

    // Insert into database
    $sql = "INSERT INTO employee_leave (empid, startDate, endDate, total, reason, timeOff, halfDayPeriod) 
            VALUES ('$empid', '$sdate', '$edate', '$total', '$reason', '$leave_type', '$half_day_period')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Leave Request Added Successfully');</script>";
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
    <title>Add Leave</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
    <style>
        .half-day-options {
            display: none;
            margin-top: 10px;
        }
        .form-group.radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .form-group.radio-group label {
            margin-bottom: 0;
        }
    </style>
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
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./leave.php" class="active" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add Leave</h2>
            </div>
            <div><P></P><P></P></div>
            <div>
                <form class="form" action="" method="POST">
                    <div class="form-group">
                        <label for="employeeName">Employee Name:</label>
                        <select id="employeeName" name="employeeName" required>
                            <option value="">Select Employee</option>
                            <?php echo $employee_options; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="employeeId">Employee ID:</label>
                        <input type="text" id="employeeId" name="id" required readonly>
                    </div>
                   
                    
                    <div class="form-group radio-group">
                        <label>Time Off:</label>
                        <div>
                            <input type="radio" id="full_day" name="leave_type" value="full_day" checked>
                            <label for="full_day">Full Day</label>
                        </div>
                        <div>
                            <input type="radio" id="half_day" name="leave_type" value="half_day">
                            <label for="half_day">Half Day</label>
                        </div>
                    </div>
                    
                    <div id="halfDayOptions" class="half-day-options">
                        <div class="form-group radio-group">
                            <label>Half Day Period:</label>
                            <div>
                                <input type="radio" id="morning" name="half_day_period" value="morning">
                                <label for="morning">Morning (AM)</label>
                            </div>
                            <div>
                                <input type="radio" id="afternoon" name="half_day_period" value="afternoon">
                                <label for="afternoon">Afternoon (PM)</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="leaveStartDate">Leave Start Date:</label>
                        <input type="date" id="leaveStartDate" name="startDate" required>
                    </div>
                    <div class="form-group">
                        <label for="leaveEndDate">Leave End Date:</label>
                        <input type="date" id="leaveEndDate" name="endDate" required>
                    </div>
                    <div class="form-group">
                        <label for="empcount">Total Days:</label>
                        <input type="text" id="empcount" name="total" placeholder="" min="" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="leaveReason">Reason for Leave:</label>
                        <textarea id="leaveReason" name="reason" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit">Submit Leave Request</button>
                    </div>
                </form>
                <br><br>
            </div>
        </main>
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <script>
        const employeeData = <?php echo json_encode($employee_data); ?>;
        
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

        // Show/hide half day options based on leave type selection
        document.querySelectorAll('input[name="leave_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const halfDayOptions = document.getElementById('halfDayOptions');
                if (this.value === 'half_day') {
                    halfDayOptions.style.display = 'block';
                    // For half day, set end date same as start date
                    const startDate = document.getElementById('leaveStartDate').value;
                    if (startDate) {
                        document.getElementById('leaveEndDate').value = startDate;
                        document.getElementById('empcount').value = '0.5';
                    }
                } else {
                    halfDayOptions.style.display = 'none';
                    // Reset half day period selection
                    document.querySelectorAll('input[name="half_day_period"]').forEach(radio => {
                        radio.checked = false;
                    });
                    calculateTotalDays(); // Recalculate for full day
                }
            });
        });

        // Elements for Leave Start Date, Leave End Date, and Total Days
        const startDate = document.getElementById('leaveStartDate');
        const endDate = document.getElementById('leaveEndDate');
        const totalDays = document.getElementById('empcount');
        const leaveTypeRadios = document.querySelectorAll('input[name="leave_type"]');

        // Function to calculate total days and validate date order
        function calculateTotalDays() {
            const leaveType = document.querySelector('input[name="leave_type"]:checked').value;
            
            if (leaveType === 'half_day') {
                totalDays.value = '0.5';
                return;
            }

            const start = new Date(startDate.value);
            const end = new Date(endDate.value);

            if (startDate.value && endDate.value) {
                // Check if Start Date is after End Date
                if (start > end) {
                    alert("Leave Start Date cannot be after the Leave End Date.");
                    startDate.value = ""; // Reset invalid date
                    endDate.value = ""; // Reset invalid date
                    totalDays.value = ""; // Reset total days
                    return;
                }

                // Calculate total days
                const diffTime = end - start;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // Include the start date
                totalDays.value = diffDays;
            }
        }

        // Add event listeners for date change
        startDate.addEventListener('change', function() {
            const leaveType = document.querySelector('input[name="leave_type"]:checked').value;
            if (leaveType === 'half_day') {
                endDate.value = this.value;
            }
            calculateTotalDays();
        });
        
        endDate.addEventListener('change', function() {
            const leaveType = document.querySelector('input[name="leave_type"]:checked').value;
            if (leaveType === 'half_day') {
                this.value = startDate.value;
            }
            calculateTotalDays();
        });

        // Initialize the form
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotalDays();
        });
    </script>
</body>
</html>