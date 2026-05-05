<?php
require_once 'includes/db_connect.php';
session_start();

// Ensure only the admin can run this script
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Check if type and id are provided
if (isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = intval($_GET['id']);

    if ($type === 'house') {
        // Delete a specific house
        $sql = "SELECT image_path FROM houses WHERE house_id = $id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $filename = basename($row['image_path']);
            $file_to_delete = "uploads/" . $filename;
            
            // Delete from database
            if ($conn->query("DELETE FROM houses WHERE house_id = $id") === TRUE) {
                // Delete image file
                if (file_exists($file_to_delete)) { unlink($file_to_delete); }
            }
        }
    } 
    elseif ($type === 'owner') {
        // Delete an owner (Because we used ON DELETE CASCADE in Phase 2, this automatically deletes their houses too!)
        $conn->query("DELETE FROM owners WHERE owner_id = $id");
    } 
    elseif ($type === 'user') {
        // Delete a tenant
        $conn->query("DELETE FROM users WHERE user_id = $id");
    }
}

// Send the admin right back to the dashboard after deleting
header("Location: admin_dashboard.php");
exit();
?>