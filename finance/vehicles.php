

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


// "
//     // SELECT orders.order_id, customers.customer_name, orders.order_date
//     FROM orders
//     INNER JOIN customers ON orders.customer_id = customers.customer_id;
// "
// Fetch data from the database
$sql = "SELECT * FROM vehicle 
        INNER JOIN customer ON vehicle.nic = customer.NIC
        ORDER BY customer.NIC DESC";
        $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> vehicles</title>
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
            <a href="./vehicles.php" class="active">Vehicles</a>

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
                <h2>Vehicles</h2>
                <button>
                    <a style=" color: #32d2ac;" href="addVehicles.php">+ Add Vehicles</a>
                  </button>            </div>
           

           
            <div class="cards">
            
                <!-- <div class="card">
                    <h3>Reports</h3>
                    <p>$57k</p>
                    <button class="viewbutton" id="rbtn"> View</button>
                                </div> -->
                <!-- <div class="card">
                    <h3>Repair Invoices</h3>
                    <p>$14k</p>
                    <button class="viewbutton" id="ribtn"> View</button>                </div> -->
               
           
           
        </div>
            <div class="chart" id="vtb">
                <h3> Vehicles</h3>
                <button class="viewbutton"> 
                    <a style="color: black; text-decoration: none;" href="searchvehicles.php">🔍 Search</a>
    
                </button> 
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle No</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Year</th>
                            <th>Colour</th>
                            <th>Owner's First Name</th>
                            <th>Owner's Last Name</th>
                            <th>Owner's Contact</th>
                            <th>Owner's NIC</th>



                            <!-- <th>Report</th> -->



    
                        </tr>
                    </thead>
                    <tbody id="customerList">
                        <!-- <tr>
                            <td>CAU-6164</td>
                            <td>Toyota</td>
                            <td>Vios</td>
                            <td>2019</td>
                            <td>Red</td>
                            <td>Samuwa</td>
                            <td> <button > 
                                <a style="color: black; text-decoration: none;" href="addVehicleReport.php">VIEW</a>
        
                            </button></td>
                        </tr> -->


                            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['vehicleno'] . "</td>";
                    echo "<td>" . $row['brand'] . "</td>";
                    echo "<td>" . $row['model'] . "</td>";
                    echo "<td>" . $row['year'] . "</td>";
                    echo "<td>" . $row['color'] . "</td>";
                    echo "<td>" . $row['firstName'] . "</td>";
                    echo "<td>" . $row['lastName'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['NIC'] . "</td>";


                   
            //     echo "<td>
            //     <button>
            //         <a style='color: black; text-decoration: none;' href='addVehicleReport.php'>VIEW</a>
            //     </button>
            //   </td>";
        
                 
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


            <div style="display: none;" class="chart" id="rv" >
                <button class="viewbutton"> +ADD</button> 
                <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika bfdfbv</p>
    
            </div> 


            <div style="display: none;" class="chart" id="riv" >
                <button class="viewbutton"> +ADD</button> 
                <button class="viewbutton"> UPDATE</button>
                <button class="viewbutton"> DELETE</button>
                <p >Methanata enne backend data tika dsfgh</p>
    
            </div> 
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    <script>
    document.getElementById('rbtn').addEventListener('click', function () {
        let rv = document.getElementById('rv');
        let vtb = document.getElementById('vtb');


        rv.style.display = 'block';  
    vtb.style.display = 'none';  
    riv.style.display = 'none';  

});

    document.getElementById('ribtn').addEventListener('click', function () {
        let riv = document.getElementById('riv');
        let vtb = document.getElementById('vtb');


        riv.style.display = 'block';  
    vtb.style.display = 'none';  
    rv.style.display = 'none';  

    
    

    });
    </script>
</body>
 
</html>
