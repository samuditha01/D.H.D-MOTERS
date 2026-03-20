


<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $orderid = $_POST["orderid"];
    $itemid = $_POST["itemid"];
    $itemname = $_POST["itemname"];
    $qty = $_POST["qty"];
    $date = $_POST["date"];
    $sname = $_POST["sname"];
    $status = $_POST["status"];
    $cm = $_POST["cm"];
    
   


    // Insert into database
    $sql = "INSERT INTO storeorder (orderid, itemid, itemname, qty, date,sname,status,cm) 
    VALUES ('$orderid','$itemid','$itemname','$qty','$date','$sname','$status','$cm')";
    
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
    <title>Stock Manager Order Form</title>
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
                <h2>Create New Stock Order</h2>
            </div>
<br>
            <form action="" class="form" method="POST">
                <div class="form-group">
                    <label for="orderId">Order ID:</label>
                    <input type="text" placeholder="ORD-XXX" id="orderId" name="orderid" required>
                </div>

                <div class="form-group">
                    <label for="itemId">Item ID:</label>
                    <input type="text" id="itemId" name="itemid" required>
                </div>

                <div class="form-group">
                    <label for="itemName">Item Name:</label>
                    <input type="text" id="itemName" name="itemname" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity Ordered:</label>
                    <input type="number" id="quantity" name="qty" required min="1">
                </div>

                <div class="form-group">
                    <label for="orderDate">Order Date:</label>
                    <input type="date" id="orderDate" name="date" required>
                </div>

                <div class="form-group">
                    <label for="supplier">Supplier Name:</label>
                    <input type="text" id="supplier" name="sname" required>
                </div>

                <div class="form-group">
                    <label for="orderStatus">Order Status:</label>
                    <select id="orderStatus" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="comments">Additional Comments:</label>
                    <textarea id="comments" name="cm" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <button type="submit">Submit Order</button>
                </div>
            </form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

</body>
</html>
