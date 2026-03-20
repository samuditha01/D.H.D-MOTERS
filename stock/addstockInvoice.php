

<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["id"];
    $date = $_POST["date"];
    $name = $_POST["name"];
    $num = $_POST["num"];
    $pname = $_POST["pname"];
    $qty = $_POST["qty"];
    $price = $_POST["price"];
    $total = $_POST["total"];
    $status = $_POST["status"];
    $doc = $_POST["doc"];


   


    // Insert into database
    $sql = "INSERT INTO stockinvoices (id, date, name, num, pname,qty,price,total,status,doc) 
    VALUES ('$id','$date','$name','$num','$pname','$qty','$price','$total','$status','$doc')";
    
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
    <title>Stock Manager Invoice Form</title>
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
            <!-- <a href="./dashboard.html">Das/hboa/rd</a> -->
            <!-- <a href="./customer.html">Customer</a>
            <a href="./financial.html">Financial</a>
            <a href="./humanresourse.html">Human Resource</a>
            <a href="./repairmanage.html">Repair Manage</a> -->
            <a href="./store.php" class="active">Stock</a>
            <!-- <a href="./sales.html">Sales</a>
            <a href="./vehicles.html">Vehicles</a> -->
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Create Stock Invoice</h2>
            </div>
<br>
            <form action="" class="form" method="POST">
                <div class="form-group">
                    <label for="invoiceId">Invoice ID:</label>
                    <input type="text" id="invoiceId" name="id" required>
                </div>

                <div class="form-group">
                    <label for="invoiceDate">Invoice Date:</label>
                    <input type="date" id="invoiceDate" name="date" required>
                </div>

                <div class="form-group">
                    <label for="supplierName">Supplier Name:</label>
                    <input type="text" id="supplierName" name="name" required>
                </div>

                <div class="form-group">
                    <label for="itemId">Spare Part Number:</label>
                    <input type="text" id="itemId" placeholder="SP-XXX" name="num" required>
                </div>

                <div class="form-group">
                    <label for="itemName">Spare Part Name:</label>
                    <input type="text" id="itemName" name="pname" required>
                </div>

                <div class="form-group">
                    <label for="itemQuantity">Quantity:</label>
                    <input type="number" id="itemQuantity" name="qty" required min="1">
                </div>

                <div class="form-group">
                    <label for="itemPrice">Price per Item (Rs.):</label>
                    <input type="number" id="itemPrice" name="price" required min="0">
                </div>

                <div class="form-group">
                    <label for="totalPrice">Total Price (Rs.):</label>
                    <input type="number" id="totalPrice" name="total" required min="0" readonly>
                </div>
                

                <div class="form-group">
                    <label for="paymentStatus">Payment Status:</label>
                    <select id="paymentStatus" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>

                
                <div class="form-group">
                    <label for="supportingDocuments">Upload Invoice:</label>
                    <input type="file" id="supportingDocuments" name="doc" multiple >
                </div>


                <div class="form-group">
                    <button type="submit">Generate Invoice</button>
                </div>
            </form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <script>
        // JavaScript to calculate total price when quantity or price is updated
        const quantityInput = document.getElementById('itemQuantity');
        const priceInput = document.getElementById('itemPrice');
        const totalPriceInput = document.getElementById('totalPrice');

        function calculateTotalPrice() {
            const quantity = parseFloat(quantityInput.value);
            const price = parseFloat(priceInput.value);
            if (!isNaN(quantity) && !isNaN(price)) {
                totalPriceInput.value = quantity * price;
            }
        }

        quantityInput.addEventListener('input', calculateTotalPrice);
        priceInput.addEventListener('input', calculateTotalPrice);
    </script>

</body>
</html>
