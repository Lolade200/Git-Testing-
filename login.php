<!-- login.php -->

<?php
if (isset($_POST['submit'])) {
    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'user_accounts');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare the input data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Retrieve the user profile from the database
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Start a new session
            session_start();

            // Store the username in the session
    $_SESSION['username'] = $username;

            // Redirect to the user_profile.php page
            header('Location: user_profile.php');
            exit;
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "Username not found.";
    }

    // Close the connection
    if (isset($conn)) {
        $conn->close();
    }
}
?>

<style>
    /* Global Styles */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
 }

    /* Login Form Styles */
    .login-form {
        max-width: 400px;
        margin: 40px auto;
        padding: 20px;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .login-form h2 {
        margin-bottom: 20px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
    }

    .form-group input {
        width: 100%;
        height: 40px;
   padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .form-group input[type="submit"] {
        background-color: #4CAF50;
        color: #fff;
        cursor: pointer;
    }

    .form-group input[type="submit"]:hover {
        background-color: #3e8e41;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        .login-form {
            margin: 20px auto;
            padding: 10px;
        }
    }

    @media (max-width: 480px) {
        .login-form {
            margin: 10px auto;
            padding: 5px;
        }
  .form-group input {
            height: 30px;
        }
    }
</style>

<div class="login-form">
    <h2>Login</h2>
    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text"  onfocus="this.value=''"id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password"  onfocus="this.value=''" id="password" name="password" required>
        </div>
        <div class="form-group">
            <input type="submit" value="Login" name="submit">
        </div>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a>.</p>

</div>
