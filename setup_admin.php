<?php
require_once 'includes/db_connect.php';

// The credentials for your master admin
$username = "admin";
$email = "admin@renthouse.com";
$password = "admin123"; 

// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists
$check = $conn->query("SELECT * FROM admin WHERE username = '$username'");
if ($check->num_rows > 0) {
    echo "Admin account already exists!";
} else {
    // Insert into database
    $sql = "INSERT INTO admin (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
    if ($conn->query($sql) === TRUE) {
        echo "<h3>Success!</h3><p>Admin created. Username: <strong>$username</strong> | Password: <strong>$password</strong></p>";
        echo "<p><strong>IMPORTANT:</strong> Delete this setup_admin.php file right now for security!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>