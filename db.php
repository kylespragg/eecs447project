<?php

$host = "mysql.eecs.ku.edu"; 
$user = "447s26_c603t230"; 
$pass = "GnASuJbq7LGD"; 
$dbname = "447s26_c603t230";

// Create a new MySQLi object to establish the connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check if the connection failed and kill the page if it did
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>