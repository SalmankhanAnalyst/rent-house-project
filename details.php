<?php 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Error: No House ID found!</div></div>");
}

$house_id = intval($_GET['id']); 

// Fetch House & Average Rating
$sql = "SELECT houses.*, owners.full_name AS owner_name, owners.phone, owners.email AS owner_email,
        (SELECT AVG(rating) FROM reviews WHERE house_id = houses.house_id) AS avg_rating,
        (SELECT COUNT(*) FROM reviews WHERE house_id = houses.house_id) AS review_count
        FROM houses 
        JOIN owners ON houses.owner_id = owners.owner_id 
        WHERE houses.house_id = $house_id";
        
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("<div class='container mt-5'><div class='alert alert-danger'>House not found!</div></div>");
}

$house = $result->fetch_assoc();
$filename = basename($house['image_path']); 
$safe_image_path = "uploads/" . $filename; 
?>

<div class="row mt-4 mb-5">
    <div class="col-md-7 mb-4">
        <img src="<?php echo htmlspecialchars($safe_image_path); ?>" class="img-fluid rounded shadow mb-4" alt="House Image" style="width: 100%; max-height: 500px; object-fit: cover;">
        
        <h4 class="mb-3"><i class="bi bi-star-fill text-warning"></i> Property Reviews</h4>
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'review_added'): ?>
            <div class="alert alert-success">Thank you! Your review has been posted.</div>
        <?php elseif(isset($_GET['error']) && $_GET['error'] == 'already_reviewed'): ?>
            <div class="alert alert-warning">You have already reviewed this property.</div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <?php
                $rev_sql = "SELECT reviews.*, users.full_name FROM reviews JOIN users ON reviews.user_id = users.user_id WHERE house_id = $house_id ORDER BY created_at DESC";
                $rev_result = $conn->query($rev_sql);
                
                if ($rev_result->num_rows > 0) {
                    while ($r = $rev_result->fetch_assoc()) {
                        echo "<div class='mb-3 border-bottom pb-2'>";
                        echo "<strong>" . htmlspecialchars($r['full_name']) . "</strong> ";
                        echo "<span class='text-warning'>";
                        for($i=1; $i<=5; $i++) {
                            echo ($i <= $r['rating']) ? "<i class='bi bi-star-fill'></i>" : "<i class='bi bi-star'></i>";
                        }
                        echo "</span>";
                        echo "<p class='mb-1 small text-muted'>" . date('M j, Y', strtotime($r['created_at'])) . "</p>";
                        echo "<p class='mb-0'>" . nl2br(htmlspecialchars($r['comment'])) . "</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='text-muted mb-0'>No reviews yet. Be the first to review!</p>";
                }
                ?>
            </div>
        </div>

        <?php if(isset($_SESSION['logged_in']) && $_SESSION['role'] === 'user'): ?>
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h5>Leave a Review</h5>
                    <form action="submit_review.php" method="POST">
                        <input type="hidden" name="house_id" value="<?php echo $house_id; ?>">
                        <div class="mb-2">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select w-auto" required>
                                <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                                <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                <option value="3">⭐⭐⭐ (3/5)</option>
                                <option value="2">⭐⭐ (2/5)</option>
                                <option value="1">⭐ (1/5)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comment</label>
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h2 class="card-title text-primary fw-bold"><?php echo htmlspecialchars($house['title']); ?></h2>
                
                <div class="mb-3 text-warning">
                    <?php
                    $avg = round($house['avg_rating']);
                    if ($house['review_count'] > 0) {
                        for($i=1; $i<=5; $i++) {
                            echo ($i <= $avg) ? "<i class='bi bi-star-fill'></i>" : "<i class='bi bi-star'></i>";
                        }
                        echo " <span class='text-muted small'>(" . $house['review_count'] . " Reviews)</span>";
                    } else {
                        echo "<span class='text-muted small'>No ratings yet</span>";
                    }
                    ?>
                </div>

                <h4 class="text-success mb-3">$<?php echo number_format($house['rent_amount'], 2); ?> <small class="text-muted fs-6">/ month</small></h4>
                <p class="text-muted fs-5 mb-4"><i class="bi bi-geo-alt-fill text-danger"></i> <?php echo htmlspecialchars($house['location']); ?></p>

                <div class="row mb-4">
                    <div class="col-6">
                        <strong><i class="bi bi-door-open"></i> Rooms:</strong><br>
                        <span class="fs-5"><?php echo htmlspecialchars($house['rooms']); ?></span>
                    </div>
                    <div class="col-6">
                        <strong>Status:</strong><br>
                        <span class="badge <?php echo ($house['status'] == 'available') ? 'bg-success' : 'bg-secondary'; ?> fs-6">
                            <?php echo ucfirst($house['status']); ?>
                        </span>
                    </div>
                </div>

                <h5>Description</h5>
                <p class="mb-4"><?php echo nl2br(htmlspecialchars($house['description'])); ?></p>
            </div>
        </div>
        
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-person-lines-fill"></i> Contact Owner</h5>
                <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($house['owner_name']); ?></p>
                <p class="mb-3"><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($house['phone']); ?>"><?php echo htmlspecialchars($house['phone']); ?></a></p>
            </div>
        </div>

        <div class="mt-3 text-end">
            <a href="index.php" class="btn btn-outline-secondary">&larr; Back to Listings</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>