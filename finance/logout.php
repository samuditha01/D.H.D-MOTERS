<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> logout</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles2.css">

  
</head>
<body >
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
            <a href="./humanresourse.php" >Paysheets</a>
            <a href="./sales.php">Daily Sales Report</a>

            
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./leave.php" >Leave</a>

            <a href="./store.php">Stock</a>

            <a href="./logout.php" class="active">Log Out</a>




           
        </aside>
        <main class="content">
           

           
            <div style="justify-content: center; align-items: center ;">
                
                <div class="logout-container">
                    <h2>Are you sure you want to log out?</h2>
                    <button class="btn-logout" onclick="logout()">Log Out</button>
                    <button class="btn-cancel" onclick="cancelLogout()">Cancel</button>
                </div>      
               
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>


    <script>
        function logout() {
            alert("You have logged out successfully!");
            window.location.href = "../login.php"; 
        }

        function cancelLogout() {
            window.location.href = "customer.php"; 
        }
    </script>
</body>


</html>
