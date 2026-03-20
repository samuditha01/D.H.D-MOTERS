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
$sql = "SELECT * FROM customer 
        LEFT JOIN vehicle ON customer.NIC = vehicle.nic 
        ORDER BY customer.NIC DESC";
        $result = $conn->query($sql);


$sql2 = "SELECT * FROM customer_appoinments LEFT JOIN vehicle ON customer_appoinments.nic = vehicle.nic ORDER BY date DESC;";
$result2 = $conn->query($sql2);


$sql3 = "SELECT * FROM customer_feedbacks LEFT JOIN customer ON customer_feedbacks.nic = customer.NIC ORDER BY id DESC";
$result3 = $conn->query($sql3);


$sql4 = "SELECT * FROM customer_promos";
$result4 = $conn->query($sql4);

$sql5 = "SELECT * FROM customer_invoices LEFT JOIN customer ON customer_invoices.nic = customer.NIC ORDER BY id DESC";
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
    <title> customer</title>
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
            <!-- <a href="./dashboard.html" >Dashboard</a> -->
            <a href="./customer.php" class="active">Customer</a>
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./leave.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>



           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Customer</h2>
                <button>
                    <a style=" color: #32d2ac;" href="addNewCustomer.php">+ Add Customer</a>
                  </button>
                
                
            </div>
           

           
            <div class="cards">
                
               
                 <!-- <div class="card">
                    <h3>Complains</h3>
                    <p>$57k</p>
                    <button class="viewbutton" id="complainsbtn"> View</button>
                </div> -->
                <div class="card">
                    <h3>FeedBacks</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="feedbacksbtn"> View</button>
                </div>
                <div class="card">
                    <h3>Promotions</h3>
                    <!-- <p>$57k</p> -->
                    <button class="viewbutton" id="reportsbtn"> View</button>
                </div>
                <div class="card">
                    <h3>Invoices</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="invoicesbtn"> View</button>
                    <button id="appointmentsBtn"></button>

                </div> 
            </div>
             
            <div style="display: none;" class="chart" id="appointmentsSection" >
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addCustomerAppoinments.php">+ ADD</a>

                </button> 
                <!-- <p >Methanata enne backend data tika pp</p> -->
                <table>
                    <thead>
                        <tr>
                           
                                <th>Customer NIC</th>
                                <th>Vehicle Number</th>
                                <th>Phone Number</th>
                                <th>Appointment Date</th>
                                <th>Appointment Time</th>
                                <th>Reason</th>
                                <th>Vehicle Brand</th>
                                <th>Vehicle Model</th>
                                <th>Advance Payment </th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentList">
                        <!-- Example Rows -->
                        <!-- <tr>
                            <tr>
                                <td>Jane</td>
                                <td>Smith</td>
                                <td>987654321V</td>
                                <td>CD-5678</td>
                                <td>0987654321</td>
                                <td>2024-12-16</td>
                                <td>2:00 PM</td>
                                <td>Oil Change</td>
                                <td>Honda Civic</td>
                                <td>Pending</td>
                            <td>
                                <button class="action-btn edit-btn">Edit</button>
                                <button class="action-btn delete-btn">Delete</button>
                            </td>
                        </tr> -->
                        <?php
            if ($result2->num_rows > 0) {
                while ($row = $result2->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['nic'] . "</td>";
                    echo "<td>" . $row['vehicleNo'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['time'] . "</td>";

                    echo "<td>" . $row['reason'] . "</td>";
                    echo "<td>" . $row['brand'] . "</td>";
                    echo "<td>" . $row['model'] . "</td>";

                    echo "<td>" . $row['status'] . "</td>";
                    echo "<td>
                    <button class='action-btn edit-btn'>confirm</button>
                                        <button class='action-btn delete-btn'>reject</button>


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

            <!-- <div style="display: none;" class="chart" id="complains" >
                 <button class="viewbutton"> +ADD</button>  
                 <p >Methanata enne backend data tika cc</p> 
                <table>
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Complaint Description</th>
                            <th>Status</th>

                           
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>sadru</td>
                            <td>234567898</td>
                            <td>Issue with vehicle engine</td>
                            <td>Pending</td>
                            
                           
                        </tr>
                        <tr>
                            <td>2</td>
                            <td> hana</td>
                            <td>098765432</td>
                            <td>Problems with vehicle brakes</td>
                            <td>Resolved</td>
                            
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>disal </td>
                            <td>123456789</td>
                            <td>Faulty air conditioning</td>
                            <td>Resolved</td>

                           
                        </tr>
                    </tbody>
                </table>
        
    
            </div> -->

            <div style="display: none;" class="chart" id="promotions" >
                <button class="viewbutton"> +ADD</button> 
                <p >Methanata enne backend data tika pp</p>
    
            </div>

            <div style="display: none;" class="chart" id="feedbacks" >
                <!-- <button class="viewbutton"> +ADD</button>  -->
                <!-- <p >Methanata enne backend data tika pp</p> -->
                <!-- <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addCustomerFeedbacks.html">+ ADD</a>

                </button>  -->
                <table>
                    <thead>
                        <tr>
                            <th>Feedback ID</th>
                            <th>Customer Name</th>
                            <th>Customer NIC</th>

                            <th>Phone</th>
                            <th>Rating</th>
                            <th>Comments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>FBI-0001</td>
                            <td>John Doe</td>
                            <td>123456789v</td>
                            <td>09876543</td>

                            <td>4/5</td>
                            <td>Great service.</td>
                        </tr> -->
                        <?php
            if ($result3->num_rows > 0) {
                while ($row = $result3->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['nic'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['rate'] . "</td>";
                    echo "<td>" . $row['comments'] . "</td>";
                   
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

            <div style="display: none;" class="chart" id="reports" >
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addCustomerpromos.php">+ ADD</a>

                </button> 
                <table>
                    <thead>
                        <tr>
                            <th>Promotion ID</th>
                            <th>Promotion Type</th>
                            <th>Discount (%)</th>
                            
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>1</td>
                            <td>Seasonal Offer</td>
                            <td>10%</td>
                           
                            <td>
                                <button class="action-btn edit-btn">Edit</button>
                                <button class="action-btn delete-btn">Delete</button>
                            </td>                        </tr> -->
                            <?php
            if ($result4->num_rows > 0) {
                while ($row = $result4->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['type'] . "</td>";
                    echo "<td>" . $row['discount'] . "</td>";
                    echo "<td>
                    <button class='action-btn edit-btn'>edit</button>
                                        <button class='action-btn delete-btn'>Delete</button>


                  </td>";
            
                    // Add more columns as needed
                    echo "</tr>";
                  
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

            <div style="display: none;" class="chart" id="invoices" >
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addCustomerInvoices.php">+ ADD</a>

                </button> 
                <!-- <p >Methanata enne backend data tika ii</p> -->
                <table>
                    <thead>
                        <tr>
                            <th>Invoice ID</th>
                            <th>Customer Name</th>
                            <th>Customer NIC</th>
                            <th>Vehicle No</th>
                            <th>Invoice Date</th>
                            <th>Description</th>
                            <th>Amount(Rs.)</th>
                            <th>Promotion Type</th>
                            <th>Promotion Amount(Rs.) </th>
                            <th>Net Amount(Rs.)</th>


                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>INV002</td>
                            <td>Jane Smith</td>
                            <td>987654321V</td>
                            <td>CD-5678</td>
                            <td>2024-12-02</td>
                            <td>Oil Change</td>
                            <td>800</td>
                            <td>Clearance Offer</td>
                            <td>150</td>
                            <td>650</td>
                        </tr> -->

                        <?php
            if ($result5->num_rows > 0) {
                while ($row = $result5->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['nic'] . "</td>";
                    echo "<td>" . $row['vehicleNo'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";
                    echo "<td>" . $row['description'] . "</td>";
                    echo "<td>" . $row['amount'] . "</td>";
                    echo "<td>" . $row['promotion'] . "</td>";

                    echo "<td>" . $row['promotionAmount'] . "</td>";
                    echo "<td>" . $row['netAmount'] . "</td>";

            
                    // Add more columns as needed
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No data available</td></tr>";
            }
            ?>
                       
                    </tbody>
                </table>


                <!-- <button>
                    <a  href="addNewCustomer.html">+ Add Customer</a>
                  </button> -->
    
            </div> 

            <div class="chart" id="customersTable">
                <h3>View Customers</h3>
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="searchcustomer.php">🔍 Search</a>
    
                </button> 
                <table>
                    <thead>
                        <tr>
                            <th>Customer NIC</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Vehicle No</th>

                            <th>Address</th>
                            <th>Gender</th>

                            
                        </tr>
                    </thead>
                    <tbody id="customerList">
                        <!-- <tr>
                            <td>123465411v</td>
                            <td>samuwa</td>
                            <td>kule</td>
                            <td>oe@example.com</td>
                            <td>123-456-7890</td>
                            <td>CAU-6162</td>

                            
                            <td>275,borlsgmuw,divlpitycvd</td>
                            <td>
                                <button class="action-btn edit-btn">Edit</button>
                                <button class="action-btn delete-btn">Delete</button>
                            </td>
                        </tr> -->
                        <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['NIC'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['lastName'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['vehicleno'] . "</td>";
                    echo "<td>" . $row['address'] . "</td>";
                    echo "<td>" . $row['gender'] . "</td>";
                   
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
        document.getElementById('appointmentsBtn').addEventListener('click', function () {
            let appointmentsSection = document.getElementById('appointmentsSection');
            let customersTable = document.getElementById('customersTable');
    
            appointmentsSection.style.display = 'block';  
        customersTable.style.display = 'none';  
        // complains.style.display = 'none';  
        feedbacks.style.display = 'none';  
        reports.style.display = 'none'; 
        invoices.style.display = 'none'; 

        });



        // document.getElementById('complainsbtn').addEventListener('click', function () {
        //     // let complains = document.getElementById('complains');
    
        //     // complains.style.display = 'block';  
        // customersTable.style.display = 'none';  
        // appointmentsSection.style.display = 'none';  
        // feedbacks.style.display = 'none';  
        // reports.style.display = 'none'; 
        // invoices.style.display = 'none'; 




        // });

        document.getElementById('feedbacksbtn').addEventListener('click', function () {
            let feedbacks = document.getElementById('feedbacks');
    
            feedbacks.style.display = 'block';  
        customersTable.style.display = 'none';  
        appointmentsSection.style.display = 'none';  
        // complains.style.display = 'none';  
        reports.style.display = 'none'; 
        invoices.style.display = 'none'; 




        });

       
        document.getElementById('reportsbtn').addEventListener('click', function () {
            let reports = document.getElementById('reports');
    
            feedbacks.style.display = 'none';  
        customersTable.style.display = 'none';  
        appointmentsSection.style.display = 'none';  
        // complains.style.display = 'none'; 
        reports.style.display = 'block'; 
        invoices.style.display = 'none'; 




        });

        document.getElementById('invoicesbtn').addEventListener('click', function () {
            let invoices = document.getElementById('invoices');
    
            feedbacks.style.display = 'none';  
        customersTable.style.display = 'none';  
        appointmentsSection.style.display = 'none';  
        // complains.style.display = 'none'; 
        reports.style.display = 'none'; 
        invoices.style.display = 'block'; 



        });
    </script>

</body>

</html>
