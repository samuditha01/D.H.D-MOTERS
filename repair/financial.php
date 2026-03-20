
<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "prgct";

$conn = new mysqli('localhost', 'root', '', 'testdb');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// SELECT * FROM customers WHERE city = 'New York';

// Fetch data from the database
$sql = "SELECT * FROM employee WHERE department = 'finance' " ;
$result = $conn->query($sql);





$sql2 = "SELECT * FROM insurance_claims ORDER BY date DESC";
$result2 = $conn->query($sql2);


$sql3 = "SELECT * FROM financial_payments ORDER BY paymentDate DESC";
$result3 = $conn->query($sql3);


$sql4 = "SELECT * FROM business_loans ORDER BY id DESC";
$result4 = $conn->query($sql4);

$sql5 = "SELECT * FROM financemanager_report";
$result5 = $conn->query($sql5);

$sql6 = "SELECT * FROM spareparts";
$result6 = $conn->query($sql6);

// $sql7 = "SELECT * FROM suppleir_feedbacks";
// $result7 = $conn->query($sql7);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> financial</title>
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
            <a href="./repairmanage.php">Work Orders</a>
            <a href="./status2(vehicleReportSupervisor).php" >Vehicle Reports</a>

            <a href="./financial.php"  class="active">Paysheets</a>
            <a href="./humanresourse.php">Leaves</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Paysheets</h2>
                         </div>
           

           
           
            <div class="chart" id="tb">
                <!-- Filter Form -->
    <div class="filter-section" style="margin: 20px 0;">
        <form method="GET" action="">
            <label for="month">Month:</label>
            <select name="month" id="month">
                <option value="">All Months</option>
                <?php for($m=1; $m<=12; $m++): ?>
                    <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT); ?>" 
                        <?= (isset($_GET['month']) && $_GET['month'] == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0, 0, 0, $m, 1)); ?>
                    </option>
                <?php endfor; ?>
            </select>
            
            <label for="year">Year:</label>
            <select name="year" id="year">
                <option value="">All Years</option>
                <?php 
                $currentYear = date('Y');
                for($y=$currentYear; $y>=2020; $y--): ?>
                    <option value="<?= $y; ?>" 
                        <?= (isset($_GET['year']) && $_GET['year'] == $y) ? 'selected' : '' ?>>
                        <?= $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
            
            <input type="submit" value="Filter" class="viewbutton">
            <button type="button" onclick="window.location.href='humanresourse.php'" class="viewbutton">Reset</button>
        </form>
    </div>

    <?php
    // Build the base query for office departments
    $sql_office = "SELECT p.*, e.firstName, e.lastName, e.department 
                  FROM paysheets p 
                  JOIN employee e ON p.id = e.empId 
                  WHERE e.department IN ('Finance', 'HR', 'Stock')";
    
    // Build the base query for repair department
    $sql_repair = "SELECT p.*, e.firstName, e.lastName, e.department 
                 FROM paysheets p 
                 JOIN employee e ON p.id = e.empId 
                 WHERE e.department = 'Repair'";
    
    // Add month/year filtering if selected
    if(isset($_GET['month']) && !empty($_GET['month']) || isset($_GET['year']) && !empty($_GET['year'])) {
        $conditions = [];
        
        if(!empty($_GET['month'])) {
            $month = $conn->real_escape_string($_GET['month']);
            $conditions[] = "MONTH(p.date) = '$month'";
        }
        
        if(!empty($_GET['year'])) {
            $year = $conn->real_escape_string($_GET['year']);
            $conditions[] = "YEAR(p.date) = '$year'";
        }
        
        if(!empty($conditions)) {
            $filter_condition = " AND " . implode(" AND ", $conditions);
            $sql_office .= $filter_condition;
            $sql_repair .= $filter_condition;
        }
    }
    
    $sql_office .= " ORDER BY p.date DESC";
    $sql_repair .= " ORDER BY p.date DESC";
    
    $result_office = $conn->query($sql_office);
    $result_repair = $conn->query($sql_repair);
    ?>



    <!-- Table for Repair department -->
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Payment Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_repair->num_rows > 0): ?>
                <?php while ($row = $result_repair->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) ?></td>
                        <td><?= htmlspecialchars($row['department']) ?></td>
                        <td><?= number_format($row['basicSalary'], 2) ?></td>
                        <td><?= number_format($row['allowance'], 2) ?></td>
                        <td><?= number_format($row['deductions'], 2) ?></td>
                        <td><?= number_format($row['netSalary'], 2) ?></td>
                        <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                       
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">No paysheets found for repair staff <?= 
                        (isset($_GET['month']) || isset($_GET['year'])) ? 'with selected filters' : '' ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

        <div style="display: none;" class="chart" id="promotions" >
            <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addEMPPromo.php">+ ADD</a>

            </button> 
            <!-- <button class="viewbutton"> UPDATE</button>
            <button class="viewbutton"> DELETE</button>
            <p >Methanata enne backend data tika pp</p> -->

            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Employee Name</th>
                        <th>Current Designation</th>
                        <th>New Designation</th>
                        <th>Current Salary (Rs.)</th>
                        <th>New Salary (Rs.)</th>
                        <th>Effective Date</th>
                        <th>Reason for Promotion</th>
                    </tr>
                </thead>
                <tbody>
                   
                <?php
            if ($result3->num_rows > 0) {
                while ($row = $result3->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['currentDesignation'] . "</td>";
                    echo "<td>" . $row['newDesignation'] . "</td>";
                    echo "<td>" . $row['currentSalary'] . "</td>";
                    echo "<td>" . $row['newSalary'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['reason'] . "</td>";

                   
            
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>
                </tbody>
            </table>
            </div>

            <div style="display: none;" class="chart" id="insuranceb" >
                <button class="viewbutton">  
                    <a style="color: black; text-decoration: none;" href="addInsuranceClaims.php">+ ADD</a>

                </button> 
                <!-- <p >Methanata enne backeta tikasd</p> -->

                <table>
                    <thead>
                        <tr>
                            <th>Policy Number</th>
                            <th>Claim Type</th>
                            <th>Date of Incident</th>
                            <th>Description of Incident</th>
                            <th>Claim Amount (in LKR)</th>
                            <th>Claimant Name</th>
                            <th>Contact Number</th>
                            <th> Supporting Documents</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                       
                        <?php
            if ($result2->num_rows > 0) {
                while ($row = $result2->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['policyNumber'] . "</td>";
                    echo "<td>" . $row['claim'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['description'] . "</td>";
                    echo "<td>" . $row['amount'] . "</td>";
                    echo "<td>" . $row['claimantName'] . "</td>";
                    echo "<td>" . $row['contact'] . "</td>";
                    echo "<td><a href='http://localhost/phpmyadmin/index.php?route=/table/get-field&db=testdb&table=stockinvoices&where_clause_sign=e2564f3aa421b71388e3da268007238c82c787b78ea2e1b61786e7545f4c8691&where_clause=%60stockinvoices%60.%60id%60+%3D+%27ijdfsnvud+%27&transform_key=doc&sql_query=SELECT+%2A+FROM+%60stockinvoices%60," . $base64File . "' download='file.pdf'>Download</a></td>";
                   
                
                 

                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>    
                    </tbody>
                </table>
            </div>

                <div style="display: none;" class="chart" id="paymentsc" >
                    <button class="viewbutton"> 
                        <a style="color: black; text-decoration: none;" href="addFinanceMangerPayments.php">+ ADD</a>

                    </button> 
                    <!-- <button class="viewbutton"> UPDATE</button> -->
                    <!-- <button class="viewbutton"> DELETE</button> -->
                    <!-- <p >Methanata enne backeta pp</p> -->
                    <table>
                        <thead>
                            <tr>
                                <th>Payment ID</th>
                                <th>Payment Date</th>
                                <th>Payment Method</th>
                                <th>Amount (in LKR)</th>
                                <th>Invoice Number</th>
                                <th>Paid By (EMP ID)</th>
                                <th>Remarks</th>
                            <th> Invoice PDF </th>
                                

                            </tr>
                        </thead>
                        <tbody>
                          
                            <?php
            if ($result3->num_rows > 0) {
                while ($row = $result3->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['paymentId'] . "</td>";

                    echo "<td>" . $row['paymentDate'] . "</td>";
                    echo "<td>" . $row['paymentMethod'] . "</td>";
                    echo "<td>" . $row['amount'] . "</td>";
                    echo "<td>" . $row['invoiceNumber'] . "</td>";
                    echo "<td>" . $row['paidBy'] . "</td>";
                    echo "<td>" . $row['remarks'] . "</td>";
                   
                    echo "<td><a href='http://localhost/phpmyadmin/index.php?route=/table/get-field&db=testdb&table=stockinvoices&where_clause_sign=e2564f3aa421b71388e3da268007238c82c787b78ea2e1b61786e7545f4c8691&where_clause=%60stockinvoices%60.%60id%60+%3D+%27ijdfsnvud+%27&transform_key=doc&sql_query=SELECT+%2A+FROM+%60stockinvoices%60," . $base64File . "' download='file.pdf'>Download</a></td>";
                   
                   
            
                  

                   
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>

                            </tr>
                           
                           
                        </tbody>
                    </table>
                </div>

                <div style="display: none;" class="chart" id="businessloanc">
    <button class="viewbutton"> 
        <a style="color: black; text-decoration: none;" href="addbusinessLoan.php">+ ADD</a>
    </button> 
    
    <h3>Ongoing Loans</h3>
    <table>
        <thead>
            <tr>
                <th>Loan ID</th>
                <th>Loan Name</th>
                <th>Loan Amount (LKR)</th>
                <th>Loan Term (Months)</th>
                <th>Interest Rate (Annual %)</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Owner's Name</th>
                <th>Contact Number</th>
                <th>Business Address</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result4->num_rows > 0) {
                // Reset pointer to start of result set
                $result4->data_seek(0);
                while ($row = $result4->fetch_assoc()) {
                    $endDate = new DateTime($row['endDate']);
                    $currentDate = new DateTime();
                    if ($endDate > $currentDate) { // Ongoing loan
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['loanName'] . "</td>";
                        echo "<td>" . $row['amount'] . "</td>";
                        echo "<td>" . $row['term'] . "</td>";
                        echo "<td>" . $row['rate'] . "</td>";
                        echo "<td>" . $row['startDate'] . "</td>";
                        echo "<td>" . $row['endDate'] . "</td>";
                        echo "<td>" . $row['ownerName'] . "</td>";
                        echo "<td>" . $row['ownerContact'] . "</td>";
                        echo "<td>" . $row['details'] . "</td>";
                       
                        echo "</tr>";
                    }
                }
            } else {
                echo "<tr><td colspan='11'>No ongoing loans available</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
    <h3>Completed Loans</h3>
    <table>
        <thead>
            <tr>
                <th>Loan ID</th>
                <th>Loan Name</th>
                <th>Loan Amount (LKR)</th>
                <th>Loan Term (Months)</th>
                <th>Interest Rate (Annual %)</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Owner's Name</th>
                <th>Contact Number</th>
                <th>Business Address</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result4->num_rows > 0) {
                // Reset pointer to start of result set
                $result4->data_seek(0);
                while ($row = $result4->fetch_assoc()) {
                    $endDate = new DateTime($row['endDate']);
                    $currentDate = new DateTime();
                    if ($endDate <= $currentDate) { // Completed loan
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['loanName'] . "</td>";
                        echo "<td>" . $row['amount'] . "</td>";
                        echo "<td>" . $row['term'] . "</td>";
                        echo "<td>" . $row['rate'] . "</td>";
                        echo "<td>" . $row['startDate'] . "</td>";
                        echo "<td>" . $row['endDate'] . "</td>";
                        echo "<td>" . $row['ownerName'] . "</td>";
                        echo "<td>" . $row['ownerContact'] . "</td>";
                        echo "<td>" . $row['details'] . "</td>";
                       
                        echo "</tr>";
                    }
                }
            } else {
                echo "<tr><td colspan='11'>No completed loans available</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

                <div style="display: none;" class="chart" id="financialreportc" >
                    <button class="viewbutton"> 
                            <a style="color: black; text-decoration: none;" href="addFinanceManagerReport.php">+ ADD</a>
                            </button> 
                    <!-- <button class="viewbutton"> UPDATE</button> -->
                    <!-- <button class="viewbutton"> DELETE</button>// -->
                    <!-- <p >Methanata enne backeta pffbbp</p> -->
                    <table>
                        <thead>
                            <tr>
                                <th>Report ID</th>

                                <th>Report Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Finance Manager ID</th>
                                <th>Department</th>
                                <th>Gross Income (LKR)</th>
                                <th>Operating Expenses (LKR)</th>
                                <th>Net Profit (LKR)</th>
                                <th>Return on Investment (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        <?php
            if ($result5->num_rows > 0) {
                while ($row = $result5->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['reportId'] . "</td>";
                    echo "<td>" . $row['reportType'] . "</td>";
                    echo "<td>" . $row['startDate'] . "</td>";
                    echo "<td>" . $row['endDate'] . "</td>";
                    echo "<td>" . $row['employerId'] . "</td>";
                    echo "<td>" . $row['department'] . "</td>";
                    echo "<td>" . $row['grossIncome'] . "</td>";
                    echo "<td>" . $row['operatingExpenses'] . "</td>";
                    echo "<td>" . $row['netProfit'] . "</td>";
                    echo "<td>" . $row['roi'] . "</td>";

                    
                   
            
                  

                   
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>
                        
                        </tbody>
                    </table>
                </div>
                
    
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    


<script>

    
   let insuranceb = document.getElementById('insuranceb');
insurancebtn.addEventListener('click', function () {
        
    insuranceb.style.display = 'block';  
        tb.style.display = 'none';  
    paymentsc.style.display = 'none'; 
    businessloanc.style.display = 'none';  
    financialreportc.style.display = 'none';  




    }
);

let paymentsc = document.getElementById('paymentsc');
paymentsbtn.addEventListener('click', function () {
        
    insuranceb.style.display = 'none';  
        tb.style.display = 'none';  
    paymentsc.style.display = 'block';  
    businessloanc.style.display = 'none';  
    financialreportc.style.display = 'none';  



    }
);

let businessloanc = document.getElementById('businessloanc');
businessloanbtn.addEventListener('click', function () {
        
    insuranceb.style.display = 'none';  
        tb.style.display = 'none';  
    paymentsc.style.display = 'none'; 
    businessloanc.style.display = 'block';  
    financialreportc.style.display = 'none';  



    }
);

let financialreportc = document.getElementById('financialreportc');
financialreportbtn.addEventListener('click', function () {
        
    insuranceb.style.display = 'none';  
        tb.style.display = 'none';  
    paymentsc.style.display = 'none'; 
    businessloanc.style.display = 'none';  
    financialreportc.style.display = 'block';  




    }
);
</script>

   
</body>
</html>
