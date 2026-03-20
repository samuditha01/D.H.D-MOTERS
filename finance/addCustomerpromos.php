

<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST["type"];
    $discount = $_POST["discount"];
    $eid = $_POST["eid"];

    

    





    // Insert into database
    $sql = "INSERT INTO customer_promos (type, discount,empId) 
    VALUES ('$type','$discount','$eid')";
    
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
    <title> addCustomerPromotions</title>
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
            <a href="./customer.php" class="active">Customer</a>
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php" >Financial</a>
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./humanresourse.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Customer Promotions</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
            <form action="" method="POST" class="form">
                   
                    <div class="form-group">
                        <label for="promotion-type">Promotion Type:</label>
                        <input type="text" id="promotion-type" name="type" placeholder="Enter Promotion Type" required>
                    </div>
                    <div class="form-group">
                        <label for="discount">Discount (%):</label>
                        <input type="number" id="discount" name="discount" placeholder="Enter Discount Percentage" required min="0" max="100">
                    </div>

                    <div class="form-group">
                        <label for="customer-name">Your Manager ID:</label>
                        <input type="text" id="eid" name="eid"  placeholder="EMPF-XXX" >
                    </div>
                    <div class="form-group">
                        <button type="submit">Add Promotion</button>
                        <button type="reset">Reset</button>
                    </div>
                </form>
             <br><br>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
