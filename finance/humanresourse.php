<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "testdb";

$conn = new mysqli('localhost', 'root', '', 'testdb');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//Handle leave status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['leaveId'])) {
    $leave_id = $conn->real_escape_string($_POST['leaveId']);
    $action = $_POST['action']; // 'approve' or 'reject'
    
    if ($action == 'approve' || $action == 'reject') {
        $status = ($action == 'approve') ? 'approved' : 'rejected';
        $sql = "UPDATE employee_leave SET status = '$status' WHERE leaveId = '$leave_id'";
        
        if ($conn->query($sql)) {
            // Return a success message with JavaScript alert
            echo "<script>alert('Leave request has been $status successfully!'); window.location.href='humanresourse.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error updating leave status: " . $conn->error . "'); window.location.href='humanresourse.php';</script>";
            exit();
        }
    }
}

// Fetch data from the database
$sql = "SELECT * FROM employee WHERE department = 'HR' ORDER BY empId DESC";
$result = $conn->query($sql);

$sql2 = "SELECT p.*, e.firstName, e.lastName, e.department 
         FROM paysheets p 
         JOIN employee e ON p.id = e.empId ORDER BY paysheetID DESC";
$result2 = $conn->query($sql2);

$sql3 = "SELECT * FROM employee_promotion";
$result3 = $conn->query($sql3);

// Fetch pending leave requests with employee names for Finance department only
$sql4_pending = "SELECT el.*, e.firstName, e.lastName, e.department 
                FROM employee_leave el
                JOIN employee e ON el.empid = e.empid
                WHERE (el.status = 'pending' OR el.status IS NULL)
                AND e.department = 'Finance'
                ORDER BY el.applied_date DESC";

$result4_pending = $conn->query($sql4_pending);

// Fetch approved leave requests with employee names
$sql4_approved = "SELECT el.*, e.firstName, e.lastName, e.department 
                 FROM employee_leave el
                 JOIN employee e ON el.empid = e.empid
                 WHERE el.status = 'approved'
                 ORDER BY el.applied_date DESC";
$result4_approved = $conn->query($sql4_approved);

// Fetch rejected leave requests with employee names
$sql4_rejected = "SELECT el.*, e.firstName, e.lastName, e.department 
                 FROM employee_leave el
                 JOIN employee e ON el.empid = e.empid
                 WHERE el.status = 'rejected'
                 ORDER BY el.applied_date DESC";
$result4_rejected = $conn->query($sql4_rejected);

$sql5 = "SELECT * FROM interviews";
$result5 = $conn->query($sql5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> humanresourse</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
    <style>


    .status-rejected {
    color: #ff0000;
    font-weight: bold;
}

.status-approved {
    color:#14c89e;
    font-weight: bold;
}


.approvee-btn {
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 3px;
    cursor: pointer;
}

.rejectt-btn {
    background-color:rgb(254, 99, 99);

    color: white;
    border: 1px;
    padding: 5px 10px;
    border-radius: 3px;
    cursor: pointer;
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
            <!-- <a href="./dashboard.html">Dashboard</a> -->
            <a href="./customer.php">Customer</a>
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" class="active">Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./leave.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>




           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Paysheets</h2>
                
            </div>
           

           
           

            <div style="display: none;" class="chart" id="paysheets">
    <button class="viewbutton"> 
        <a style="color: black; text-decoration: none;" href="addPaysheets.php">+ ADD</a>
    </button> 
    
    <!-- Filter Form -->
    <div class="filter-section" style="margin: 20px 0;">
        <form method="GET" action="">
            <label for="month">Month:</label>
            <select name="month" id="month">
                <option value="">All Months</option>
                <?php for($m=1; $m<=12; $m++): ?>
                    <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT); ?>" 
                        <?= (isset($_GET['month']) && $_GET['month'] == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>
            
            <label for="year">Year:</label>
            <select name="year" id="year">
                <option value="">All Years</option>
                <?php 
                $currentYear = date('Y');
                for($y=$currentYear; $y>=2020; $y--): ?>
                    <option value="<?= $y; ?>" 
                        <?= (isset($_GET['year']) && $_GET['year'] == $y) ? 'selected' : '' ?>>
                        <?= $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
            
            <input type="submit" value="Filter" class="viewbutton">
            <button type="button" onclick="window.location.href='humanresourse.php'" class="viewbutton">Reset</button>
        </form>
    </div>

    <?php
    // Build the base query for office departments
    $sql_office = "SELECT p.*, e.firstName, e.lastName, e.department 
                  FROM paysheets p 
                  JOIN employee e ON p.id = e.empId 
                  WHERE e.department IN ('Finance', 'HR', 'Stock')";
    
    // Build the base query for repair department
    $sql_repair = "SELECT p.*, e.firstName, e.lastName, e.department 
                 FROM paysheets p 
                 JOIN employee e ON p.id = e.empId 
                 WHERE e.department = 'Repair'";
    
    // Add month/year filtering if selected
    if(isset($_GET['month']) && !empty($_GET['month']) || isset($_GET['year']) && !empty($_GET['year'])) {
        $conditions = [];
        
        if(!empty($_GET['month'])) {
            $month = $conn->real_escape_string($_GET['month']);
            $conditions[] = "MONTH(p.date) = '$month'";
        }
        
        if(!empty($_GET['year'])) {
            $year = $conn->real_escape_string($_GET['year']);
            $conditions[] = "YEAR(p.date) = '$year'";
        }
        
        if(!empty($conditions)) {
            $filter_condition = " AND " . implode(" AND ", $conditions);
            $sql_office .= $filter_condition;
            $sql_repair .= $filter_condition;
        }
    }
    
    $sql_office .= " ORDER BY p.date DESC";
    $sql_repair .= " ORDER BY p.date DESC";
    
    $result_office = $conn->query($sql_office);
    $result_repair = $conn->query($sql_repair);
    ?>

    <!-- Table for Finance, HR, and Stock departments -->
    <h3>Office Staff Paysheets</h3>
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_office->num_rows > 0): ?>
                <?php while ($row = $result_office->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= number_format($row['basicSalary'], 2) ?></td>
                        <td><?= number_format($row['allowance'], 2) ?></td>
                        <td><?= number_format($row['deductions'], 2) ?></td>
                        <td><?= number_format($row['netSalary'], 2) ?></td>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                       
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">No paysheets found for office staff <?= 
                        (isset($_GET['month']) || isset($_GET['year'])) ? 'with selected filters' : '' ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Table for Repair department -->
    <h3>Repair Staff Paysheets</h3>
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_repair->num_rows > 0): ?>
                <?php while ($row = $result_repair->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= number_format($row['basicSalary'], 2) ?></td>
                        <td><?= number_format($row['allowance'], 2) ?></td>
                        <td><?= number_format($row['deductions'], 2) ?></td>
                        <td><?= number_format($row['netSalary'], 2) ?></td>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                       
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">No paysheets found for repair staff <?= 
                        (isset($_GET['month']) || isset($_GET['year'])) ? 'with selected filters' : '' ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

        <div style="display: none;" class="chart" id="promotions" >
            <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addEMPPromo.php">+ ADD</a>

            </button> 
            <!-- <button class="viewbutton"> UPDATE</button>
            <button class="viewbutton"> DELETE</button>
            <p >Methanata enne backend data tika pp</p> -->

            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Employee Name</th>
                        <th>Current Designation</th>
                        <th>New Designation</th>
                        <th>Current Salary (Rs.)</th>
                        <th>New Salary (Rs.)</th>
                        <th>Effective Date</th>
                        <th>Reason for Promotion</th>
                    </tr>
                </thead>
                <tbody>
                   
                <?php
            if ($result3->num_rows > 0) {
                while ($row = $result3->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['currentDesignation'] . "</td>";
                    echo "<td>" . $row['newDesignation'] . "</td>";
                    echo "<td>" . $row['currentSalary'] . "</td>";
                    echo "<td>" . $row['newSalary'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['reason'] . "</td>";

                   
            
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>
                </tbody>
            </table>

        </div>

        <div style="display: none;" class="chart" id="workorders" >
            <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addEMPWorkOrders.php">+ ADD</a>

            </button> 
            <!-- <button class="viewbutton"> UPDATE</button>
            <button class="viewbutton"> DELETE</button>
            <p >Methanata enne backend data tika ww</p> -->
            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Employee Name</th>
                        <th>Vehicle Brand</th>
                        <th>Vehicle Model</th>
                        <th>Vehicle Number</th>
                        <th>Task Description</th>
                        <th>Assigned Date</th>
                        <th>Due Date</th>
                        <th>Work Order Status</th>
                        <th>Repair Team</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>EMP001</td>
                        <td>John Doe</td>
                        <td>Toyota</td>
                        <td>Corolla</td>
                        <td>AB-1234</td>
                        <td>Engine Maintenance</td>
                        <td>2024-03-01</td>
                        <td>2024-03-05</td>
                        <td>In Progress</td>
                        <td>AC</td>
                        <td>
                            <button class="action-btn edit-btn">Edit</button>
                            <button class="action-btn delete-btn">Delete</button>
                        </td>
                    </tr>
                    <tr>
                        <td>EMP002</td>
                        <td>Jane Smith</td>
                        <td>Nissan</td>
                        <td>Altima</td>
                        <td>CD-5678</td>
                        <td>Tire Replacement</td>
                        <td>2024-03-03</td>
                        <td>2024-03-07</td>
                        <td>Pending</td>
                        <td>Macanic</td>
                        <td>
                            <button class="action-btn edit-btn">Edit</button>
                            <button class="action-btn delete-btn">Delete</button>
                        </td>
                    </tr>
                    <tr>
                        <td>EMP003</td>
                        <td>Michael Brown</td>
                        <td>Honda</td>
                        <td>Civic</td>
                        <td>EF-9012</td>
                        <td>Oil Change</td>
                        <td>2024-02-28</td>
                        <td>2024-03-02</td>
                        <td>Completed</td>
                        <td>Paint</td>
                        <td>
                            <button class="action-btn edit-btn">Edit</button>
                            <button class="action-btn delete-btn">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

        <div style="display: none;" class="chart" id="shiftshedule">
            <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addLeave.php">+ ADD</a>
            </button> 
            
            <!-- Display messages -->
            <?php if (isset($message)): ?>
                <div class="message success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Leave Request Confirmation Area -->
               <!-- Leave Request Confirmation Area -->
            <div class="leave-section">
                <h3>Pending Leave Requests</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Time Off</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Total Days</th>
                            <th>Reason</th>
                            <th>Applied Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result4_pending->num_rows > 0) {
                            while ($row = $result4_pending->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['empId']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['firstName'] . " " . $row['lastName']) . "</td>";
                                echo "<td>" . htmlspecialchars(ucfirst(str_replace('_', ' ', $row['timeOff']))) . "</td>";
                                echo "<td>" . htmlspecialchars($row['startDate']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['endDate']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['total']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['applied_date']) . "</td>";
                                
                               
                                
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='11'>No pending leave requests</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            
            <div class="leave-section">
                <h3>Approved Leaves</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Time Off</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Total Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Applied Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result4_approved->num_rows > 0) {
                            while ($row = $result4_approved->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['empId']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['firstName'] . " " . $row['lastName']) . "</td>";
                                echo "<td>" . htmlspecialchars(ucfirst(str_replace('_', ' ', $row['timeOff']))) . "</td>";
                                echo "<td>" . htmlspecialchars($row['startDate']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['endDate']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['total']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                                echo "<td class='status-approved'>Approved</td>";
                                echo "<td>" . htmlspecialchars($row['applied_date']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='10'>No approved leaves</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="leave-section">
    <h3>Rejected Leaves </h3>
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Time Off</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Total Days</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Applied Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result4_rejected->num_rows > 0) {
                while ($row = $result4_rejected->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['empId']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['firstName'] . " " . $row['lastName']) . "</td>";
                    echo "<td>" . htmlspecialchars(ucfirst(str_replace('_', ' ', $row['timeOff']))) . "</td>";
                    echo "<td>" . htmlspecialchars($row['startDate']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['endDate']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['total']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                    echo "<td class='status-rejected'>Rejected</td>";
                    echo "<td>" . htmlspecialchars($row['applied_date']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='10'>No rejected leaves</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
        </div>

        <div style="display: none;" class="chart" id="interviews">
    <button class="viewbutton"> 
        <a style="color: black; text-decoration: none;" href="addInrterview.php">+ ADD</a>
    </button> 

    <?php
    // Get today's date
    $today = date('Y-m-d');
    
    // Query for today's interviews
    $sql_today = "SELECT * FROM interviews WHERE date = '$today' ORDER BY time ASC";
    $result_today = $conn->query($sql_today);
    
    // Query for upcoming interviews (after today)
    $sql_upcoming = "SELECT * FROM interviews WHERE date > '$today' ORDER BY date ASC, time ASC";
    $result_upcoming = $conn->query($sql_upcoming);
    
    // Query for past interviews (before today)
    $sql_past = "SELECT * FROM interviews WHERE date < '$today' ORDER BY date DESC, time DESC";
    $result_past = $conn->query($sql_past);
    ?>

    <!-- Today's Interviews Table -->
    <h3>Today's Interviews (<?= date('F j, Y', strtotime($today)) ?>)</h3>
    <div class="table-responsive">
        <table class="interview-table">
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Time</th>
                    <th>Notes</th>
                    <th>Gender</th>
                    <th>Interviewer</th>

                </tr>
            </thead>
            <tbody>
                <?php if ($result_today->num_rows > 0): ?>
                    <?php while ($row = $result_today->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['firstName']) ?></td>
                            <td><?= htmlspecialchars($row['lastName']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['position']) ?></td>
                            <td><?= date('h:i A', strtotime($row['time'])) ?></td>
                            <td><?= htmlspecialchars($row['notes']) ?></td>
                            <td><?= htmlspecialchars($row['gender']) ?></td>
                            <td><?= htmlspecialchars($row['empId']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="no-data">No interviews scheduled for today</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Upcoming Interviews Table -->
    <h3>Upcoming Interviews</h3>
    <div class="table-responsive">
        <table class="interview-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Time</th>
                    <th>Notes</th>
                    <th>Gender</th>
                    <th>Interviewer</th>

                </tr>
            </thead>
            <tbody>
                <?php if ($result_upcoming->num_rows > 0): ?>
                    <?php while ($row = $result_upcoming->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('M j, Y', strtotime($row['date'])) ?></td>
                            <td><?= htmlspecialchars($row['firstName']) ?></td>
                            <td><?= htmlspecialchars($row['lastName']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['position']) ?></td>
                            <td><?= date('h:i A', strtotime($row['time'])) ?></td>
                            <td><?= htmlspecialchars($row['notes']) ?></td>
                            <td><?= htmlspecialchars($row['gender']) ?></td>
                            <td><?= htmlspecialchars($row['empId']) ?></td>

                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="no-data">No upcoming interviews found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Past Interviews Table -->
    <h3>Past Interviews</h3>
    <div class="table-responsive">
        <table class="interview-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Time</th>
                    <th>Notes</th>
                    <th>Gender</th>
                    <th>Interviewer</th>

                </tr>
            </thead>
            <tbody>
                <?php if ($result_past->num_rows > 0): ?>
                    <?php while ($row = $result_past->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('M j, Y', strtotime($row['date'])) ?></td>
                            <td><?= htmlspecialchars($row['firstName']) ?></td>
                            <td><?= htmlspecialchars($row['lastName']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['position']) ?></td>
                            <td><?= date('h:i A', strtotime($row['time'])) ?></td>
                            <td><?= htmlspecialchars($row['notes']) ?></td>
                            <td><?= htmlspecialchars($row['gender']) ?></td>
                            <td><?= htmlspecialchars($row['empId']) ?></td>

                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="no-data">No past interviews found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

            <div id="hrTable" class="chart" >
            <!-- <button class="viewbutton"> 
        <a style="color: black; text-decoration: none;" href="addPaysheets.php">+ ADD</a>
    </button>  -->
    
    <!-- Filter Form -->
    <div class="filter-section" style="margin: 20px 0;">
        <form method="GET" action="">
            <label for="month">Month:</label>
            <select name="month" id="month">
                <option value="">All Months</option>
                <?php for($m=1; $m<=12; $m++): ?>
                    <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT); ?>" 
                        <?= (isset($_GET['month']) && $_GET['month'] == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>
            
            <label for="year">Year:</label>
            <select name="year" id="year">
                <option value="">All Years</option>
                <?php 
                $currentYear = date('Y');
                for($y=$currentYear; $y>=2020; $y--): ?>
                    <option value="<?= $y; ?>" 
                        <?= (isset($_GET['year']) && $_GET['year'] == $y) ? 'selected' : '' ?>>
                        <?= $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
            
            <input type="submit" value="Filter" class="viewbutton">
            <button type="button" onclick="window.location.href='humanresourse.php'" class="viewbutton">Reset</button>
        </form>
    </div>

    <?php
    // Build the base query for office departments
    $sql_office = "SELECT p.*, e.firstName, e.lastName, e.department 
                  FROM paysheets p 
                  JOIN employee e ON p.id = e.empId 
                  WHERE e.department IN ('Finance', 'HR', 'Stock')";
    
    // Build the base query for repair department
    $sql_repair = "SELECT p.*, e.firstName, e.lastName, e.department 
                 FROM paysheets p 
                 JOIN employee e ON p.id = e.empId 
                 WHERE e.department = 'Repair'";
    
    // Add month/year filtering if selected
    if(isset($_GET['month']) && !empty($_GET['month']) || isset($_GET['year']) && !empty($_GET['year'])) {
        $conditions = [];
        
        if(!empty($_GET['month'])) {
            $month = $conn->real_escape_string($_GET['month']);
            $conditions[] = "MONTH(p.date) = '$month'";
        }
        
        if(!empty($_GET['year'])) {
            $year = $conn->real_escape_string($_GET['year']);
            $conditions[] = "YEAR(p.date) = '$year'";
        }
        
        if(!empty($conditions)) {
            $filter_condition = " AND " . implode(" AND ", $conditions);
            $sql_office .= $filter_condition;
            $sql_repair .= $filter_condition;
        }
    }
    
    $sql_office .= " ORDER BY p.date DESC";
    $sql_repair .= " ORDER BY p.date DESC";
    
    $result_office = $conn->query($sql_office);
    $result_repair = $conn->query($sql_repair);
    ?>

    <!-- Table for Finance, HR, and Stock departments -->
    <h3>Office Staff Paysheets</h3>
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_office->num_rows > 0): ?>
                <?php while ($row = $result_office->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= number_format($row['basicSalary'], 2) ?></td>
                        <td><?= number_format($row['allowance'], 2) ?></td>
                        <td><?= number_format($row['deductions'], 2) ?></td>
                        <td><?= number_format($row['netSalary'], 2) ?></td>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                       
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">No paysheets found for office staff <?= 
                        (isset($_GET['month']) || isset($_GET['year'])) ? 'with selected filters' : '' ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Table for Repair department -->
    <h3>Repair Staff Paysheets</h3>
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_repair->num_rows > 0): ?>
                <?php while ($row = $result_repair->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= number_format($row['basicSalary'], 2) ?></td>
                        <td><?= number_format($row['allowance'], 2) ?></td>
                        <td><?= number_format($row['deductions'], 2) ?></td>
                        <td><?= number_format($row['netSalary'], 2) ?></td>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                       
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">No paysheets found for repair staff <?= 
                        (isset($_GET['month']) || isset($_GET['year'])) ? 'with selected filters' : '' ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
            </div>
        </main>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <script src="script.js"></script>
</body>
</html>
