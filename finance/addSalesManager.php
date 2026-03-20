<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> addNewSalesManager</title>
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
            <a href="./customer.php" >Customer</a>
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php">Stock</a>
            <a href="./sales.php" class="active">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Sales Manager</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form action="add_finance_manager.php" method="POST" class="form">
                    <div class="form-group">
                        <label for="firstName">First Name:</label>
                        <input type="text" id="firstname" name="firstname" placeholder="Enter First name" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name:</label>
                        <input type="text" id="lastname" name="lastname" placeholder="Enter Last name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" name="email" placeholder="Enter email address" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number:</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter phone number" pattern="[0-9]{10}" required>
                    </div>
                    
                        <div class="form-group">
                            <label for="position">Gender:</label>
                            <select id="financegender" name="financegender" required>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select> <br><br>
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <textarea id="address" name="address" placeholder="Enter address" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="employeeID"> Date of hire:</label>
                        <input type="date" id="employeeID" name="employeeID" placeholder="Enter hire date" required>
                    </div>
                    <div class="form-group">
                        <label for="employeeID"> Date of birth:</label>
                        <input type="date" id="employeeID" name="employeeID" placeholder="Enter hire birth" required>
                    </div>

                   
                    <div class="form-group">
                        <label for="address">Address:</label>
                        <textarea id="address" name="address" placeholder="Enter address" rows="4" required></textarea>
                    </div>
                    
                   
                    <div class="form-group">
                        <label for="address">Targets:</label>
                        <textarea id="address" name="address" placeholder="Enter Targets" rows="" required></textarea>
                    </div>
                    
                  
                    
                    <div class="form-group">
                        <button type="submit">Add Manager</button>
                        <button type="reset">Reset</button>
                        <br><br>
                    </div>
            </div>
                </form>
            </div>
           <br><br>
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
