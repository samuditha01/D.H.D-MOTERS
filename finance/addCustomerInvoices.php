<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$fname = $nic = $vehicleno = $note = '';

// Fetch promotions from database
$promotions = [];
$sql_promos = "SELECT * FROM customer_promos";
$result_promos = $conn->query($sql_promos);
if ($result_promos->num_rows > 0) {
    while($row = $result_promos->fetch_assoc()) {
        $promotions[] = $row;
    }
}

// Handle vehicle search
if (isset($_POST['search_vehicle'])) {
    $vehicleno = $conn->real_escape_string($_POST['vehicleno']);
    
    // Fetch data from the database based on vehicle number
    $sql = "SELECT customer.firstName, customer.NIC, vehicle_report.note 
            FROM vehicle 
            INNER JOIN customer ON vehicle.nic = customer.NIC 
            INNER JOIN vehicle_report ON vehicle.vehicleno = vehicle_report.vehicleno
            WHERE vehicle.vehicleno = '$vehicleno' ORDER BY vehicle_report.reportId DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fname = $row['firstName'];
        $nic = $row['NIC'];
        $note = $row['note']; // Get the note from vehicle_report
    } else {
        echo "<script>alert('Vehicle not found');</script>";
    }
}

// Handle invoice submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_invoice'])) {
    // Validate and sanitize inputs
    $id = $conn->real_escape_string($_POST['id']);
    $fname = $conn->real_escape_string($_POST['fname']);
    $nic = $conn->real_escape_string($_POST['nic']);
    $vehicleno = $conn->real_escape_string($_POST['vehicleno']);
    $date = $conn->real_escape_string($_POST['date']);
    $d = $conn->real_escape_string($_POST['d']);
    $amount = floatval($_POST['amount']);
    $promo = $conn->real_escape_string($_POST['promo']);
    $pamount = floatval($_POST['pamount']);
    $netamount = floatval($_POST['netamount']);

    // Insert into database
    $sql = "INSERT INTO customer_invoices (nic, vehicleNo, date, description, amount, promotion, promotionAmount, netAmount) 
            VALUES ('$nic','$vehicleno','$date','$d','$amount','$promo','$pamount','$netamount')";
    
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
    <title>Add Customer Invoices</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        // Function to extract and sum prices from description
        function calculateTotalFromDescription() {
            const description = document.getElementById("description").value;
            const lines = description.split('\n');
            let total = 0;
            
            lines.forEach(line => {
                // Skip empty lines
                if (!line.trim()) return;
                
                // Check if line matches the pattern "item = price"
                if (line.includes('=')) {
                    const parts = line.split('=');
                    if (parts.length >= 2) {
                        const pricePart = parts[parts.length - 1].trim(); // Get the last part after last =
                        
                        // Extract numeric value (handles formats like "Rs. 1,000.00" or "13000.00")
                        const numericValue = pricePart.replace(/[^\d.]/g, '');
                        const price = parseFloat(numericValue);
                        
                        if (!isNaN(price)) {
                            total += price;
                        }
                    }
                }
            });
            
            // Update the amount field only if we found valid prices
            if (total > 0) {
                document.getElementById("amount").value = total.toFixed(2);
                applyPromotion(); // Update promotion calculations
            }
        }

        function applyPromotion() {
            const amount = parseFloat(document.getElementById("amount").value) || 0;
            const promoSelect = document.getElementById("promotion-type");
            const selectedOption = promoSelect.options[promoSelect.selectedIndex];
            const discountPercentage = parseFloat(selectedOption.getAttribute('data-discount')) || 0;
            
            // Calculate discount amount
            const discountAmount = amount * (discountPercentage / 100);
            document.getElementById("promotion-amount").value = discountAmount.toFixed(2);
            
            // Calculate net amount
            const netAmount = amount - discountAmount;
            document.getElementById("net-amount").value = netAmount.toFixed(2);
        }

        function resetForm() {
            document.getElementById("invoice-form").reset();
            document.getElementById("promotion-amount").value = '';
            document.getElementById("net-amount").value = '';
        }

        function generatePDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            doc.setFontSize(20);
            doc.text("D.H.D. MOTORS AND PARTS", 105, 15, null, null, 'center');

            const customerName = document.getElementById("customer-name").value;
            const customerNIC = document.getElementById("customer-nic").value;
            const vehicleNo = document.getElementById("vehicle-no").value;
            const invoiceDate = document.getElementById("invoice-date").value;
            const description = document.getElementById("description").value;
            const amount = document.getElementById("amount").value;
            const promotionType = document.getElementById("promotion-type").options[document.getElementById("promotion-type").selectedIndex].text;
            const promotionAmount = document.getElementById("promotion-amount").value;
            const netAmount = document.getElementById("net-amount").value;

            let yPos = 40;
            doc.setFontSize(12);
            doc.text(`Invoice Date: ${invoiceDate}`, 20, yPos);
            doc.text(`Customer Name: ${customerName}`, 20, yPos + 10);
            doc.text(`Customer NIC: ${customerNIC}`, 20, yPos + 20);
            doc.text(`Vehicle No: ${vehicleNo}`, 20, yPos + 30);
            
            // Format description with itemized prices
            const descLines = description.split('\n');
            let descY = yPos + 40;
            doc.text("Description:", 20, descY);
            descY += 10;
            
            descLines.forEach(line => {
                if (line.trim()) {
                    doc.text(line, 25, descY);
                    descY += 7;
                }
            });
            
            doc.text(`Amount (Rs.): ${amount}`, 20, descY + 10);
            doc.text(`Promotion: ${promotionType}`, 20, descY + 20);
            doc.text(`Discount Amount (Rs.): ${promotionAmount}`, 20, descY + 30);
            
            doc.setFontSize(14);
            doc.setFont(undefined, 'bold');
            doc.text(`Net Amount (Rs.): ${netAmount}`, 20, descY + 45);

            doc.save("invoice-details.pdf");
        }

        // Add event listeners when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Calculate total when description changes
            document.getElementById("description").addEventListener('input', function() {
                // Only auto-calculate if amount field is empty
                if (!document.getElementById("amount").value) {
                    calculateTotalFromDescription();
                }
            });
            
            // Also calculate when leaving the description field
            document.getElementById("description").addEventListener('blur', calculateTotalFromDescription);
        });
    </script>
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
                <h2>Add New Customer Invoices</h2>
            </div>
            <div>
                <form action="" method="POST" class="form" id="invoice-form">
                    <!-- Search section -->
                     <br><br>
                    <div class="form-group">
                        <label for="vehicle-no">Vehicle No:</label>
                        <input type="text" id="vehicle-no" name="vehicleno" value="<?php echo htmlspecialchars($vehicleno); ?>" placeholder="Enter Vehicle Number" >
                        <button type="submit" name="search_vehicle">Search Vehicle</button>
                    </div>

                    <div class="form-group">
                        <label for="customer-name">Customer Name:</label>
                        <input type="text" id="customer-name" name="fname" value="<?php echo htmlspecialchars($fname); ?>" placeholder="Enter Customer Name" >
                    </div>

                    <div class="form-group">
                        <label for="customer-nic">Customer NIC:</label>
                        <input type="text" id="customer-nic" name="nic" value="<?php echo htmlspecialchars($nic); ?>" placeholder="Enter Customer NIC" >
                    </div>

                    <div class="form-group">
                        <label for="invoice-date">Invoice Date:</label>
                        <input type="date" id="invoice-date" name="date" value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="d" rows="10" placeholder="Enter Description"><?php echo isset($note) ? htmlspecialchars($note) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount (Rs.):</label>
                        <input type="number" id="amount" name="amount" placeholder="Enter Amount in Rs." oninput="applyPromotion()">
                    </div>

                    <div class="form-group">
                        <label for="promotion-type">Promotion Type:</label>
                        <select id="promotion-type" name="promo" onchange="applyPromotion()">
                            <option value="">-- Select Promotion --</option>
                            <?php foreach ($promotions as $promo): ?>
                                <?php 
                                    // Extract discount value from string (e.g., "10%" -> 10)
                                    $discount_value = floatval($promo['discount']);
                                ?>
                                <option value="<?= htmlspecialchars($promo['type']) ?>" 
                                        data-discount="<?= $discount_value ?>">
                                    <?= htmlspecialchars($promo['type']) ?> - 
                                    <?= $discount_value ?>%
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="promotion-amount">Promotion Amount (Rs.):</label>
                        <input type="number" id="promotion-amount" name="pamount" placeholder="Enter Promotion Amount in Rs." readonly>
                    </div>

                    <div class="form-group">
                        <label for="net-amount">Net Amount (Rs.):</label>
                        <input type="number" id="net-amount" name="netamount" placeholder="Net Amount in Rs." readonly>
                    </div>

                    <div class="form-group">
                        <button type="button" onclick="generatePDF()">Generate Invoice PDF</button>
                        <button type="submit" name="submit_invoice">Add Invoice</button>
                        <button type="reset" onclick="resetForm()">Reset</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>
   
</body>
</html>