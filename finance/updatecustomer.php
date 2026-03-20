<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$nic = $fname = $lname = $email = $phone = $vehicleno = $address = $gender = "";

// Fetch data when NIC is submitted
if (isset($_POST['fetch'])) {
    $nic = $_POST['nic'];

    // Fetch customer data based on NIC
    $query = "SELECT * FROM customer WHERE nic = '$nic'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Populate form fields with data
        $row = $result->fetch_assoc();
        $fname = $row['firstName'];
        $lname = $row['lastName'];
        $email = $row['email'];
        $phone = $row['phone'];
        $vehicleno = $row['vehicleno'];
        $address = $row['address'];
        $gender = $row['gender'];
    } else {
        echo "<script>alert('No record found for NIC: $nic');</script>";
    }
}
// Delete record when the Delete button is clicked
if (isset($_POST['delete'])) {
    $nic = $conn->real_escape_string($_POST['nic']);

    // First delete from vehicle table if needed
    $conn->query("DELETE FROM vehicle WHERE nic='$nic'");
    
    // Then delete from customer table
    if ($conn->query("DELETE FROM customer WHERE nic='$nic'") === TRUE) {
        echo "<script>alert('Customer Record Deleted Successfully');</script>";
        // Clear form fields
        $nic = $fname = $lname = $email = $phone = $vehicleno = $address = $gender = "";
    } else {
        echo "<script>alert('Error deleting record');</script>";
    }
}

// Update data when the Update button is clicked
if (isset($_POST['update'])) {
    $nic = $_POST['nic'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];

    // Update customer data in the database
    $updateQuery = "UPDATE customer 
                    SET firstName='$fname', lastName='$lname', email='$email', phone='$phone', address='$address', gender='$gender' 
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
    <title> addNewcustomer</title>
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
            <a href="./customer.php" class="active">Customer</a>
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./leave.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>



           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Edit Customer</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
    <!-- Form to fetch customer data -->
    <form method="POST" class="form">
        <label for="nic">Enter NIC:</label>
        <input type="text" id="nic" name="nic" value="<?= htmlspecialchars($nic) ?>" required>
        <button type="submit" name="fetch">Fetch Customer</button>
    </form>
<br>
    <!-- Form to display and update customer data -->
    <form method="POST" class="form">
        <div class="form-group">
        <input type="hidden" name="nic" value="<?= htmlspecialchars($nic) ?>">
        <label for="fname">First Name:</label>
        <input type="text" id="fname" name="fname" value="<?= htmlspecialchars($fname) ?>"><br><br>

        <label for="lname">Last Name:</label>
        <input type="text" id="lname" name="lname" value="<?= htmlspecialchars($lname) ?>"><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>"><br><br>

       
        <label for="address">Address:</label>
        <textarea id="address" name="address"><?= htmlspecialchars($address) ?></textarea><br><br>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender">
            <option value="Male" <?= $gender == 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $gender == 'Female' ? 'selected' : '' ?>>Female</option>
        </select><br><br>

        <button type="submit" name="update">Update Customer</button>
        <button type="submit" name="delete">Delete Customer</button>

        </div>
    </form>
</body>
</html>
