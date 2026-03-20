

<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no = $_POST["no"];
    $pname = $_POST["pname"];
    $qty = $_POST["qty"];
    $reason = $_POST["reason"];
    $date = $_POST["date"];
    $sname = $_POST["sname"];
    $cm = $_POST["cm"];
   

    // Insert into database
    $sql = "INSERT INTO returnspareparts (no, pname, qty, reason, date,sname,cm) 
    VALUES ('$no','$pname','$qty','$reason','$date','$sname','$cm')";
    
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
    <title>Return Spare Parts</title>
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
            <!-- <a href="./customer.html">Customer</a> -->
            <!-- <a href="./financial.html">Financial</a> -->
            <!-- <a href="./humanresourse.html">Human Resource</a> -->
            <!-- <a href="./repairmanage.html">Repair Manage</a> -->
            <a href="./store.php" class="active">Stock</a>
            <!-- <a href="./sales.html">Sales</a> -->
            <!-- <a href="./vehicles.html">Vehicles</a> -->
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Return Spare Parts</h2>
            </div>
<br>
            <form action="" class="form" method="POST">
                <div class="form-group">
                    <label for="partNumber">Part Number:</label>
                    <input type="text" id="partNumber" placeholder="SP-XXX" name="no" required>
                </div>

                <div class="form-group">
                    <label for="partName">Part Name:</label>
                    <input type="text" id="partName" name="pname" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="qty" min="1" required>
                </div>

                <div class="form-group">
                    <label for="returnReason">Reason for Return:</label>
                    <select id="returnReason" name="reason" required>
                        <option value="defective">Defective</option>
                        <option value="wrongPart">Wrong Part Delivered</option>
                        <option value="customerReturn">Customer Return</option>
                        <option value="damaged">Damaged</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="returnDate">Return Date:</label>
                    <input type="date" id="returnDate" name="date" required>
                </div>

                <div class="form-group">
                    <label for="supplierName">Supplier Name:</label>
                    <input type="text" id="supplierName" name="sname" required>
                </div>

                <div class="form-group">
                    <label for="additionalComments">Additional Comments:</label>
                    <textarea id="additionalComments" name="cm" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <button type="submit">Submit Return</button>
                </div>
            </form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

</body>
</html>
