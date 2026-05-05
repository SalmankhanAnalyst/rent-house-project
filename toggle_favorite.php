<?php
session_start();
require_once 'includes/db_connect.php';

// Only allow logged-in Tenants to use this feature
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $house_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Check if the tenant already favorited this house
    $check_sql = "SELECT * FROM favorites WHERE user_id = $user_id AND house_id = $house_id";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        // If it's already a favorite, clicking the button again REMOVES it
        $conn->query("DELETE FROM favorites WHERE user_id = $user_id AND house_id = $house_id");
    } else {
        // If it's not a favorite, ADD it
        $conn->query("INSERT INTO favorites (user_id, house_id) VALUES ($user_id, $house_id)");
    }
}

// Redirect them seamlessly back to the page they were just on!
if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: index.php");
}
exit();
?>