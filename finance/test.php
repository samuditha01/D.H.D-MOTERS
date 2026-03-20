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

// Handle leave status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['leaveId'])) {
    $leave_id = $conn->real_escape_string($_POST['leaveId']);
    $action = $_POST['action']; // 'approve' or 'reject'
    
    if ($action == 'approve' || $action == 'reject') {
        $status = ($action == 'approve') ? 'approved' : 'rejected';
        $sql = "UPDATE employee_leave SET status = '$status' WHERE leaveId = '$leave_id'";
        
        if ($conn->query($sql)) {
            // Return a success message with JavaScript alert
            echo "<script>alert('Leave request has been $status successfully!'); window.location.href='leave_management.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error updating leave status: " . $conn->error . "'); window.location.href='leave_management.php';</script>";
            exit();
        }
    }
}

// Fetch pending leave requests with employee names (Repair department only)
$sql4_pending = "SELECT el.*, e.firstName, e.lastName, e.department 
                FROM employee_leave el
                JOIN employee e ON el.empid = e.empid
                WHERE (el.status = 'pending' OR el.status IS NULL)
                AND e.department = 'Repair'
                ORDER BY el.applied_date DESC";
$result4_pending = $conn->query($sql4_pending);

// Fetch approved leave requests with employee names (Repair department only)
$sql4_approved = "SELECT el.*, e.firstName, e.lastName, e.department 
                 FROM employee_leave el
                 JOIN employee e ON el.empid = e.empid
                 WHERE el.status = 'approved'
                 AND e.department = 'Repair'
                 ORDER BY el.applied_date DESC";
$result4_approved = $conn->query($sql4_approved);

// Fetch rejected leave requests with employee names (Repair department only)
$sql4_rejected = "SELECT el.*, e.firstName, e.lastName, e.department 
                 FROM employee_leave el
                 JOIN employee e ON el.empid = e.empid
                 WHERE el.status = 'rejected'
                 AND e.department = 'Repair'
                 ORDER BY el.applied_date DESC";
$result4_rejected = $conn->query($sql4_rejected);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management</title>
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
            <a href="./customer.php">Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Leave Management (Repair Department)</h2>
                <button>
                    <a style=" color: #32d2ac;" href="addLeave.php">+ Add Leave Request</a>
                </button>
            </div>

            <!-- Display messages -->
            <?php if (isset($message)): ?>
                <div class="message success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Leave Request Confirmation Area -->
            <div class="leave-section">
                <h3>Pending Leave Requests</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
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
                                echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                                echo "<td>" . htmlspecialchars(ucfirst(str_replace('_', ' ', $row['timeOff']))) . "</td>";
                                echo "<td>" . htmlspecialchars($row['startDate']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['endDate']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['total']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['applied_date']) . "</td>";
                                echo "<td>";
                                echo "<form method='post' style='display:inline;'>";
                                echo "<input type='hidden' name='leaveId' value='" . $row['leaveId'] . "'>";
                                echo "</form>";
                                echo "<form method='post' style='display:inline;'>";
                                echo "<input type='hidden' name='leaveId' value='" . $row['leaveId'] . "'>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='11'>No pending leave requests in Repair department</td></tr>";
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
                            <th>Department</th>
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
                                echo "<td>" . htmlspecialchars($row['department']) . "</td>";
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
                            echo "<tr><td colspan='10'>No approved leaves in Repair department</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="leave-section">
                <h3>Rejected Leave Requests</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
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
                                echo "<td>" . htmlspecialchars($row['department']) . "</td>";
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
                            echo "<tr><td colspan='10'>No rejected leaves in Repair department</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>
</body>
</html>