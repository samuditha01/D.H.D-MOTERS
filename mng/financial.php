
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
$sql = "SELECT employee.*, finance_manager.* 
FROM employee 
LEFT JOIN finance_manager ON employee.empId = finance_manager.empId 
WHERE employee.department = 'Finance' 
ORDER BY employee.empId DESC" ;
$result = $conn->query($sql);





$sql2 = "SELECT * FROM insurance_claims LEFT JOIN customer ON insurance_claims.nic = customer.NIC ORDER BY date DESC";
$result2 = $conn->query($sql2);


$sql3 = "SELECT * FROM financial_payments ORDER BY paymentDate DESC";
$result3 = $conn->query($sql3);

// $sql2 = "SELECT * FROM customer_appoinments LEFT JOIN vehicle ON customer_appoinments.nic = vehicle.nic ORDER BY date DESC;";

 
$sql4 = "SELECT * FROM business_loans LEFT JOIN employee ON business_loans.empId = employee.empId ORDER BY id DESC";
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
            <!-- <a href="./dashboard.html">Dashboard</a> -->
            <a href="./customer.php">Customer</a>
            <a href="./financial.php" class="active">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Financial</h2>
                <button>
                    <a style=" color: #32d2ac;" href="addFinanceManager.php">+ Add Finance Manager</a>
                  </button>            </div>
           

           
            <div class="cards">
                
                <div class="card">
                    <h3>Insurance Claims</h3>
                    <!-- <p>$57k</p> -->
                    <button class="viewbutton" id="insurancebtn"> View</button>
                                </div>
                <div class="card">
                    <h3>Payments</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="paymentsbtn"> View</button>                </div>
                <div class="card">
                    <h3>Business loans</h3>
                    <!-- <p>$57k</p> -->
                    <button class="viewbutton" id="businessloanbtn"> View</button>                </div>
                <!-- <div class="card">
                    <h3>Financial Reports</h3>
                     <p>$14k</p> -->
            </div> 
            <div class="chart" id="tb">
                <h3> Finance Managers</h3>
                <table>
                    <thead>
                        <tr>
                            <th>EMP ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                           
                            <th>Gender</th>
                            <th>Address</th>
                            <th>Date of Hire</th>
                            <th>Date of Birth</th>
                            <th>Specialization</th>
                            <th>Financial Approveal Limit</th>


                        </tr>
                    </thead>
                    <tbody id="customerList">
                      
                        <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['empId'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['lastName'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    // echo "<td>" . $row['position'] . "</td>";
                    // echo "<td>" . $row['specialization'] . "</td>";
                    echo "<td>" . $row['gender'] . "</td>";
                    echo "<td>" . $row['address'] . "</td>";
                    echo "<td>" . $row['doh'] . "</td>";
                    echo "<td>" . $row['dob'] . "</td>";
                    echo "<td>" . $row['specialization'] . "</td>";
                    echo "<td>" . $row['FinancialApprovalLimit'] . "</td>";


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
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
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
                    <!-- <button class="viewbutton"> 
                        <a style="color: black; text-decoration: none;" href="addFinanceMangerPayments.php">+ ADD</a>

                    </button>  -->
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
    <!-- <button class="viewbutton"> 
        <a style="color: black; text-decoration: none;" href="addbusinessLoan.php">+ ADD</a>
    </button>  -->
    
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
                <th>Aded By</th>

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
                        echo "<td>" . $row['empId'] . "</td>";

                       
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
                <th>Aded By</th>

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
                        echo "<td>" . $row['empId'] . "</td>";

                       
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
