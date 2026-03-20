
<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'testdb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // $iid = $_POST["iid"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $position = $_POST["position"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $cm = $_POST["cm"];
    $empid = $_POST["empid"];







    // Insert into database
    $sql = "INSERT INTO interviews (firstName,lastName,phone,email,position,date,time,notes,gender,empId) 
    VALUES ('$fname','$lname','$phone','$email','$position','$date','$time','$cm','$gender','$empid')";
    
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
    <title>add interview</title>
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
            <a href="./financial.php">Financial</a>
            <a href="./humanresourse.php" class="active">Human Resource</a>
            <a href="./repairmanage.php">Repair Manage</a>
            <a href="./store.php" >Stock</a>
            <a href="./sales.php">Sales</a>
            <a href="./vehicles.php">Vehicles</a>
            <a href="./logout.php">Log Out</a>
        </aside>

        <main class="content">
            <div class="dashboard-header">
                <h2>Create Interview</h2>
            </div>
<br>
<form action="" class="form" method="POST">
    <!-- <div class="form-group">
        <label for="">Interview ID:</label>
        <input type="text" id="" name="iid" required>
    </div> -->

    <div class="form-group">
        <label for="">Candidate First Name:</label>
        <input type="text" id="" name="fname" required>
    </div>
    <div class="form-group">
        <label for="">Candidate Last Name:</label>
        <input type="text" id="" name="lname" required>
    </div>
    <div class="form-group">
        <label for="">Candidate Contact:</label>
        <input type="text" id="" name="phone" required>
    </div>
    <div class="form-group">
        <label for="">Candidate Email:</label>
        <input type="text" id="" name="email" required>
    </div>
   <div class="form-group">
   <label for="">Candidate Gender:</label>

    <select id="" name="gender" required>
                                   <option value="Male">Male</option>
                                   <option value="Female">Female</option>
                               </select> <br><br></div>

    <div class="form-group">
        <label for="">Position:</label>
        <input type="text" id="" name="position" required>
    </div>

    <div class="form-group">
        <label for="">Interview Date:</label>
        <input type="date" id="" name="date" required>
    </div>

    <div class="form-group">
        <label for="">Interview Time:</label>
        <input type="time" id="" name="time" required>
    </div>



    
    <div class="form-group">
        <label for="">Notes:</label>
        <textarea id="comments" name="cm" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label for="">Interviewe By:</label>
        <input type="empid" id="" name="empid" placeholder="Your Manager ID" required>
    </div>
    <div class="form-group">
        <button type="submit">Add Interview</button>
        <button type="reset">Reset</button>

    </div>
</form>
        </main>
    </div>

    <footer class="footer">
        &copy; 2024 All Rights Reserved.
    </footer>

</body>
</html>
