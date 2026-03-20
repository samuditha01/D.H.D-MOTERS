<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'testdb');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $vehicle_number = $conn->real_escape_string($_POST['vehicle_number']);
    $new_status = $conn->real_escape_string($_POST['new_status']);
    
    // Update the status and completion date if marking as complete
    if ($new_status == 'completed') {
        $current_date = date('Y-m-d H:i:s');
        $update_sql = "UPDATE work_orders SET status = ?, completion_date = ? WHERE vehicleNumber = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sss", $new_status, $current_date, $vehicle_number);
    } else {
        $update_sql = "UPDATE work_orders SET status = ? WHERE vehicleNumber = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ss", $new_status, $vehicle_number);
    }
    
    if ($stmt->execute()) {
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "<div class='error-message'>Error updating status: " . $stmt->error . "</div>";
    }
}

// Fetch data
$sql_pending = "SELECT * FROM work_orders WHERE status = 'pending'";
$result_pending = $conn->query($sql_pending);

$sql_inprogress = "SELECT * FROM work_orders WHERE status = 'in progress'";
$result_inprogress = $conn->query($sql_inprogress);

$sql_completed = "SELECT * FROM work_orders WHERE status = 'completed'";
$result_completed = $conn->query($sql_completed);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Management</title>
    <style>
        /* Status badges */
        .status-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            color: white;
        }
        .status-pending { background-color: #dc3545; }
        .status-in-progress { background-color: #ffc107; color: black; }
        .status-completed { background-color: #28a745; }
        
        /* Action buttons */
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 2px;
        }
        .start-progress { background-color: #17a2b8; color: white; }
        .mark-complete { background-color: #28a745; color: white; }
        
        /* Error message */
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        
        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2, h3 {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Work Orders Section -->
        <div id="por">
            <h2>Work Order Management</h2>
            <button>
                    <a style=" color: #32d2ac;" href="addLeave.php">+ Add Leave Request</a>
                </button>
            
            <!-- Pending Work Orders -->
            <h3>Pending Orders</h3>
            <table>
                <thead>
                    <tr>
                        <th>Vehicle #</th>
                        <th>Task</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_pending->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['vehicleNumber']) ?></td>
                        <td><?= htmlspecialchars($row['task']) ?></td>
                        <td><?= htmlspecialchars($row['assignedDate']) ?></td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="vehicle_number" value="<?= $row['vehicleNumber'] ?>">
                                <input type="hidden" name="new_status" value="in progress">
                                <button type="submit" name="update_status" class="action-btn start-progress">
                                    Start Progress
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <!-- In Progress Work Orders -->
            <h3>In Progress</h3>
            <table>
                <thead>
                    <tr>
                        <th>Vehicle #</th>
                        <th>Task</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_inprogress->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['vehicleNumber']) ?></td>
                        <td><?= htmlspecialchars($row['task']) ?></td>
                        <td><?= htmlspecialchars($row['assignedDate']) ?></td>
                        <td><span class="status-badge status-in-progress">In Progress</span></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="vehicle_number" value="<?= $row['vehicleNumber'] ?>">
                                <input type="hidden" name="new_status" value="completed">
                                <button type="submit" name="update_status" class="action-btn mark-complete">
                                    Mark Complete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <!-- Completed Work Orders -->
            <h3>Completed Orders</h3>
            <table>
                <thead>
                    <tr>
                        <th>Vehicle #</th>
                        <th>Task</th>
                        <th>Assigned Date</th>
                        <th>Completed Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_completed->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['vehicleNumber']) ?></td>
                        <td><?= htmlspecialchars($row['task']) ?></td>
                        <td><?= htmlspecialchars($row['assignedDate']) ?></td>
                        <td><?= htmlspecialchars($row['completion_date'] ?? 'Not recorded') ?></td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>