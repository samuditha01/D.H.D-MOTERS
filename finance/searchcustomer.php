<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$nic = $fname = $lname = $email = $phone = $vehicleno = $address = $gender = "";
$vehicles = [];

// Fetch data when NIC is submitted
if (isset($_POST['fetch'])) {
    $nic = $_POST['nic'];

    // Fetch customer data and their vehicles based on NIC
    $query = "SELECT customer.*, vehicle.vehicleno FROM customer 
              LEFT JOIN vehicle ON customer.NIC = vehicle.nic 
              WHERE customer.NIC = '$nic'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Loop through the results and populate the form fields
        $row = $result->fetch_assoc();
        $fname = $row['firstName'];
        $lname = $row['lastName'];
        $email = $row['email'];
        $phone = $row['phone'];
        $address = $row['address'];
        $gender = $row['gender'];

        // Display all vehicles (multiple vehicles per NIC)
        $vehicles = [];
        do {
            $vehicles[] = $row['vehicleno'];  // Collect all vehicle numbers associated with this NIC
        } while ($row = $result->fetch_assoc());
    } else {
        echo "<script>alert('No record found for NIC: $nic');</script>";
    }
}

// Delete record when the Delete button is clicked
if (isset($_POST['delete'])) {
    $nic = $_POST['nic'];

    // Delete customer record from the database
    $deleteQuery = "DELETE FROM customer WHERE nic='$nic'";

    if ($conn->query($deleteQuery) === TRUE) {
        echo "<script>alert('Customer Record Deleted Successfully');</script>";
        // Clear form fields after deletion
        $nic = $fname = $lname = $email = $phone = $vehicleno = $address = $gender = "";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

// Update data when the Update button is clicked
if (isset($_POST['update'])) {
    $nic = $_POST['nic'];
    $fname = $_POST['firstName'];
    $lname = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $vehicleno = $_POST['vehicleno'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];

    // Update customer data in the database
    $updateQuery = "UPDATE customer 
                    SET firstName='$fname', lastName='$lname', email='$email', phone='$phone', vehicleno='$vehicleno', address='$address', gender='$gender' 
                    WHERE nic='$nic'";

    if ($conn->query($updateQuery) === TRUE) {
        echo "<script>alert('Customer Record Updated Successfully');</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Customer</title>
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
            <h2>Search Customer</h2>
        </div>

        <div>
            <!-- Form to fetch customer data -->
            <form method="POST" class="form">
                <br>
                <label for="nic">Enter NIC:</label>
                <div class="form-group">
                    <input type="text" id="nic" name="nic" value="<?= htmlspecialchars($nic) ?>" required>
                    <button type="submit" name="fetch">🔍 Search</button>
                </div>
            </form>

            

            <!-- Form to display and update customer data -->
            <form method="POST" class="form">
                <div class="form-group">
                    <input type="hidden" name="nic" value="<?= htmlspecialchars($nic) ?>">

                    <label for="fname">First Name:</label>
                    <input type="text" id="fname" name="fname" value="<?= htmlspecialchars($fname) ?>" required><br><br>

                    <label for="lname">Last Name:</label>
                    <input type="text" id="lname" name="lname" value="<?= htmlspecialchars($lname) ?>" required><br><br>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required><br><br>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" required><br><br>

                    <label for="address">Address:</label>
                    <textarea id="address" name="address"><?= htmlspecialchars($address) ?></textarea><br><br>

                    <label for="vehicles">Vehicles:</label>
                    <input type="text" id="vehicles" name="vehicles" value="<?= implode(", ", $vehicles) ?>" readonly><br><br>

                    <label for="gender">Gender:</label>
                    <select id="gender" name="gender">
                        <option value="Male" <?= $gender == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $gender == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select><br><br>

                </div>
            </form>
        </div>
    </main>
</div>

</body>
</html>
