<?php
// Start the session
session_start();

// Check if the username is stored in the session
if (!isset($_SESSION['username'])) {
    // Redirect to the registration page if the username is not stored in the session
    header('Location: register.php');
    exit;
}

// Get the username from the session
$username = $_SESSION['username'];

// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'user_accounts');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve the user profile from the database
$sql = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Close the connection
$conn->close();
?>

<!-- Header Section -->
<header style="background-color: #f0f0f0; padding: 10px; display: flex; align-items: center; justify-content: space-between;">
    <div style="display: flex; align-items: center;">
        <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Picture" style="width: 40px; height: 40px; border-radius: 50%; margin-right: 10px;">
        <span style="font-weight: bold;"><?php echo $user['name']; ?></span>
    </div>
 <a href="logout.php" style="text-decoration: none; background-color: #ccc; padding: 5px 10px; border-radius: 5px;">Logout</a>
</header>
