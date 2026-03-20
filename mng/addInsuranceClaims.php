

<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $num = $_POST["num"];
    $type = $_POST["type"];
    $date = $_POST["date"];
    $d = $_POST["d"];
    $amount = $_POST["amount"];
    $name = $_POST["name"];
    $doc = $_POST["doc"];

    



    // Insert into database
    $sql = "INSERT INTO insurance_claims (policyNumber, claim, date, description, amount,nic,documents) 
    VALUES ('$num','$type','$date','$d','$amount','$name','$doc')";
    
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
    <title> addInsuranceClaims</title>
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
            <a href="./customer.php" >Customer</a>
            <a href="./financial.php" class="active">Financial</a>
            <a href="./humanresourse.php" >Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add Insurance Claims</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
              
            <form action="" method="POST" class="form" enctype="multipart/form-data">
                    <!-- Policy Number -->
                    <div class="form-group">
                        <label for="policyNumber">Policy Number:</label>
                        <input type="text" id="policyNumber" name="num" placeholder="POLICY-XXXX" required>
                    </div>
    
                    <!-- Claim Type -->
                    <div class="form-group">
                        <label for="claimType">Claim Type:</label>
                        <select id="claimType" name="type" required>
                            <option value="accident">Accident</option>
                            <option value="theft">Theft</option>
                            <option value="naturalDisaster">Natural Disaster</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
    
                    <div class="form-group">
                        <label for="incidentDate">Date of Incident:</label>
                        <input type="date" id="incidentDate" name="date" required>
                    </div>
    
                    <div class="form-group">
                        <label for="incidentDescription">Description of Incident:</label>
                        <textarea id="incidentDescription" name="d" placeholder="Describe the incident in detail" rows="4" required></textarea>
                    </div>
    
                    <div class="form-group">
                        <label for="claimAmount">Claim Amount (in LKR):</label>
                        <input type="number" id="claimAmount" name="amount" placeholder="Enter Claim Amount" required>
                    </div>
    
                    <div class="form-group">
                        <label for="claimantName">Claimant NIC:</label>
                        <input type="text" id="claimantName" name="name" placeholder="Enter Claimant's NIC" required>
                    </div>
    
                   

                    <div class="form-group">
                        <label for="supportingDocuments">Upload supporting Document:</label>
                        <input type="file" id="supportingDocuments" name="doc" multiple>
                    </div>
    
                    <div class="form-group">
                        <button type="submit">Submit Claim</button>
                        <button type="reset">reset</button>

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
