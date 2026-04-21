<?php
include 'db.php';
session_start();

// kick them out if they aren't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=Please log in to add items.");
    exit();
}

if (isset($_GET['id'])) {
    $drink_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // check if this exact drink is already in this user's cart
    $check_stmt = $conn->prepare("SELECT CartID, Quantity FROM ShoppingCart WHERE UserID = ? AND DrinkID = ?");
    $check_stmt->bind_param("ii", $user_id, $drink_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // update the quantity by adding 1
        $new_quantity = $row['Quantity'] + 1;
        $update_stmt = $conn->prepare("UPDATE ShoppingCart SET Quantity = ? WHERE CartID = ?");
        $update_stmt->bind_param("ii", $new_quantity, $row['CartID']);
        $update_stmt->execute();
    } else {
        // Insert a brand new row
        $insert_stmt = $conn->prepare("INSERT INTO ShoppingCart (UserID, DrinkID, Quantity) VALUES (?, ?, 1)");
        $insert_stmt->bind_param("ii", $user_id, $drink_id);
        $insert_stmt->execute();
    }
    
    // Send them back to the store
    header("Location: index.php?msg=Added to cart!");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>