<?php
include 'db.php';
session_start();

// kick them out if they aren't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=Please log in to checkout.");
    exit();
}

$user_id = $_SESSION['user_id'];

// run the DELETE query to empty the cart for this specific user
$stmt = $conn->prepare("DELETE FROM ShoppingCart WHERE UserID = ?");
$stmt->bind_param("i", $user_id);

// execute and redirect with a success message
if ($stmt->execute()) {
    header("Location: index.php?msg=Thank you for your purchase! Your order has been placed.");
    exit();
} else {
    echo "Error: Could not process checkout.";
}
?>