<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pby = $_POST["pby"];
    $inum = $_POST["inum"];

    $date = $_POST["date"];
    $amount = $_POST["amount"];
    $method = $_POST["method"];
    $remarks = $_POST["remarks"];
    $doc = $_POST["doc"];

   


    // Insert into database
    $sql = "INSERT INTO financial_payments (paidBy,invoiceNumber, paymentDate, amount, paymentMethod, remarks,documents) 
    VALUES ('$pby','$inum','$date','$amount','$method','$remarks','$doc')";
    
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
    <title> addFinanceManagerPayments</title>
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
            <a href="./customer.php">Customer</a>
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php" class="active">Financial</a>
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./humanresourse.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>

           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Payments</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form action="" method="POST" class="form">
                    
    
                    <div class="form-group">
                        <label for="managerName"> Your Manager ID:</label>
                        <input type="text" id="managerName" name="pby" placeholder="EMPF-XXX" required>
                    </div>
    
                    <div class="form-group">
                        <label for="managerName"> Invoice Number of bill:</label>
                        <input type="text" id="managerName" name="inum" placeholder="Enter invoice number of bill" required>
                    </div>
    
                    <div class="form-group">
                        <label for="paymentDate">Payment Date:</label>
                        <input type="date" id="paymentDate" name="date" required>
                    </div>
    
                    <div class="form-group">
                        <label for="paymentAmount">Payment Amount (in LKR):</label>
                        <input type="number" id="paymentAmount" name="amount" placeholder="Enter Payment Amount" required>
                    </div>
    
                    <div class="form-group">
                        <label for="paymentMethod">Payment Method:</label>
                        <select id="paymentMethod" name="method" required>
                            <option value="bankTransfer">Bank Transfer</option>
                            <option value="cheque">Cheque</option>
                            <option value="cash">Cash</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
    
                    <div class="form-group">
                        <label for="remarks">Remarks:</label>
                        <textarea id="remarks" name="remarks" placeholder="Add any remarks or additional details" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="supportingDocuments">Upload Supporting Documents (Invoice):</label>
                        <input type="file" id="supportingDocuments" name="doc" multiple >
                    </div>
    
                    <div class="form-group">
                        <button type="submit">Submit Payment</button>
                        <button type="reset">Reset</button>

                    </div>
                </form><br><br>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
