<?php
session_start();
require_once 'includes/db_connect.php';

// Only logged-in tenants can leave reviews
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $house_id = intval($_POST['house_id']);
    $user_id = $_SESSION['user_id'];
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    // Prevent a user from reviewing the same house twice
    $check = $conn->query("SELECT * FROM reviews WHERE house_id = $house_id AND user_id = $user_id");
    if ($check->num_rows > 0) {
        header("Location: details.php?id=$house_id&error=already_reviewed");
        exit();
    }

    $sql = "INSERT INTO reviews (house_id, user_id, rating, comment) VALUES ($house_id, $user_id, $rating, '$comment')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: details.php?id=$house_id&msg=review_added");
    } else {
        header("Location: details.php?id=$house_id&error=db_error");
    }
}
exit();
?>