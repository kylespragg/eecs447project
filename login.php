<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $raw_password = $_POST['password'];
    
    // find the user by username
    $stmt = $conn->prepare("SELECT UserID, Password FROM Users WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // verify the typed password against the hashed password in the database
        if (password_verify($raw_password, $row['Password'])) {
            
            // save their UserID to the session
            $_SESSION['user_id'] = $row['UserID'];
            $_SESSION['username'] = $username;
            
            // Redirect them to the store
            header("Location: index.php");
            exit();
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Log In</h2>
    <?php if(isset($_GET['msg'])) echo "<p style='color:green'>" . $_GET['msg'] . "</p>"; ?>
    
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Log In</button>
    </form>
    <p><a href="signup.php">Need an account? Sign up here.</a></p>
</body>
</html>