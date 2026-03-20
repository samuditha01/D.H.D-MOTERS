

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
$sql = "SELECT * FROM emp WHERE dp = 'stock' " ;
$result = $conn->query($sql);


$sql2 = "SELECT * FROM storeorder";
$result2 = $conn->query($sql2);


$sql3 = "SELECT * FROM stockinvoices";
$result3 = $conn->query($sql3);


$sql4 = "SELECT * FROM stockcustomerinvoices";
$result4 = $conn->query($sql4);

$sql5 = "SELECT * FROM returnspareparts";
$result5 = $conn->query($sql5);

$sql6 = "SELECT * FROM spareparts";
$result6 = $conn->query($sql6);

$sql7 = "SELECT * FROM suppleirfeedbacks";
$result7 = $conn->query($sql7);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> store</title>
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
                <h2>Stock Manage</h2>
                <!-- <button>
                    <a style=" color: #32d2ac;" href="addStockManager.html">+ Add Stock Manager</a>
                  </button>     -->
                        </div>
           

           
            <div class="cards">
                
                <div class="card">
                    <h3>Orders</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="order2btn"> View</button>                </div>

                <div class="card">
                    <h3>Supplier Invoice</h3>
                    <!-- <p>$57k</p> -->
                    <button class="viewbutton" id="invoice2btn"> View</button>
                                </div>
                <div class="card">
                    <h3>Customer Invoices</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="report2btn"> View</button>                </div>
               
           
            <div class="card">
                <h3>Return</h3>
                <p>$14k</p>
                <button class="viewbutton" id="returnbtn"> View</button>                </div>

                <div class="card">
                    <h3>Spare Parts</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="sparepbtn"> View</button>                </div>

                    <div class="card">
                        <h3>Supplier Feedbacks</h3>
                        <!-- <p>$14k</p> -->
                        <button class="viewbutton" id="sfbtn"> View</button>                </div>

                   
           
        </div>
            <div class="chart" id="storetb">
                <h3> Stock Managers</h3>
                <table>
                    <thead>
                        <tr>
                            <th> EMP ID</th>

                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email Address</th>
                            <th>Phone Number</th>
                            <th>Gender</th>
                            <th>Address</th>
                            <th>Date of Hire</th>
                            <th>Date of Birth</th>
                            <th>position</th>
                            <th>Inventory Accurate Rate (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>STM-01</td>
                               
                            <td>John</td>
                            <td>Doe</td>
                            <td>johndoe@example.com</td>
                            <td>1234567890</td>
                            <td>Male</td>
                            <td>123 Main St, City</td>
                            <td>2023-05-12</td>
                            <td>1985-07-15</td>
                            <td>Senior executive</td>
                            <td>98</td>
                        </tr> -->
                        <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['empid'] . "</td>";
                    echo "<td>" . $row['fname'] . "</td>";
                    echo "<td>" . $row['lname'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['gender'] . "</td>";
                    echo "<td>" . $row['address'] . "</td>";
                    echo "<td>" . $row['doh'] . "</td>";
                    echo "<td>" . $row['dob'] . "</td>";
                    echo "<td>" . $row['spec'] . "</td>";

                    echo "<td>" . $row['iar'] . "</td>";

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

            <div style="display: none;" class="chart" id="order2" >
                <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addOrderStore.php">+ ADD</a>

                </button> 
                <!-- <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika bfdfbv</p> -->

                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Spare Part Number</th>
                            <th>Spare Part Name</th>
                            <th>Quantity</th>
                            <th>Order Date</th>
                            <th>Supplier</th>
                            <th>Status</th>
                            <th>Comments</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>ORD123</td>
                            <td>ITM567</td>
                            <td>Brake Pads</td>
                            <td>50</td>
                            <td>2024-12-01</td>
                            <td>AutoSupply Co.</td>
                            <td>Pending</td>
                            <td>Urgent Delivery</td>
                            <td>
                                <button class="action-btn edit-btn">Edit</button>
                                <button class="action-btn delete-btn">Delete</button>
                            </td>
                        </tr> -->
                        <?php
            if ($result2->num_rows > 0) {
                while ($row = $result2->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['orderid'] . "</td>";
                    echo "<td>" . $row['itemid'] . "</td>";
                    echo "<td>" . $row['itemname'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['sname'] . "</td>";
                    echo "<td>" . $row['status'] . "</td>";
                    echo "<td>" . $row['cm'] . "</td>";
                    echo "<td>
                    <button class='action-btn edit-btn'>edit</button>
                                        <button class='action-btn delete-btn'>Delete</button>


                  </td>";

                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }

            
            ?>                    </tbody>
                </table>
            
    
            </div> 
            <div style="display: none;" class="chart" id="invoice2" >
                <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addstockInvoice.php">+ ADD</a>

                </button> 
                <!-- <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika htn</p> -->
<table>
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Invoice Date</th>
                        <th>Supplier Name</th>
                        <th>Spare Part Number</th>
                        <th>Spare Part Name</th>
                        <th>Quantity</th>
                        <th>Price per Item (Rs.)</th>


                        <th>Total Price (Rs.)</th>
                        <th>Payment Status</th>
                        <th> Supporting Documents</th>
                        <th>Actions</th>


                    </tr>
                </thead>
                <tbody>
                    <!-- <tr>
                        <td>INV1001</td>
                        <td>2024-12-01</td>
                        <td>AutoSupply Co.</td>
                        <td>SP1234</td>
                        <td>Brake Pads</td>
                        <td>50</td>
                        <td>200.00</td>

                        <td>500.00</td>
                        <td>25,000.00</td>
                        <td>Paid</td>
                        <td><a href="#">View</a></td>

                        <td>
                            <button class="action-btn delete-btn">Delete</button>
                        </td>
                     </tr> -->

                     <?php
            if ($result3->num_rows > 0) {
                while ($row = $result3->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['num'] . "</td>";
                    echo "<td>" . $row['pname'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";
                    echo "<td>" . $row['price'] . "</td>";
                    echo "<td>" . $row['total'] . "</td>";
                    echo "<td>" . $row['status'] . "</td>";
                    echo "<td><a href='http://localhost/phpmyadmin/index.php?route=/table/get-field&db=testdb&table=stockinvoices&where_clause_sign=e2564f3aa421b71388e3da268007238c82c787b78ea2e1b61786e7545f4c8691&where_clause=%60stockinvoices%60.%60id%60+%3D+%27ijdfsnvud+%27&transform_key=doc&sql_query=SELECT+%2A+FROM+%60stockinvoices%60," . $base64File . "' download='file.pdf'>Download</a></td>";
                   
                    echo "<td>
                    <button class='action-btn delete-btn'>Delete</button>
                  </td>";
            
                  

                   
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>

                     
                        </table>
    
            </div> 

            <div style="display: none;" class="chart" id="report2" >
                <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addSCstmsptsinvoice.php">+ ADD</a>

                </button> 
                <!-- <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika rgb</p> -->

                <table>
                    <thead>
                        <tr>
                            <th>Invoice ID</th>
                            <th>Customer Name</th>
                            <th>NIC</th>
                            <th>Vehicle No</th>

                            <th>Invoice Date</th>

                            <th>Invoice Description</th>
                            <th>Amount(Rs.)</th>






                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>PRTI-001</td>
                            <td>k.d.samuditha</td>
                            <td>12345678v</td>
                            <td>CAU-123</td>
                            <td>2020.12.22</td>
                            <td>HandBrake Cable 1</td>
                            <td>2000.00</td>
                        </tr> -->
                        <?php
            if ($result4->num_rows > 0) {
                while ($row = $result4->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['nic'] . "</td>";
                    echo "<td>" . $row['vno'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['d'] . "</td>";
                    echo "<td>" . $row['amount'] . "</td>";
                   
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

            <div style="display: none;" class="chart" id="return2" >
                <button class="viewbutton"> 
                <a style="color: black; text-decoration: none;" href="addreturn.php">+ ADD</a>

                </button> 
                <!-- <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika rrbgris</p> -->
                <table>
                    <thead>
                        <tr>
                            <th>Part Number</th>
                            <th>Part Name</th>
                            <th>Quantity</th>
                            <th>Reason for Return</th>
                            <th>Return Date</th>
                            <th>Supplier Name</th>
                            <th>Additional Comments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>SP1234</td>
                            <td>Brake Pads</td>
                            <td>10</td>
                            <td>Incorrect part ordered</td>
                            <td>2024-12-10</td>
                            <td>XYZ Auto Parts</td>
                            <td>Returned to supplier</td>
                        </tr> -->

                        <?php
            if ($result5->num_rows > 0) {
                while ($row = $result5->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['no'] . "</td>";
                    echo "<td>" . $row['pname'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";
                    echo "<td>" . $row['reason'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['sname'] . "</td>";
                    echo "<td>" . $row['cm'] . "</td>";
                   
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>
                        </table>
    
            </div> 

            <div style="display: none;" class="chart" id="sparep2" >
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addsparepart.php">+ ADD</a>

                </button> 
                <!-- <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika df</p> -->
                <table>
                    <thead>
                        <tr>
                            <th>Part Number</th>
                            <th>Part Name</th>
                            <th>Quantity</th>
                            <th>Price (Rs.)</th>
                            <th>Supplier Name</th>
                            <th>Delivered Date</th>
                            <th>Part Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>SP1234</td>
                            <td>Brake Pads</td>
                            <td>100</td>
                            <td>1500</td>
                            <td>XYZ Auto Parts</td>
                            <td>2024-12-05</td>
                            <td>High quality brake pads for various vehicle models.</td>
                            <td>
                                <button class="action-btn edit-btn">Edit</button>
                                <button class="action-btn delete-btn">Delete</button>

                            </td>                        </tr> -->

                            <?php
            if ($result6->num_rows > 0) {
                while ($row = $result6->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['pno'] . "</td>";
                    echo "<td>" . $row['pname'] . "</td>";
                    echo "<td>" . $row['qty'] . "</td>";
                    echo "<td>" . $row['price'] . "</td>";
                    echo "<td>" . $row['sname'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['d'] . "</td>";
                    echo "<td>
                    <button class='action-btn edit-btn'>edit</button>
                                        <button class='action-btn delete-btn'>Delete</button>


                  </td>";
            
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
            <div style="display: none;" class="chart" id="sf2" >
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addSuppleirFeedbacks.php">+ ADD</a>

                </button>                 <!-- <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika sf</p> -->
                <table>
                    <thead>
                        <tr>
                            <th>Supplier Name</th>
                            <th>Feedback Date</th>
                            <th>Rating</th>
                            <th>Comments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>XYZ Auto Parts</td>
                            <td>2024-12-05</td>
                            <td>4/5</td>
                            <td>Good quality parts, but delivery was slightly delayed.</td>
                        </tr> -->
                        <?php
            if ($result7->num_rows > 0) {
                while ($row = $result7->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['rate'] . "</td>";
                    echo "<td>" . $row['cm'] . "</td>";
                    
            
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

    <script>document.getElementById('order2btn').addEventListener('click', function () {
        let order2 = document.getElementById('order2');
        let storetb = document.getElementById('storetb');

        sf2.style.display = 'none';  
    storetb.style.display = 'none';  
    order2.style.display = 'block';  
    invoice2.style.display = 'none';  
    report2.style.display = 'none';  
    return2.style.display = 'none';  
    sparep2.style.display = 'none';
    });

    document.getElementById('invoice2btn').addEventListener('click', function () {
        let invoice2 = document.getElementById('invoice2');

        sf2.style.display = 'none';  
    storetb.style.display = 'none';  
    order2.style.display = 'none';  
    invoice2.style.display = 'block';  
    report2.style.display = 'none';  
    return2.style.display = 'none';  
    sparep2.style.display = 'none';

    });

    document.getElementById('report2btn').addEventListener('click', function () {
        let report2 = document.getElementById('report2');

        sf2.style.display = 'none';  
    storetb.style.display = 'none';  
    order2.style.display = 'none';  
    invoice2.style.display = 'none';  
    report2.style.display = 'block';  
    return2.style.display = 'none';  
    sparep2.style.display = 'none';
    });
    
    document.getElementById('returnbtn').addEventListener('click', function () {
        let return2 = document.getElementById('return2');

        sf2.style.display = 'none';  
    storetb.style.display = 'none';  
    order2.style.display = 'none';  
    invoice2.style.display = 'none';  
    report2.style.display = 'none';  
    return2.style.display = 'block';  
    sparep2.style.display = 'none';
    });

    document.getElementById('sparepbtn').addEventListener('click', function () {
        let sparep2 = document.getElementById('sparep2');

        sf2.style.display = 'none';  
    storetb.style.display = 'none';  
    order2.style.display = 'none';  
    invoice2.style.display = 'none';  
    report2.style.display = 'none';  
    return2.style.display = 'none';  
    sparep2.style.display = 'block';

    });

    document.getElementById('sfbtn').addEventListener('click', function () {
        let sf2 = document.getElementById('sf2');


        sf2.style.display = 'block';  
    storetb.style.display = 'none';  
    order2.style.display = 'none';  
    invoice2.style.display = 'none';  
    report2.style.display = 'none';  
    return2.style.display = 'none';  
    sparep2.style.display = 'none';  






    

    });
    </script>
</body>
 
</html>
