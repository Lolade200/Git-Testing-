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
?>

<form method="POST" action="profile.php" enctype="multipart/form-data">
    <label for="name">Name:</label><br>
    <input type="text" id="name" name="name" required><br><br>
    <label for="profile_picture">Profile Picture:</label><br>
    <input type="file" id="profile_picture" name="profile_picture" required><br><br>
    <input type="submit" value="Submit" name="submit">
</form>

<?php
if (isset($_POST['submit'])) {
    // Connect to the database
    $conn = new mysqli('localhost', 'root', '', 'user_accounts');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare the input data
    $name = $_POST['name'];
    $profile_picture = $_FILES['profile_picture'];

    // Specify the full path to the uploads/ directory
    $profile_picture_destination = 'Images/' . $profile_picture['name'];

    // Move the uploaded file to the uploads/ directory
    if (move_uploaded_file($profile_picture['tmp_name'], $profile_picture_destination)) {
        // Update the user profile in the database
        $sql = "UPDATE users SET name = '$name', profile_picture = '$profile_picture_destination' WHERE username = '$username'";

        if ($conn->query($sql) === TRUE) {
 // Redirect to the user_profile.php page
            header('Location: user_profile.php');
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error uploading profile picture.";
    }

    // Close the connection
    $conn->close();
}
?>

