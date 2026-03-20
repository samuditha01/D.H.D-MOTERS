
<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pno = $_POST["pno"];
    $pname = $_POST["pname"];
    $qty = $_POST["qty"];
    $price = $_POST["price"];
    $sname = $_POST["sname"];
    $date = $_POST["date"];
    $d = $_POST["d"];
    
   


    // Insert into database
    $sql = "INSERT INTO spareparts (pno, pname, qty, price, sname,date,d) 
    VALUES ('$pno','$pname','$qty','$price','$sname','$date','$d')";
    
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
            <!-- <a href="./customer.html">Customer</a>
            <a href="./financial.html">Financial</a>
            <a href="./humanresourse.html">Human Resource</a>
            <a href="./repairmanage.html">Repair Manage</a> -->
            <a href="./store.php" class="active">Stock</a>
            <!-- <a href="./sales.html">Sales</a> -->
            <!-- <a href="./vehicles.html">Vehicles</a> -->
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Add Spare Part</h2>
            </div>
<br>
            <form action="" class="form" method="POST">
                <div class="form-group">
                    <label for="partNumber">Part Number:</label>
                    <input type="text" placeholder="SP-XXX" id="partNumber" name="pno" required>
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
                    <label for="price">Price (Rs.):</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="supplierName">Supplier Name:</label>
                    <input type="text" id="supplierName" name="sname" required>
                </div>

                <div class="form-group">
                    <label for="deliveryDate"> Delivered Date:</label>
                    <input type="date" id="deliveryDate" name="date" required>
                </div>

                <div class="form-group">
                    <label for="partDescription">Part Description:</label>
                    <textarea id="partDescription" name="d" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <button type="submit">Add Spare Part</button>
                </div>
            </form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

</body>
</html>
