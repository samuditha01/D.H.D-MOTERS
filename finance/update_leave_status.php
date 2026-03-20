<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'testdb');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $leave_id = $_POST['leave_id'];
    $status = $_POST['status'];
    
    // Update the leave status
    $sql = "UPDATE employee_leave SET status = ? WHERE leave_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $leave_id);
    
    if ($stmt->execute()) {
        // Redirect back to the HR page with success message
        header("Location: humanresourse.php?success=Leave+status+updated+successfully");
    } else {
        // Redirect back with error message
        header("Location: humanresourse.php?error=Error+updating+leave+status");
    }
    
    $stmt->close();
}

$conn->close();
?>