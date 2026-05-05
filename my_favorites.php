<?php 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 

// Protect page: Must be logged in as User (Tenant)
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="row mb-4">
    <div class="col-12 py-4 bg-white rounded shadow-sm d-flex justify-content-between align-items-center">
        <h2 class="text-danger mb-0"><i class="bi bi-heart-fill"></i> My Saved Properties</h2>
        <a href="index.php" class="btn btn-outline-primary">Browse More</a>
    </div>
</div>

<div class="row">
    <?php
    // JOIN query to get houses that match the user's favorites
    $sql = "SELECT houses.* FROM houses 
            JOIN favorites ON houses.house_id = favorites.house_id 
            WHERE favorites.user_id = $user_id
            ORDER BY favorites.created_at DESC";
            
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $filename = basename($row['image_path']); 
            $safe_image_path = "uploads/" . $filename; 
            $house_id = $row['house_id'];
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-danger">
                    <img src="<?php echo htmlspecialchars($safe_image_path); ?>" class="card-img-top rounded-top" alt="House Image" style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title text-truncate fw-bold"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text text-muted small mb-2">📍 <?php echo htmlspecialchars($row['location']); ?></p>
                        <h5 class="text-success fw-bold">$<?php echo number_format($row['rent_amount'], 2); ?> <small class="text-muted fs-6 fw-normal">/ month</small></h5>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3 pt-0 d-flex gap-2">
                        <a href="details.php?id=<?php echo $house_id; ?>" class="btn btn-primary flex-grow-1">View Details</a>
                        <a href="toggle_favorite.php?id=<?php echo $house_id; ?>" class="btn btn-danger" title="Remove from Favorites"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
            </div>
            
            <?php
        }
    } else {
        echo "<div class='col-12'><div class='alert alert-info text-center p-4'>You haven't saved any properties yet. Click the heart icon on a listing to save it here!</div></div>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>