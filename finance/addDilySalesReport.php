<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Sales Report</title>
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
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" class="active">Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./humanresourse.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Create Daily Sales Report</h2>
            </div>
<br>
<form action="/submitDailySalesReport" class="form" method="POST">
    <div class="form-group">
        <label for="date">Date:</label>
        <input type="date" id="date" name="date" required>
    </div>

    <div class="form-group">
        <label for="totalSales">Total Sales (Rs.):</label>
        <input type="number" id="totalSales" name="totalSales" required min="0">
    </div>

    <div class="form-group">
        <label for="repairedVehicles">Repaired Vehicles (Comma-separated):</label>
        <input type="text" id="repairedVehicles" name="repairedVehicles" required>
    </div>

    <div class="form-group">
        <label for="discountsGiven">Total Discounts Given (Rs.):</label>
        <input type="number" id="discountsGiven" name="discountsGiven" required min="0">
    </div>

    <div class="form-group">
        <label for="avgSalePerItem">Average Sale per Item (Rs.):</label>
        <input type="number" id="avgSalePerItem" name="avgSalePerItem" required min="0">
    </div>

    <div class="form-group">
        <button type="submit">Submit Report</button>
        <button type="reset">Reset</button>

    </div>
</form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

</body>
</html>
