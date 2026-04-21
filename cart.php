<?php
include 'db.php';
session_start();

// Must be logged in to view the cart
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=Please log in to view your cart.");
    exit();
}

$user_id = $_SESSION['user_id'];

// The JOIN query: connects the cart to the drink details and calculates the subtotal math
$sql = "SELECT Drinks.Name, Drinks.Price, ShoppingCart.Quantity, (Drinks.Price * ShoppingCart.Quantity) AS Subtotal 
        FROM ShoppingCart 
        JOIN Drinks ON ShoppingCart.DrinkID = Drinks.DrinkID 
        WHERE ShoppingCart.UserID = ?";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$grand_total = 0;
?>

<!DOCTYPE html>
<html>
<body>
    <div style="text-align: right; padding: 10px; background-color: #eee; margin-bottom: 20px;">
        <strong>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</strong>
        <a href="index.php" style="margin-left: 15px;">Back to Store</a>
        <a href="logout.php" style="margin-left: 15px;">Log Out</a>
    </div>

    <h2>Your Shopping Cart</h2>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="10" style="border-collapse: collapse;">
            <tr style="background-color: #f2f2f2;">
                <th>Drink</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['Name']); ?></td>
                    <td>$<?php echo number_format($row['Price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['Quantity']); ?></td>
                    <td>$<?php echo number_format($row['Subtotal'], 2); ?></td>
                </tr>
                <?php $grand_total += $row['Subtotal']; ?>
            <?php endwhile; ?>
        </table>
        
        <h3>Grand Total: $<?php echo number_format($grand_total, 2); ?></h3>
		<a href="checkout.php" style="display: inline-block; padding: 10px 20px; font-size: 16px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">Proceed to Checkout</a>
        
    <?php else: ?>
        <p>Your cart is completely empty!</p>
    <?php endif; ?>
</body>
</html>