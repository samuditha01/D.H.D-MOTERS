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
            <!-- <a href="./dashboard.html">Dashboard</a> -->
            <a href="./customer.php" >Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php" class="active">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php" >Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content" style=" height: 180%;">
            <div class="dashboard-header">
                <h2> Create Vehicle Report</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form class="form" action="/submitVehicleDetails" method="POST">
                    <!-- Vehicle Number -->
                    <div class="form-group">
                        <label for="vehicleNo">Vehicle No:</label>
                        <input type="text" id="vehicleNo" name="vehicleNo" required>
                    </div>
            
                    <!-- Vehicle Name/Model -->
                    <div class="form-group">
                        <label for="vehicleName">Vehicle Brand:</label>
                        <input type="text" id="vehicleName" name="vehicleName" required>
                    </div>

                    <div class="form-group">
                        <label for="vehicleName">Vehicle Model:</label>
                        <input type="text" id="vehicleName" name="vehicleName" required>
                    </div>
            
                    <!-- Vehicle Type -->
                    <div class="form-group">
                        <label for="vehicleType">Vehicle Type:</label>
                        <select id="vehicleType" name="vehicleType" required>
                            <option value="sedan">Sedan</option>
                            <option value="suv">SUV</option>
                            <option value="truck">Truck</option>
                            <option value="hatchback">Hatchback</option>
                            <option value="coupe">Coupe</option>
                            <option value="convertible">Convertible</option>
                        </select>
                    </div>
            
                    <!-- Make/Brand -->
                    <div class="form-group">
                        <label for="makeBrand">Owner's Name:</label>
                        <input type="text" id="makeBrand" name="makeBrand" required>
                    </div>

                    <div class="form-group">
                        <label for="makeBrand">Owner's ID:</label>
                        <input type="number" id="makeBrand" name="makeBrand" required>
                    </div>
            
                    <!-- Year of Manufacture -->
                    <div class="form-group">
                        <label for="yearOfManufacture">Year of Manufacture:</label>
                        <input type="number" id="yearOfManufacture" name="yearOfManufacture" required min="1900" max="2024">
                    </div>
            
                    <!-- Vehicle Color -->
                    <div class="form-group">
                        <label for="vehicleColor">Vehicle Color:</label>
                        <input type="text" id="vehicleColor" name="vehicleColor" required>
                    </div>
            
                    <!-- Mileage -->
                    <div class="form-group">
                        <label for="mileage">Mileage (in km):</label>
                        <input type="number" id="mileage" name="mileage" required min="0">
                    </div>
            
                    <!-- Engine Type -->
                    <div class="form-group">
                        <label for="engineType">Engine Type:</label>
                        <select id="engineType" name="engineType" required>
                            <option value="petrol">Petrol</option>
                            <option value="diesel">Diesel</option>
                            <option value="electric">Electric</option>
                        </select>
                    </div>
            
                    <!-- Fuel Efficiency -->
                    <div class="form-group">
                        <label for="fuelEfficiency">Fuel Efficiency (km/l):</label>
                        <input type="text" id="fuelEfficiency" name="fuelEfficiency" required>
                    </div>
            
                    <!-- Transmission Type -->
                    <div class="form-group">
                        <label for="transmissionType">Transmission Type:</label>
                        <select id="transmissionType" name="transmissionType" required>
                            <option value="automatic">Automatic</option>
                            <option value="manual">Manual</option>
                        </select>
                    </div>
            
                   
            
                    <!-- Date of Repair -->
                    <div class="form-group">
                        <label for="repairDate">Latest Date of Repair:</label>
                        <input type="date" id="repairDate" name="repairDate">
                    </div>
            
                    <!-- Repair Note -->
                    <div class="form-group">
                        <label for="repairNote">Latest Repair Note:</label>
                        <textarea id="repairNote" name="repairNote" rows="4"></textarea>
                    </div>

                     <!-- Repair Note -->
                     <div class="form-group">
                        <label for="repairNote"> Repair History:</label>
                        <textarea id="repairNote" name="repairNote" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" >Create Report</button>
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
