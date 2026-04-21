<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $raw_password = $_POST['password'];
    $dob_input = $_POST['dob'];
    
    // --- AGE VERIFICATION SAFEGUARD ---
    $dob = new DateTime($dob_input);
    $now = new DateTime();
    $age = $now->diff($dob)->y; // Calculates the difference in years

    if ($age < 21) {
        // Stop the process if they are under 21
        header("Location: signup.php?error=You must be at least 21 years old to create an account.");
        exit();
    }
    // ----------------------------------

    $hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO Users (Username, Password, DateOfBirth) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $dob_input);
    
    if ($stmt->execute()) {
        header("Location: login.php?msg=Registered successfully! Please log in.");
        exit();
    } else {
        echo "Error: Username might be taken.";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Create an Account</h2>
	<?php if(isset($_GET['error'])): ?>
    <div style="color: white; background-color: #dc3545; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
        <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
	<?php endif; ?>
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <label>Date of Birth:</label><br>
		<input type="date" name="dob" max="<?php echo date('Y-m-d', strtotime('-21 years')); ?>" required><br><br>

        
        <button type="submit">Sign Up</button>
    </form>
    <p><a href="login.php">Already have an account? Log in here.</a></p>
</body>
</html>