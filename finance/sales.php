<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "testdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->error);
}

// Handle report generation
$message = "";
if (isset($_POST['generate_report'])) {
    $today = date("Y-m-d");
    
    // Check if report exists
    $check = $conn->query("SELECT * FROM dailySalesReport WHERE date = '$today'");
    if ($check->num_rows > 0) {
        $message = "<div class='alert'>Report already exists for today!</div>";
    } else {
        // Calculate totals
        $result = $conn->query("
            SELECT 
                SUM(netAmount) as sales,
                SUM(promotionAmount) as discounts,
                COUNT(*) as count,
                AVG(netAmount) as average
            FROM customer_invoices 
            WHERE date = '$today'
        ");
        
        $data = $result->fetch_assoc();
        
        // Insert report
        $conn->query("
            INSERT INTO dailySalesReport 
            (date, totalSales, totalDiscounts, invoiceCount, average, empId)
            VALUES (
                '$today',
                {$data['sales']},
                {$data['discounts']},
                {$data['count']},
                {$data['average']},
                'EMPF-01'


            )
        ");
        
        $message = "<div class='success'>Report generated successfully!</div>";
    }
}

// Get today's date for display
$today = date("Y-m-d");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> sales</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">
   <style>







.btn {
    background-color:#2ab79b;
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: background-color 0.3s;
}

.btn:hover {
    background-color: #2980b9;
}

.footer {
    background-color: #2c3e50;
    color: white;
    text-align: center;
    padding: 1rem;
    font-size: 0.9rem;
}

/* styles2.css - Sales specific styles */
.report-card {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.report-card h2 {
    margin-top: 0;
    color: #2c3e50;
    font-size: 1.3rem;
}

.summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-top: 1.5rem;
}

.summary-item {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 6px;
    text-align: center;
}

.summary-item h3 {
    margin-top: 0;
    color: #7f8c8d;
    font-size: 1rem;
}

.summary-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: #2c3e50;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

table th, table td {
    padding: 0.8rem;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #f8f9fa;
    color: #2c3e50;
    font-weight: 600;
}

table tr:hover {
    background-color: #f5f7fa;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    
    .sidebar {
        width: 100%;
    }
    
    .summary {
        grid-template-columns: 1fr;
    }
}
   </style>

  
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
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php" class="active">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./leave.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>



           
        </aside>
    </aside>
    <main class="content">
        <div class="dashboard-header">
            <h2>Daily Sales Report</h2>
           <!-- <button>
                <a style=" color: #32d2ac;" href="addSalesManager.html">+ Add Sales Manager</a>
              </button>       -->
              </div> 
       

       
        <div class="cards">
            
           


        <div class="container">
        
        <div class="report-card">
            
            <?php echo $message; ?>
            
            <form method="post">
                <button type="submit" name="generate_report" class="btn">
                    Generate Report
                </button>
            </form>
            
            <?php
            // Show today's report if exists
            $report = $conn->query("SELECT * FROM dailySalesReport WHERE date = '$today'");
            if ($report->num_rows > 0):
                $data = $report->fetch_assoc();
            ?>
            <div class="summary">
                <div class="summary-item">
                    <h3>Total Sales</h3>
                    <div class="summary-value">Rs. <?php echo number_format($data['totalSales'], 2); ?></div>
                </div>
                <div class="summary-item">
                    <h3>Total Discounts</h3>
                    <div class="summary-value">Rs. <?php echo number_format($data['totalDiscounts'], 2); ?></div>
                </div>
                <div class="summary-item">
                    <h3>Invoices</h3>
                    <div class="summary-value"><?php echo $data['invoiceCount']; ?></div>
                </div>
                <div class="summary-item">
                    <h3>Average Sale</h3>
                    <div class="summary-value">Rs. <?php echo number_format($data['average'], 2); ?></div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="report-card">
            <h2>Recent Reports</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Sales</th>
                        <th>Discounts</th>
                        <th>Average</th>
                        <th>Invoices</th>


                    </tr>
                </thead>
                <tbody>
                    <?php
                    $reports = $conn->query("SELECT * FROM dailySalesReport ORDER BY date DESC LIMIT 5");
                    while ($row = $reports->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $row['date']; ?></td>
                        <td>Rs. <?php echo number_format($row['totalSales'], 2); ?></td>
                        <td>Rs. <?php echo number_format($row['totalDiscounts'], 2); ?></td>
                        <td>Rs. <?php echo number_format($row['average'], 2); ?></td>

                        <td><?php echo $row['invoiceCount']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>





        <!-- <div class="chart" id="salestb"> -->
            <!-- <h3> Sales Managers</h3>
            <table>
                <thead>
                    <tr>
                        <th>Emp ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Complains</th>
                        <th>Targets</th>
                        <th>Sales Achivements</th>

                    </tr>
                </thead>
                <tbody id="customerList">
                    <tr>
                        <td>1</td>
                        <td>samuwa</td>
                        <td>kule</td>
                        <td>not friendly</td>
                        <td>weufh</td>
                        <td>efijvndfiu </td>
                        
                    </tr>
                    

                </tbody>
            </table> -->
        <!-- </div> -->

      
    </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <!-- <script>document.getElementById('salesreportbtn').addEventListener('click', function () {
        let salesreport = document.getElementById('salesreport');
        let salestb = document.getElementById('salestb');


        salesreport.style.display = 'block';  
    salestb.style.display = 'none';  
    

    });</script> -->
</body>
</html>
