<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'testdb');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $vehicle_number = $conn->real_escape_string($_POST['vehicle_number']);
    $new_status = $conn->real_escape_string($_POST['new_status']);
    
    // Update the status and completion date if marking as complete
    if ($new_status == 'completed') {
        $current_date = date('Y-m-d H:i:s');
        $update_sql = "UPDATE work_orders SET status = ?, completion_date = ? WHERE vehicleNumber = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sss", $new_status, $current_date, $vehicle_number);
    } else {
        $update_sql = "UPDATE work_orders SET status = ? WHERE vehicleNumber = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ss", $new_status, $vehicle_number);
    }
    
    if ($stmt->execute()) {
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "<div class='error-message'>Error updating status: " . $stmt->error . "</div>";
    }
}

// Fetch data
$sql_pending = "SELECT * FROM work_orders WHERE status = 'pending'";
$result_pending = $conn->query($sql_pending);

$sql_inprogress = "SELECT * FROM work_orders WHERE status = 'in progress'";
$result_inprogress = $conn->query($sql_inprogress);

$sql_completed = "SELECT * FROM work_orders WHERE status = 'completed'";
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
    <style>
        .status-rejected {
            color: #ff0000;
            font-weight: bold;
        }

        .status-approved {
            color: #14c89e;
            font-weight: bold;
        }

        .approvee-btn {
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        .rejectt-btn {
            background-color:rgb(254, 99, 99);
            color: white;
            border: 1px;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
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

        <a href="./customer.php">Customer</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./repairmanage.php"  class="active">Work Orders</a>
            <a href="./status2(vehicleReportSupervisor).php"  >Vehicle Reports</a>

            <a href="./financial.php">Paysheets</a>
            <a href="./humanresourse.php">Leaves</a>
            <a href="./logout.php">Log Out</a>


             
            </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Repair Manage</h2>
                
                <button>
                    <!-- <a style=" color: #32d2ac;" href="addRepairManager.html">+ Add Team Member</a> -->
                    <a style=" color: #32d2ac;" href="addEMPWorkOrders.php">+ Add Work Order</a>
                  </button>

             </div>
           

           
            <div class="cards">
                
                <!-- <div class="card">
                    <h3>Repair Analyse Reports</h3>
                    <p>$57k</p>
                    <button class="viewbutton" id="rarbtn"> View</button>
                                </div> -->
                <div class="card">
                   
                   
            <div class="chart" id="tbr">
            <h3>Pending Orders</h3>
            <table>
                <thead>
                    <tr>
                        <th>Vehicle #</th>
                        <th>Task</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_pending->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['vehicleNumber']) ?></td>
                        <td><?= htmlspecialchars($row['task']) ?></td>
                        <td><?= htmlspecialchars($row['assignedDate']) ?></td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="vehicle_number" value="<?= $row['vehicleNumber'] ?>">
                                <input type="hidden" name="new_status" value="in progress">
                                <button type="submit" name="update_status" class="action-btn start-progress">
                                    Start Progress
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <!-- In Progress Work Orders -->
            <h3>In Progress</h3>
            <table>
                <thead>
                    <tr>
                        <th>Vehicle #</th>
                        <th>Task</th>
                        <th>Assigned Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_inprogress->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['vehicleNumber']) ?></td>
                        <td><?= htmlspecialchars($row['task']) ?></td>
                        <td><?= htmlspecialchars($row['assignedDate']) ?></td>
                        <td><span class="status-badge status-in-progress">In Progress</span></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="vehicle_number" value="<?= $row['vehicleNumber'] ?>">
                                <input type="hidden" name="new_status" value="completed">
                                <button type="submit" name="update_status" class="action-btn mark-complete">
                                    Mark Complete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <!-- Completed Work Orders -->
            <h3>Completed Orders</h3>
            <table>
                <thead>
                    <tr>
                        <th>Vehicle #</th>
                        <th>Task</th>
                        <th>Assigned Date</th>
                        <th>Completed Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result_completed->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['vehicleNumber']) ?></td>
                        <td><?= htmlspecialchars($row['task']) ?></td>
                        <td><?= htmlspecialchars($row['assignedDate']) ?></td>
                        <td><?= htmlspecialchars($row['completion_date'] ?? 'Not recorded') ?></td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                    </tr>
                    <?php endwhile; ?>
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
        <button class="viewbutton"> 
            <a style="color: black; text-decoration: none;" href="addEMPWorkOrders.php">+ ADD</a>
        </button> 
        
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
