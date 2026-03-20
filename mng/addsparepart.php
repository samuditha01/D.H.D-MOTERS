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
            <a href="./customer.php">Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php" class="active">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Add Spare Part</h2>
            </div>
<br>
            <form action="/submitSparePart" class="form" method="POST">
                <div class="form-group">
                    <label for="partNumber">Part Number:</label>
                    <input type="text" id="partNumber" name="partNumber" required>
                </div>

                <div class="form-group">
                    <label for="partName">Part Name:</label>
                    <input type="text" id="partName" name="partName" required>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" min="1" required>
                </div>

                <div class="form-group">
                    <label for="price">Price (Rs.):</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="supplierName">Supplier Name:</label>
                    <input type="text" id="supplierName" name="supplierName" required>
                </div>

                <div class="form-group">
                    <label for="deliveryDate"> Delivered Date:</label>
                    <input type="date" id="deliveryDate" name="deliveryDate" required>
                </div>

                <div class="form-group">
                    <label for="partDescription">Part Description:</label>
                    <textarea id="partDescription" name="partDescription" rows="4" required></textarea>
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
