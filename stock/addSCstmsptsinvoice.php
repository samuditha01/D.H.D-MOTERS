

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
    $name = $_POST["name"];
    $nic = $_POST["nic"];
    $vno = $_POST["vno"];
    $date = $_POST["date"];
    $d = $_POST["d"];
    $amount = $_POST["amount"];
   
   


    // Insert into database
    $sql = "INSERT INTO stockcustomerinvoices (id, name, nic, vno, date,d,amount) 
    VALUES ('$id','$name','$nic','$vno','$date','$d','$amount')";
    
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
    <title>Stock Manager Report</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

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
            <!-- <a href="./sales.html">Sales</a>
            <a href="./vehicles.html">Vehicles</a> -->
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Create Stock Report</h2>
            </div>
<br>
<form action="" method="POST" class="form" id="invoice-form">
    <div class="form-group">
        <label for="invoice-id">Invoice ID:</label>
        <input type="text" id="invoice-id" name="id" placeholder="SPI-XXX" required>
    </div>

    <div class="form-group">
        <label for="customer-name">Customer Name:</label>
        <input type="text" id="customer-name" name="name" placeholder="Enter Customer Name" required>
    </div>

    <div class="form-group">
        <label for="customer-nic">Customer NIC:</label>
        <input type="text" id="customer-nic" name="nic" placeholder="Enter Customer NIC" required>
    </div>

    <div class="form-group">
        <label for="vehicle-no">Vehicle No:</label>
        <input type="text" id="vehicle-no" name="vno" placeholder="Enter Vehicle Number" required>
    </div>

    <div class="form-group">
        <label for="invoice-date">Invoice Date:</label>
        <input type="date" id="invoice-date" name="date" required>
    </div>

    <div class="form-group">
        <label for="description">Description:</label>
        <textarea id="description" name="d" placeholder="Enter Description" required></textarea>
    </div>

    <div class="form-group">
        <label for="amount">Amount (Rs.):</label>
        <input type="number" id="amount" name="amount" placeholder="Enter Amount in Rs." required oninput="calculateNetAmount()">
    </div>

    

    
    <div class="form-group">
        <button type="button" onclick="generatePDF()">Generate Invoice PDF</button>

        <button type="submit">Add Invoice</button>
        <button type="reset">Reset</button>
    </div>
</form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>
<script>

function generatePDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // Add Title at the top of the PDF
            doc.setFontSize(20);
            doc.text("D.H.D. MOTORS AND PARTS", 10, 10);

            // Get form values
            const invoiceID = document.getElementById("invoice-id").value;
            const customerName = document.getElementById("customer-name").value;
            const customerNIC = document.getElementById("customer-nic").value;
            const vehicleNo = document.getElementById("vehicle-no").value;
            const invoiceDate = document.getElementById("invoice-date").value;
            const description = document.getElementById("description").value;
            const amount = document.getElementById("amount").value;
            // const promotionAmount = document.getElementById("promotion-amount").value;
            // const netAmount = document.getElementById("net-amount").value;

            // Add invoice details to the PDF
            doc.setFontSize(12);
            doc.text(`Invoice ID: ${invoiceID}`, 10, 20);
            doc.text(`Customer Name: ${customerName}`, 10, 30);
            doc.text(`Customer NIC: ${customerNIC}`, 10, 40);
            doc.text(`Vehicle No: ${vehicleNo}`, 10, 50);
            doc.text(`Invoice Date: ${invoiceDate}`, 10, 60);
            doc.text(`Description: ${description}`, 10, 70);
            doc.text(`Amount (Rs.): ${amount}`, 10, 80);
            // doc.text(`Promotion Amount (Rs.): ${promotionAmount}`, 10, 90);
            // doc.text(`Net Amount (Rs.): ${netAmount}`, 10, 100);

            // Save the generated PDF
            doc.save("invoice-details.pdf");
        }
</script>
</body>
</html>
