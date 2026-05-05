<?php
session_start();
require_once 'includes/db_connect.php';

// Only allow logged-in Tenants to send messages
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $house_id = intval($_POST['house_id']);
    $owner_id = intval($_POST['owner_id']);
    $user_id = $_SESSION['user_id'];
    
    // Sanitize the message so users can't type harmful code
    $message = $conn->real_escape_string($_POST['message']);

    // Insert the message into the database
    $sql = "INSERT INTO inquiries (house_id, user_id, owner_id, message) 
            VALUES ($house_id, $user_id, $owner_id, '$message')";

    if ($conn->query($sql) === TRUE) {
        // Send them back to the details page with a success message in the URL
        header("Location: details.php?id=$house_id&status=success");
    } else {
        header("Location: details.php?id=$house_id&status=error");
    }
}
exit();
?>