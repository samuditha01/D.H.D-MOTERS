
<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vehicleno = $_POST["vehicleno"];
    $brand = $_POST["brand"];
    $model = $_POST["model"];
    $type = $_POST["type"];
    $nic = $_POST["nic"];
    $year = $_POST["year"];
    $color = $_POST["color"];
    $mileage = $_POST["mileage"];
    $enginetype = $_POST["enginetype"];
    $fuel = $_POST["fuel"];
    $gear = $_POST["gear"];
   




 // First check if NIC exists in your customer table
 $check_nic = $conn->prepare("SELECT NIC FROM customer WHERE NIC = ?");
 $check_nic->bind_param("s", $nic);
 $check_nic->execute();
 $check_nic->store_result();
 
 if ($check_nic->num_rows == 0) {
     // NIC doesn't exist in customer table
     echo "<script>alert('Error: The NIC number you entered does not exist in customer records.');</script>";
 } else {
     // NIC exists, proceed with vehicle registration
     // // Insert into database
    $sql = "INSERT INTO vehicle (vehicleno, brand, model, type,year,color,engineCapacity,transmission,nic) 
    VALUES ('$vehicleno','$brand','$model','$type','$year','$color','$enginetype','$gear','$nic')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data Added Successfully');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
 }
 $check_nic->close();



    // // Insert into database
    // $sql = "INSERT INTO vehicle (vehicleno, brand, model, type,year,color,mileage,enginetype,fuel,gear,nic) 
    // VALUES ('$vehicleno','$brand','$model','$type','$year','$color','$mileage','$enginetype','$fuel','$gear','$nic')";
    
    // if ($conn->query($sql) === TRUE) {
    //     echo "<script>alert('Data Added Successfully');</script>";
    // } else {
    //     echo "Error: " . $sql . "<br>" . $conn->error;
    // }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> createVehiclereport</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">


  
</head>
<body>

    <header>
        <h1>D.H.D MOTORS & PARTS</h1>
       
    </header>
    <div class="container" >
        <aside class="sidebar" style=" height: 180%;" >
            <h2>Menu</h2>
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
        <main class="content" style=" height: 180%;">
            <div class="dashboard-header">
                <h2> Add Vehicle </h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form class="form" action="" method="POST">
                    <!-- Vehicle Number -->



   <div class="form-group">
   <label for="vehicleNo">NIC:</label>

                    <select name="nic">
            <?php
            
            
            // Fetch data from database
            $sql = "SELECT nic FROM customer ORDER BY NIC DESC";
            $result = $conn->query($sql);
            
            // Display options in dropdown
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='".$row['nic']."'>".$row['nic']."</option>";
                }
            } else {
                echo "<option>No items found</option>";
            }
            
            // Close connection
            $conn->close();
            ?>
        </select>
        </div>


                    <div class="form-group">
                        <label for="vehicleNo">Vehicle No:</label>
                        <input type="text" id="vehicleNo" name="vehicleno" required>
                    </div>
            
                    <!-- Vehicle Name/Model -->
                    <div class="form-group">
                        <label for="vehicleName">Vehicle Brand:</label>
                        <input type="text" id="vehicleName" name="brand" required>
                    </div>

                    <div class="form-group">
                        <label for="vehicleName">Vehicle Model:</label>
                        <input type="text" id="vehicleName" name="model" required>
                    </div>
            
                    <!-- Vehicle Type -->
                    <div class="form-group">
                        <label for="vehicleType">Vehicle Type:</label>
                        <select id="vehicleType" name="type" required>
                            <option value="sedan">Sedan</option>
                            <option value="suv">SUV</option>
                            <option value="truck">Truck</option>
                            <option value="hatchback">Hatchback</option>
                            <option value="coupe">Coupe</option>
                            <option value="convertible">Convertible</option>
                        </select>
                    </div>
            
                   
            
                    <!-- Year of Manufacture -->
                    <div class="form-group">
                        <label for="yearOfManufacture">Year of Manufacture:</label>
                        <input type="number" id="yearOfManufacture" name="year" required min="1900" max="2024">
                    </div>
            
                    <!-- Vehicle Color -->
                    <div class="form-group">
                        <label for="vehicleColor">Vehicle Color:</label>
                        <input type="text" id="vehicleColor" name="color" required>
                    </div>
            
                    <!-- Mileage
                    <div class="form-group">
                        <label for="mileage">Mileage (in km):</label>
                        <input type="number" id="mileage" name="mileage" required min="0">
                    </div> -->
            
                    <!-- Engine Type -->
                    <div class="form-group">
                        <label for="engineType">Engine Capacity:</label>
                        <input type="text" id="engineType" name="engineType" required>

                    </div>
            
                    <!-- Fuel Efficiency
                    <div class="form-group">
                        <label for="fuelEfficiency">Fuel Efficiency (km/l):</label>
                        <input type="text" id="fuelEfficiency" name="fuel" required>

                    </div> -->
            
                    <!-- Transmission Type -->
                    <div class="form-group">
                        <label for="transmissionType">Transmission:</label>
                        <select id="transmissionType" name="gear" required>
                            <option value="automatic">Automatic</option>
                            <option value="manual">Manual</option>
                        </select>
                    </div>
            
                   
            
            
                  
                    <div class="form-group">
                        <button type="submit" >Add Vehicle</button>
                        <button type="reset">Reset</button>
                    </div>
            
                   
                </form>
            
          
            </div>
           <br>
        </main>
<br><br>
        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
