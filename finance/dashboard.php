<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> dashboard</title>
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
            <!-- <a href="./dashboard.html" class="active">Dashboard</a> -->
            <a href="./customer.html">Customer</a>
            <a href="./financial.html">Financial</a>
            <a href="./humanresourse.html">Human Resource</a>
            <a href="./repairmanage.html">Repair Manage</a>
            <a href="./store.html">Stock</a>
            <a href="./sales.html">Sales</a>
            <a href="./vehicles.html">Vehicles</a>
            <a href="./logout.html">Log Out</a>
            


           
        </aside>
        <main class="content">
            <div class="dashboard-header">
                <h2>Dashboard</h2>
                <button>Create Report</button>
            </div>
           

           
            <div class="cards">
                
                <div class="card">
                    <h3>This Week Revenue</h3>
                    <p>$57k</p>
                    <small>14.5% increase from last month</small>
                </div>
                <div class="card">
                    <h3>Last Month Revenue</h3>
                    <p>$14k</p>
                    <small>14.5% increase from previous month</small>
                </div>
                <div class="card">
                    <h3>This Week Revenue</h3>
                    <p>$57k</p>
                    <small>14.5% increase from last month</small>
                </div>
                <div class="card">
                    <h3>Last Month Revenue</h3>
                    <p>$14k</p>
                    <small>14.5% increase from previous month</small>
                </div>
            </div>
            <div class="chart">
                <h3>Revenue</h3>
                <canvas id="revenueChart" style="width:100%; max-height: 400px;"></canvas>
            </div>
        </main>

        
    </div>
    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>
</body>
</html>
