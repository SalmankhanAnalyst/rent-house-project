<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

// Protect this page: Kick out anyone who isn't logged in OR isn't an owner
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];
?>

<div class="row mt-4">
    <div class="col-md-8">
        <h2>My Dashboard</h2>
        <p class="lead">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="add_house.php" class="btn btn-primary">+ Add New House</a>
    </div>
</div>
<hr>

<div class="row">
    <?php
    // Fetch only the houses belonging to the logged-in owner
    $sql = "SELECT * FROM houses WHERE owner_id = '$owner_id' ORDER BY created_at DESC";
    $result = $conn->query($sql);

    // Check if the owner has listed any houses yet
    if ($result->num_rows > 0) {
        // Loop through each house and create a card
        while ($row = $result->fetch_assoc()) {
            // Determine badge color based on status
            $badge_color = ($row['status'] == 'available') ? 'bg-success' : 'bg-secondary';
            ?>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" class="card-img-top" alt="House Image" style="height: 200px; object-fit: cover;">
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            📍 <?php echo htmlspecialchars($row['location']); ?>
                        </h6>
                        <p class="card-text">
                            <strong>Rent:</strong> $<?php echo number_format($row['rent_amount'], 2); ?> / month<br>
                            <strong>Rooms:</strong> <?php echo $row['rooms']; ?><br>
                            <strong>Status:</strong> <span class="badge <?php echo $badge_color; ?>"><?php echo ucfirst($row['status']); ?></span>
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="edit_house.php?id=<?php echo $row['house_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        
                        <a href="delete_house.php?id=<?php echo $row['house_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to permanently delete this house listing?');">Delete</a>
                    </div>
                </div>
            </div>

            <?php
        }
    } else {
        // Message if no houses are found
        echo "<div class='col-12'><div class='alert alert-info'>You haven't listed any houses yet. Click the '+ Add New House' button to get started!</div></div>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>