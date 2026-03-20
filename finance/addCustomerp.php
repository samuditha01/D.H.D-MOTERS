<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> addCustomerPromotions</title>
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
            <a href="./vehicles.php">Vehicles</a>

            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" class="active">Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./humanresourse.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php">Log Out</a>


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Add New Customer Promotions</h2>
            </div>
           <div> <P></P> <P> </P></div>
            <div >
                <form action="add_finance_manager.php" method="POST" class="form">
                    <div class="form-group">
                        <label for="promotion-id">Promotion ID:</label>
                        <input type="text" id="promotion-id" name="promotion_id" placeholder="Enter Promotion ID" required>
                
                    </div>
                    <div class="form-group">
                        <label for="promotion-type">Promotion Type:</label>
                    <input type="text" id="promotion-type" name="promotion_type" placeholder="Enter Promotion Type" required>
                
                    </div>

                    <div class="form-group">
                        <label for="discount">Discount (%):</label>
                    <input type="number" id="discount" name="discount" placeholder="Enter Discount Percentage" required min="0" max="100">
                    </div>
                   

                  
            
                   
            
                    
                    <div class="form-group">
                        <button type="submit">Add Promotion</button>
                        <button type="reset">Reset</button>
                        <br><br>
                    </div>
                
            </form> <br><br>
            </div>
           
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

    
</body>

</html>
