
<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST["name"];
    $fb = $_POST["fb"];
    $rate = $_POST["rate"];
    $cm = $_POST["cm"];
 





    // Insert into database
    $sql = "INSERT INTO suppleirfeedbacks (name, date, rate, cm) 
    VALUES ('$name','$fb','$rate','$cm')";
    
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
    <title>Add Spare Parts</title>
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
            <!-- <a href="./customer.php">Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a> -->
            <a href="./store.php" class="active">Stock</a>
            <!-- <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a> -->
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Add Spare Part</h2>
            </div>
<br>
<form action="" class="form" method="POST">
    <div class="form-group">
        <label for="supplierName">Supplier Name:</label>
        <input type="text" id="supplierName" name="name" required>
    </div>

    <div class="form-group">
        <label for="feedbackDate">Feedback Date:</label>
        <input type="date" id="feedbackDate" name="fb" required>
    </div>

    <div class="form-group">
        <label for="rating">Rating:</label>
        <select id="rating" name="rate" required>
            <option value="1/5">1/5</option>
            <option value="2/5">2/5</option>
            <option value="3/5">3/5</option>
            <option value="4/5">4/5</option>
            <option value="5/5">5/5</option>
        </select>
    </div>

    <div class="form-group">
        <label for="comments">Comments:</label>
        <textarea id="comments" name="cm" required></textarea>
    </div>

    <div class="form-group">
        <button type="submit">Submit Feedback</button>
        <button type="reset">Reset </button>

    </div>
</form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

</body>
</html>
