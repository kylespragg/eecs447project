<?php
include 'db.php';
session_start();

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$stmt = $conn->prepare("SELECT * FROM Drinks WHERE Name LIKE ?");
$searchTerm = "%" . $search . "%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<body>
    <div style="text-align: right; padding: 10px; background-color: #eee; margin-bottom: 20px;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <strong>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</strong>
            <a href="logout.php" style="margin-left: 15px;">Log Out</a>
			<a href="cart.php" style="margin-left: 15px;">View Cart</a>
        <?php else: ?>
            <a href="login.php">Log In</a> | 
            <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </div>

    <h1>Online Liquor Store</h1>
	
	<?php if(isset($_GET['msg'])): ?>
    <div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; margin-bottom: 20px;">
        <?php echo htmlspecialchars($_GET['msg']); ?>
    </div>
	<?php endif; ?>
    
    <form method="GET">
        <input type="text" name="search" placeholder="Search for a drink..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
	
	<div style="background-color: #fff3cd; padding: 15px; border: 1px solid #ffeeba; margin-bottom: 20px;">
        <h2 style="margin-top: 0;">🔥 Trending Now</h2>
        <ul>
        <?php
        // Connects Drinks to ShoppingCart to find the most popular items
        $trend_sql = "SELECT Drinks.Name, SUM(ShoppingCart.Quantity) AS TotalInCarts 
                      FROM Drinks 
                      JOIN ShoppingCart ON Drinks.DrinkID = ShoppingCart.DrinkID 
                      GROUP BY Drinks.Name 
                      ORDER BY TotalInCarts DESC 
                      LIMIT 3";
        $trend_result = $conn->query($trend_sql);
        
        if ($trend_result->num_rows > 0) {
            while($trend_row = $trend_result->fetch_assoc()) {
                echo "<li><strong>" . htmlspecialchars($trend_row['Name']) . "</strong> - Currently in " . htmlspecialchars($trend_row['TotalInCarts']) . " carts!</li>";
            }
        } else {
            echo "<li>No trending items yet. Be the first to buy!</li>";
        }
        ?>
        </ul>
    </div>

    <div class="inventory">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="drink-card" style="border: 1px solid #ccc; padding: 10px; margin-top: 10px;">
                <h3><?php echo htmlspecialchars($row['Name']); ?></h3>
                <p>Type: <?php echo htmlspecialchars($row['Type']); ?> | Price: $<?php echo htmlspecialchars($row['Price']); ?></p>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="add_to_cart.php?id=<?php echo $row['DrinkID']; ?>">Add to Cart</a>
                <?php else: ?>
                    <a href="login.php">Log in to buy</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>