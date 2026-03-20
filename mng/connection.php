<?php
    // Database connection parameters
    $servername = "localhost";   
    $username = "root";
    $password = "";
    $dbname = "prgct";

    // Establish connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed. Please try again later.");
    } else {
        echo "Connection succeeded";
    }

    // Close the connection
    $conn->close();
?>
