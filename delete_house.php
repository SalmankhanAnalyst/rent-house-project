<?php
require_once 'includes/db_connect.php';

// Kick out anyone who isn't logged in OR isn't an owner
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

// Check if an ID was provided
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $house_id = intval($_GET['id']);
    $owner_id = $_SESSION['user_id']; // The ID of the currently logged-in owner

    // First, let's find the house to make sure THIS owner actually owns it, and grab the image path
    $check_sql = "SELECT image_path FROM houses WHERE house_id = $house_id AND owner_id = $owner_id";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Fix the path to point to the actual file location
        $filename = basename($row['image_path']);
        $actual_file_path = "uploads/" . $filename;

        // Delete the house from the database
        $delete_sql = "DELETE FROM houses WHERE house_id = $house_id";
        
        if ($conn->query($delete_sql) === TRUE) {
            // If database deletion was successful, delete the physical image file from the uploads folder
            if (file_exists($actual_file_path)) {
                unlink($actual_file_path); // The unlink() function deletes files in PHP
            }
            
            // Redirect back to the dashboard with a success message in the URL
            header("Location: owner_dashboard.php?msg=deleted");
            exit();
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    } else {
        // If the query returns 0 rows, it means the house doesn't exist OR this owner doesn't own it
        die("<div class='alert alert-danger'>Unauthorized action or house not found.</div>");
    }
} else {
    header("Location: owner_dashboard.php");
    exit();
}
?>