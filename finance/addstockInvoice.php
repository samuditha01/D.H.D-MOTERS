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
                <h2>Create Stock Invoice</h2>
            </div>
<br>
            <form action="/submitInvoice" class="form" method="POST">
                <div class="form-group">
                    <label for="invoiceId">Invoice ID:</label>
                    <input type="text" id="invoiceId" name="invoiceId" required>
                </div>

                <div class="form-group">
                    <label for="invoiceDate">Invoice Date:</label>
                    <input type="date" id="invoiceDate" name="invoiceDate" required>
                </div>

                <div class="form-group">
                    <label for="supplierName">Supplier Name:</label>
                    <input type="text" id="supplierName" name="supplierName" required>
                </div>

                <div class="form-group">
                    <label for="itemId">Spare Part Number:</label>
                    <input type="text" id="itemId" name="itemId" required>
                </div>

                <div class="form-group">
                    <label for="itemName">Spare Part Name:</label>
                    <input type="text" id="itemName" name="itemName" required>
                </div>

                <div class="form-group">
                    <label for="itemQuantity">Quantity:</label>
                    <input type="number" id="itemQuantity" name="itemQuantity" required min="1">
                </div>

                <div class="form-group">
                    <label for="itemPrice">Price per Item (Rs.):</label>
                    <input type="number" id="itemPrice" name="itemPrice" required min="0">
                </div>

                <div class="form-group">
                    <label for="totalPrice">Total Price (Rs.):</label>
                    <input type="number" id="totalPrice" name="totalPrice" required min="0" readonly>
                </div>
                <div class="form-group">
                    <label for="totalPrice">Discount (Rs.):</label>
                    <input type="number" id="totalPrice" name="totalPrice" required min="0" readonly>
                </div>

                <div class="form-group">
                    <label for="paymentStatus">Payment Status:</label>
                    <select id="paymentStatus" name="paymentStatus" required>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>

                
                <div class="form-group">
                    <label for="supportingDocuments">Upload Invoice:</label>
                    <input type="file" id="supportingDocuments" name="supportingDocuments[]" multiple required>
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
