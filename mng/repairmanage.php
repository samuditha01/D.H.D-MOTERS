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
$sql = "SELECT employee.*, repair_team.* 
FROM employee 
LEFT JOIN repair_team ON employee.empId = repair_team.empId 
WHERE employee.department = 'Repair' 
ORDER BY employee.empId DESC" ;

$result = $conn->query($sql);


$sql2 = "SELECT * FROM work_orders";
$result2 = $conn->query($sql2);

// Fetch pending work orders
$sql_pending = "SELECT * FROM work_orders WHERE status = 'pending' ORDER BY no DESC";
$result_pending = $conn->query($sql_pending);

// Fetch in-progress work orders
$sql_inprogress = "SELECT * FROM work_orders WHERE status = 'in progress' ORDER BY no DESC";
$result_inprogress = $conn->query($sql_inprogress);

// Fetch completed work orders
$sql_completed = "SELECT * FROM work_orders WHERE status = 'completed' ORDER BY no DESC";
$result_completed = $conn->query($sql_completed);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> repairmanage</title>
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
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php" class="active">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


             
            </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Repair Manage</h2>
                
                <button>
                    <!-- <a style=" color: #32d2ac;" href="addRepairManager.html">+ Add Team Member</a> -->
                    <a style=" color: #32d2ac;" href="addRepairManager.php">+ Add Repair Manager</a>
                  </button>

             </div>
           

           
            <div class="cards">
                
                <!-- <div class="card">
                    <h3>Repair Analyse Reports</h3>
                    <p>$57k</p>
                    <button class="viewbutton" id="rarbtn"> View</button>
                                </div> -->
                <div class="card">
                    <h3>Work Orders</h3>
                    <!-- <p>$14k</p> -->
                    <button class="viewbutton" id="porbtn"> View</button>                </div>

                    <div class="card">
                        <h3>
                            <!-- Repair History --> Vehicle Report
                        </h3>
                        <!-- <p>$14k</p> -->
                        <!-- <button class="viewbutton" id="rhbtn"> View</button>          -->
                    
                        <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addsearchreport.php">View Reports</a>
    
                </button> 
                    </div>

                        <!-- <div class="card">
                            <h3>Warranty Claims</h3>
                            <p>$14k</p>
                            <button class="viewbutton" id="wcbtn"> View</button>                </div> -->

                             <!-- <div class="card">
                    <h3>Work Orders</h3>
                    <p>$14k</p>
                    <button class="viewbutton" id="workordersbtn"> View</button>          
                      </div> -->
                            <!-- <div class="card">
                                
                                <h3>Invoices</h3>
                                <p>$14k</p>
                                <button class="viewbutton" id="isbtn"> View</button>                </div> -->
               
            </div>
            <div class="chart" id="tbr">
                <h3> Repair Team Members</h3>
                <table>
                    <thead>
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
                                <th>Certifications</th>
                                <th>Specialization</th>

                            </tr>
                        </thead>
                        <tbody>
                            <!-- <tr>
                                <td>REP-01</td>

                                <td>John</td>
                                <td>Doe</td>
                                <td>john.doe@example.com</td>
                                <td>9876543210</td>
                                <td>Male</td>
                                <td>123 Main Street</td>
                                <td>2023-05-10</td>
                                <td>1990-07-15</td>
                                <td>AC</td>
                                <td>92.5</td>
                            </tr> -->
                            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['empId'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['lastName'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['gender'] . "</td>";
                    echo "<td>" . $row['address'] . "</td>";
                    echo "<td>" . $row['doh'] . "</td>";
                    echo "<td>" . $row['dob'] . "</td>";
                    echo "<td>" . $row['certifications'] . "</td>";
                    echo "<td>" . $row['specialization'] . "</td>";


                  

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

            <!-- <div style="display: none;" class="chart" id="rar" >
                <button class="viewbutton"> +ADD</button> 
                <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika rr</p>
    
            </div>  -->


            <div style="display: none;" class="chart" id="por">
        <!-- <button class="viewbutton"> 
            <a style="color: black; text-decoration: none;" href="addEMPWorkOrders.php">+ ADD</a>
        </button>  -->
        
        <h3>Pending Work Orders</h3>
        <table>
            <thead>
                <tr>
                    <th>Vehicle Number</th>
                    <th>Task Description</th>
                    <th>Assigned Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_pending->num_rows > 0) {
                    while ($row = $result_pending->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['vehicleNumber'] . "</td>";
                        echo "<td>" . $row['task'] . "</td>";
                        echo "<td>" . $row['assignedDate'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No pending work orders</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <h3>In Progress Work Orders</h3>
        <table>
            <thead>
                <tr>
                    <th>Vehicle Number</th>
                    <th>Task Description</th>
                    <th>Assigned Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_inprogress->num_rows > 0) {
                    while ($row = $result_inprogress->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['vehicleNumber'] . "</td>";
                        echo "<td>" . $row['task'] . "</td>";
                        echo "<td>" . $row['assignedDate'] . "</td>";

                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No in-progress work orders</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <h3>Completed Work Orders</h3>
        <table>
            <thead>
                <tr>
                    <th>Vehicle Number</th>
                    <th>Task Description</th>
                    <th>Assigned Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_completed->num_rows > 0) {
                    while ($row = $result_completed->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['vehicleNumber'] . "</td>";
                        echo "<td>" . $row['task'] . "</td>";
                        echo "<td>" . $row['assignedDate'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No completed work orders</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>


            <div style="display: none;" class="chart" id="rh" >
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addcreateVehiclesreport.php">+ ADD</a>
    
                </button> 

                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="addsearchreport.php">View Reports</a>
    
                </button> 
    

                

            </div> 

            <!-- <div style="display: none;" class="chart" id="wc" >
                <button class="viewbutton"> +ADD</button> 
                <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika wc</p>
    
            </div>  -->
            <div style="display: none;" class="chart" id="is" >
                <button class="viewbutton"> +ADD</button> 
                <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika rris</p>
    
            </div> 


        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <script>
        // document.getElementById('rarbtn').addEventListener('click', function () {
            // let rar = document.getElementById('rar');
    
        //     rar.style.display = 'block';  
        // tbr.style.display = 'none';  
        // por.style.display = 'none';  
        // is.style.display = 'none';  
        // wc.style.display = 'none';  
        // rh.style.display = 'none'; 
        //  });


        document.getElementById('porbtn').addEventListener('click', function () {
            let por = document.getElementById('por');
            let tbr = document.getElementById('tbr');

    
            // rar.style.display = 'none';  
        tbr.style.display = 'none';  
        por.style.display = 'block';  
        is.style.display = 'none';  
        // wc.style.display = 'none';  
        rh.style.display = 'none'; 
        });


        document.getElementById('rhbtn').addEventListener('click', function () {
            let rh = document.getElementById('rh');
    

        //  rar.style.display = 'none';  
        tbr.style.display = 'none';  
        por.style.display = 'none';  
        is.style.display = 'none';  
        // wc.style.display = 'none';  
        rh.style.display = 'block'; 

        });

        // document.getElementById('wcbtn').addEventListener('click', function () {
        //     // let wc = document.getElementById('wc');
    
        //     // rar.style.display = 'none';  
        // tbr.style.display = 'none';  
        // por.style.display = 'none';  
        // is.style.display = 'none';  
        // // wc.style.display = 'block';  
        // rh.style.display = 'none'; 

        // });

        document.getElementById('isbtn').addEventListener('click', function () {
            let is = document.getElementById('is');
    
            // rar.style.display = 'none';  
        tbr.style.display = 'none';  
        por.style.display = 'none';  
        is.style.display = 'block';  
        // wc.style.display = 'none';  
        rh.style.display = 'none';  







        });

        // let workordersbtn = document.getElementById('workordersbtn');
// let workorders = document.getElementById('workorders');

// workordersbtn.addEventListener('click', function() {
    
//         tbe.style.display = 'none';  
//         // workorders.style.display = 'block';  
//         hiddenMessage.style.display = 'none';  
//         promotions.style.display = 'none';  
//         shiftshedule.style.display = 'none';  
//         interviews.style.display = 'none';  



// });
        </script>
</body>

</html>
