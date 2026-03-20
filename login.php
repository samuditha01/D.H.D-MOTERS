<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Login</title>
    <link rel="stylesheet" href="styles.css">

 
</head>
<body class="login-body">
    <div class="login-container">
        <h2>D.H.D MOTERS & PARTS</h2>
        <form id="adminLoginForm">
            <div class="login-form-group">
                <label >User Name:</label>
                <input type="text" id="username" placeholder="Enter your UserName" required>
            </div>
            <div class="login-form-group">
                <label >Password:</label>
                <input type="password" id="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

    <script>
        document.getElementById("adminLoginForm").addEventListener("submit", function(event) {
            event.preventDefault(); 
            
            let username = document.getElementById("username").value;
            let password = document.getElementById("password").value;

        
            if (username === "hr" && password === "hr123") {
            
                window.location.href = "../D.H.D MOTERS/mng/customer.php";
            }
            else  if (username === "repair" && password === "repair123") {
            
            window.location.href = "../D.H.D MOTERS/repair/repairmanage.php";
        }
       
        else  if (username === "finance" && password === "finance123") {
            
            window.location.href = "../D.H.D MOTERS/finance/financial.php";
        }

        else  if (username === "stock" && password === "stock123") {
            
            window.location.href = "../D.H.D MOTERS/stock/store.php";
        }
            
            
            else {
            
                alert("Invalid username or password. Please try again.");
            }
        });
    </script>
</body>
</html>
