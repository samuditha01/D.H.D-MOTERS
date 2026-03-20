<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $empid = $_POST["empid"];
    $name = $_POST["name"];
    $brand = $_POST["brand"];
    $model = $_POST["model"];
    $number = $_POST["number"];
    $task = $_POST["task"];

    // Get today's date automatically
    $adate = date('Y-m-d'); // This will format the date as YYYY-MM-DD
    $ddate = $_POST["ddate"];
    $status = $_POST["status"];
    $team = $_POST["team"];

    // Insert into database
    $sql = "INSERT INTO work_orders (vehicleNumber,task,assignedDate,status) 
    VALUES ('$number','$task','$adate','$status')";
    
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
    <title> addEMPWorkOrders</title>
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
            <a href="./customer.php" >Customer</a>
            <a href="./repairmanage.php"class="active">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Work Order</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form class="form" action="" method="POST">
                   
                    <div class="form-group">
                        <label for="employeeName">Vehicle Number:</label>
                        <input type="text" id="employeeName" name="number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="taskDescription">Task Description:</label>
                        <textarea id="taskDescription" name="task" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="assignedDate">Assigned Date:</label>
                        <input type="text" id="assignedDate" name="adate" value="<?php echo date('Y-m-d'); ?>" readonly>
                    </div>
                   
                    <div class="form-group">
                        <label for="status">Work Order Status:</label>
                        <select id="status" name="status" required>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    
                    <div class="form-group">
                        <button type="submit">Submit Work Order</button>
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