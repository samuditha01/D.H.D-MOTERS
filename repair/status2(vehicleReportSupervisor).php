<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize form values
$vehicleno = $brand = $model = $type = $name = $nic = $year = $color = $mileage = $enginetype = $fuel = $gear = $note = $history = '';
$date = date('Y-m-d'); // Set default date to today

// Check if vehicle number is provided and handle the update
if (isset($_POST['vehicleno'])) {
    $vehicleno = $_POST['vehicleno'];

    // Fetch data from the database based on vehicle number
    $sql = "SELECT * FROM vehicle INNER JOIN customer ON vehicle.nic = customer.NIC WHERE vehicle.vehicleno = '$vehicleno'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch data and populate the form fields
        $row = $result->fetch_assoc();
        $brand = $row['brand'];
        $model = $row['model'];
        $type = $row['type'];
        $name = $row['firstName'];
        $nic = $row['nic'];
        $year = $row['year'];
        $color = $row['color'];
        $mileage = $row['mileage'];
        $enginetype = $row['engineCapacity'];
        $fuel = $row['fuel'];
        $gear = $row['transmission'];
        $note = $row['note'];
        // Keep today's date for new reports
        // $history = $row['history'];
    } else {
        echo "<script>alert('No record found for this vehicle number.');</script>";
    }
}

// Update data when the Update button is clicked
if (isset($_POST['update'])) {
    $vehicleno = $_POST['vehicleno'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $type = $_POST['type'];
    $nic = $_POST['nic'];
    $year = $_POST['year'];
    $color = $_POST['color'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $gear = $_POST['transmission'];
    $note = $_POST['note'];
    $mid = $_POST['mid'];


    // $history = $_POST['history'];

    // Update the record in the database
    $update_sql = "INSERT INTO vehicle_report (mileage, fuelCon, reportDate, note, vehicleNo,empId) 
                   VALUES ('$mileage','$fuel','$date','$note','$vehicleno','$mid')";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Record created successfully!');</script>";
    } else {
        echo "Error creating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Vehicle Report</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
</head>
<body>
    <header>
        <h1>D.H.D MOTORS & PARTS</h1>
    </header>
    <div class="container">
        <aside class="sidebar" style="height: 180%;">
        <h2>Menu</h2>

        <a href="./customer.php">Customer</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./repairmanage.php">Work Orders</a>
            <a href="./status2(vehicleReportSupervisor).php"  class="active">Vehicle Reports</a>

            <a href="./financial.php">Paysheets</a>
            <a href="./humanresourse.php">Leaves</a>
            <a href="./logout.php">Log Out</a>
        </aside>
        <main class="content" style="height: 180%;">
            <div class="dashboard-header">
                <h2>Create Vehicle Report</h2>
            </div>
            <div>
                <form class="form" action="" method="POST">
                    <!-- Vehicle Number -->
                    <div class="form-group">
                        <label for="vehicleno">Vehicle No:</label>
                        <input type="text" id="vehicleno" name="vehicleno" value="<?php echo $vehicleno; ?>" required>
                        <div><button type="submit">Search</button></div>
                    </div>

                    <!-- Vehicle Brand -->
                    <div class="form-group">
                        <label for="brand">Vehicle Brand:</label>
                        <input type="text" id="brand" name="brand" value="<?php echo $brand; ?>">
                    </div>

                    <!-- Vehicle Model -->
                    <div class="form-group">
                        <label for="model">Vehicle Model:</label>
                        <input type="text" id="model" name="model" value="<?php echo $model; ?>">
                    </div>

                    <!-- Vehicle Type -->
                    <div class="form-group">
                        <label for="type">Vehicle Type:</label>
                        <select id="type" name="type">
                            <option value="sedan" <?php echo ($type == 'sedan' ? 'selected' : ''); ?>>Sedan</option>
                            <option value="suv" <?php echo ($type == 'suv' ? 'selected' : ''); ?>>SUV</option>
                            <option value="truck" <?php echo ($type == 'truck' ? 'selected' : ''); ?>>Truck</option>
                            <option value="hatchback" <?php echo ($type == 'hatchback' ? 'selected' : ''); ?>>Hatchback</option>
                            <option value="coupe" <?php echo ($type == 'coupe' ? 'selected' : ''); ?>>Coupe</option>
                            <option value="convertible" <?php echo ($type == 'convertible' ? 'selected' : ''); ?>>Convertible</option>
                        </select>
                    </div>

                    <!-- Owner's Name -->
                    <div class="form-group">
                        <label for="name">Owner's NIC:</label>
                        <input type="text" id="name" name="" value="<?php echo $nic; ?>">
                    </div>

                    <!-- Year of Manufacture -->
                    <div class="form-group">
                        <label for="year">Year of Manufacture:</label>
                        <input type="number" id="year" name="year" value="<?php echo $year; ?>">
                    </div>

                    <!-- Vehicle Color -->
                    <div class="form-group">
                        <label for="color">Vehicle Color:</label>
                        <input type="text" id="color" name="color" value="<?php echo $color; ?>">
                    </div>

                    <!-- Gear Type -->
                    <div class="form-group">
                        <label for="gear">Transmission:</label>
                        <input type="text" id="gear" name="gear" value="<?php echo $gear; ?>">
                    </div>

                    <div class="form-group">
                        <label for="enginetype">Engine Capacity:</label>
                        <input type="text" id="enginetype" name="enginetype" value="<?php echo $enginetype; ?>">
                    </div>

                    <!-- Mileage -->
                    <div class="form-group">
                        <label for="mileage">Mileage (in km):</label>
                        <input type="number" id="mileage" name="mileage" value="<?php echo $mileage; ?>">
                    </div>

                    <!-- Fuel -->
                    <div class="form-group">
                        <label for="fuel">Fuel Consumption(KMPL):</label>
                        <input type="text" id="fuel" name="fuel" value="<?php echo $fuel; ?>">
                    </div>

                    <!-- Date -->
                    <div class="form-group">
                        <label for="date">Date of Repair:</label>
                        <input type="date" id="date" name="date" value="<?php echo $date; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="note">Repair Note:</label>
                        <textarea id="note" name="note" rows="10"><?php echo $note; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="loanName">Your ID:</label>
                        <input type="text" id="mid" name="mid" placeholder="EMPF-XXX" >
                    </div>

                    <div class="form-group">
                        <button type="submit" name="update">Create Report</button>
                    </div><br>
                </form>
            </div>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>
</body>
</html>