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

    /* Registration Form Styles */
    .register-form {
        max-width: 400px;
        margin: 40px auto;
        padding: 20px;
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .register-form h2 {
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

    .login-link {
        text-align: center;
        margin-top: 20px;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
       .register-form {
            margin: 20px auto;
            padding: 10px;
        }
    }

    @media (max-width: 480px) {
        .register-form {
            margin: 10px auto;
            padding: 5px;
        }
        .form-group input {
            height: 30px;
        }
    }
</style>

<div class="register-form">
    <h2>Register</h2>
    <form  method="POST" action="register.php">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text"  onfocus="this.value=''" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="email"  onfocus="this.value=''">Email:</label>
            <input type="email" id="email" name="email" required>
  </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" onfocus="this.value=''" id="password" name="password" required>
        </div>
        <div class="form-group">
            <input  type="submit" value="Register" name="submit">
        </div>
        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login here</a>.</p>
        </div>
    </form>
</div>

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
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert the new user into the database
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Start a new session
        session_start();

        // Store the username in the session
        $_SESSION['username'] = $username;

        // Redirect to the next page
        header('Location: profile.php');
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

 // Close the connection
    $conn->close();
}
?>
<script>

</script>
