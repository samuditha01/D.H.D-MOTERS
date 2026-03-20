<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$vehicleno = '';
$vehicleInfo = null;
$repairHistory = [];

// Check if vehicle number is provided
if (isset($_POST['vehicleno'])) {
    $vehicleno = $_POST['vehicleno'];

    // Fetch basic vehicle information
    $vehicleSql = "SELECT * FROM vehicle INNER JOIN customer ON vehicle.nic = customer.NIC WHERE vehicle.vehicleno = '$vehicleno'";
    $vehicleResult = $conn->query($vehicleSql);

    if ($vehicleResult->num_rows > 0) {
        $vehicleInfo = $vehicleResult->fetch_assoc();
        
        // Fetch all repair history for this vehicle
        $repairSql = "SELECT * FROM vehicle_report WHERE vehicleNo = '$vehicleno' ORDER BY reportDate DESC";
        $repairResult = $conn->query($repairSql);
        
        if ($repairResult->num_rows > 0) {
            while ($row = $repairResult->fetch_assoc()) {
                $repairHistory[] = $row;
            }
        }
    } else {
        echo "<script>alert('No record found for this vehicle number.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Report</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
    <style>
        .vehicle-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .vehicle-table th, .vehicle-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .vehicle-table th {
            background-color: #f2f2f2;
            width: 30%;
        }
        .repair-history {
            margin-top: 30px;
        }
        .repair-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .repair-table th {
            background-color: #f2f2f2;
        }
        .repair-table th, .repair-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .search-form {
            margin-bottom: 20px;
            width: 10%;
        }
    </style>
</head>
<body>
    <header>
        <h1>D.H.D MOTORS & PARTS</h1>
    </header>
    <div class="container">
        <aside class="sidebar" style="height: auto;">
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
        <main class="content" style="height: auto;">
            <div class="dashboard-header">
                <h2>Vehicle Report</h2>
            </div>
            <div class="search-form">
                <form action="" method="POST">
                    <div class="form-group"><br>
                        <label for="vehicleno">Vehicle No:</label>
                        <input type="text" id="vehicleno" name="vehicleno" value="<?php echo $vehicleno; ?>" required>
                        <button type="submit">Search</button>
                    </div>
                </form>
            </div>

            <?php if ($vehicleInfo): ?>
            <div class="vehicle-details">
                <h3>Vehicle Details</h3>
                <table class="vehicle-table">
                    <tr>
                        <th>Vehicle Number</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['vehicleno']); ?></td>
                    </tr>
                    <tr>
                        <th>Brand</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['brand']); ?></td>
                    </tr>
                    <tr>
                        <th>Model</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['model']); ?></td>
                    </tr>
                    <tr>
                        <th>Type</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['type']); ?></td>
                    </tr>
                    <tr>
                        <th>Owner's NIC</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['nic']); ?></td>
                    </tr>
                    <tr>
                        <th>Year of Manufacture</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['year']); ?></td>
                    </tr>
                    <tr>
                        <th>Color</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['color']); ?></td>
                    </tr>
                    <!-- <tr>
                        <th>Current Mileage (km)</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['mileage']); ?></td>
                    </tr> -->
                    <tr>
                        <th>Engine Capacity</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['engineCapacity']); ?></td>
                    </tr>
                    <tr>
                        <th>Fuel Consumption</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['fuel']); ?></td>
                    </tr>
                    <tr>
                        <th>Transmission</th>
                        <td><?php echo htmlspecialchars($vehicleInfo['transmission']); ?></td>
                    </tr>
                </table>
            </div>

            <div class="repair-history">
                <h3>Repair History</h3>
                <?php if (!empty($repairHistory)): ?>
                    <table class="repair-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Repaired By</th>
                                <th>Mileage</th>
                                <th>Fuel Consumption</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($repairHistory as $repair): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($repair['reportDate']); ?></td>
                                <td><?php echo htmlspecialchars($repair['empId']); ?> </td>

                                <td><?php echo htmlspecialchars($repair['mileage']); ?> km</td>
                                <td><?php echo htmlspecialchars($repair['fuelCon']); ?> KMPL</td>
                                <td><?php echo nl2br(htmlspecialchars($repair['note'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No repair history found for this vehicle.</p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <br><br>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>
</body>
</html>