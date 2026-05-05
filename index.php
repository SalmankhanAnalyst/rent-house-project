<?php 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 

// Initialize search and sort variables
$search_location = "";
$search_max_rent = "";
$search_min_rooms = "";
$sort_by = "newest"; 

// PAGINATION SETTINGS
$results_per_page = 6; 
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $results_per_page;

// Build the base SQL conditions
$where_sql = "WHERE status = 'available'";
$url_params = ""; 

if (isset($_GET['search'])) {
    $url_params .= "&search=1";
    if (!empty($_GET['location'])) {
        $search_location = $conn->real_escape_string($_GET['location']);
        $where_sql .= " AND location LIKE '%$search_location%'"; 
        $url_params .= "&location=" . urlencode($search_location);
    }
    if (!empty($_GET['max_rent'])) {
        $search_max_rent = floatval($_GET['max_rent']);
        $where_sql .= " AND rent_amount <= $search_max_rent";
        $url_params .= "&max_rent=$search_max_rent";
    }
    if (!empty($_GET['min_rooms'])) {
        $search_min_rooms = intval($_GET['min_rooms']);
        $where_sql .= " AND rooms >= $search_min_rooms";
        $url_params .= "&min_rooms=$search_min_rooms";
    }
    if (!empty($_GET['sort_by'])) {
        $sort_by = $_GET['sort_by'];
        $url_params .= "&sort_by=$sort_by";
    }
}

// Get Total Pages
$count_sql = "SELECT COUNT(*) AS total FROM houses " . $where_sql;
$total_result = $conn->query($count_sql);
$total_rows = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $results_per_page);

// Apply Sorting
$order_sql = " ORDER BY created_at DESC";
if ($sort_by === 'price_low') {
    $order_sql = " ORDER BY rent_amount ASC";
} elseif ($sort_by === 'price_high') {
    $order_sql = " ORDER BY rent_amount DESC";
}

// FINAL SQL: Fetch houses WITH their average rating and total reviews
$final_sql = "SELECT houses.*, 
             (SELECT AVG(rating) FROM reviews WHERE reviews.house_id = houses.house_id) AS avg_rating,
             (SELECT COUNT(*) FROM reviews WHERE reviews.house_id = houses.house_id) AS review_count
             FROM houses " . $where_sql . $order_sql . " LIMIT $results_per_page OFFSET $offset";
             
$result = $conn->query($final_sql);
?>

<div class="row mb-4 text-center">
    <div class="col-12 py-5 bg-white rounded shadow-sm">
        <h1 class="display-5 fw-bold text-primary"><i class="bi bi-house-heart"></i> Find Your Perfect Rental Home</h1>
        <p class="lead text-muted">Browse our available properties and connect with owners today.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body">
                <form action="index.php" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-bold"><i class="bi bi-geo-alt"></i> Location</label>
                        <input type="text" class="form-control" name="location" placeholder="City or street..." value="<?php echo htmlspecialchars($search_location); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted fw-bold"><i class="bi bi-currency-dollar"></i> Max Rent</label>
                        <input type="number" step="0.01" class="form-control" name="max_rent" placeholder="e.g. 1500" value="<?php echo htmlspecialchars($search_max_rent); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted fw-bold"><i class="bi bi-door-open"></i> Min Rooms</label>
                        <select class="form-select" name="min_rooms">
                            <option value="">Any</option>
                            <option value="1" <?php if($search_min_rooms == 1) echo 'selected'; ?>>1+ Room</option>
                            <option value="2" <?php if($search_min_rooms == 2) echo 'selected'; ?>>2+ Rooms</option>
                            <option value="3" <?php if($search_min_rooms == 3) echo 'selected'; ?>>3+ Rooms</option>
                            <option value="4" <?php if($search_min_rooms == 4) echo 'selected'; ?>>4+ Rooms</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-bold"><i class="bi bi-filter-circle"></i> Sort By</label>
                        <select class="form-select" name="sort_by">
                            <option value="newest" <?php if($sort_by == 'newest') echo 'selected'; ?>>Newest First</option>
                            <option value="price_low" <?php if($sort_by == 'price_low') echo 'selected'; ?>>Price: Low to High</option>
                            <option value="price_high" <?php if($sort_by == 'price_high') echo 'selected'; ?>>Price: High to Low</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="search" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-3 d-flex justify-content-between align-items-center">
        <h3>Available Properties</h3>
        <?php if(isset($_GET['search'])): ?>
            <a href="index.php" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i> Clear Filters</a>
        <?php endif; ?>
        <hr>
    </div>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $house_id = $row['house_id']; 
            $filename = basename($row['image_path']); 
            $safe_image_path = "uploads/" . $filename; 
            
            $full_desc = htmlspecialchars($row['description']);
            $snippet = (strlen($full_desc) > 75) ? substr($full_desc, 0, 75) . '...' : $full_desc;
            $posted_time = strtotime($row['created_at']);
            $two_days_ago = strtotime('-2 days');
            $is_new = ($posted_time > $two_days_ago);
            ?>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 position-relative">
                    <?php if($is_new): ?>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2 shadow p-2"><i class="bi bi-star-fill"></i> New!</span>
                    <?php endif; ?>

                    <img src="<?php echo htmlspecialchars($safe_image_path); ?>" class="card-img-top rounded-top" alt="House Image" style="height: 220px; object-fit: cover;">
                    
                    <div class="card-body">
                        <h5 class="card-title text-truncate fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['title']); ?></h5>
                        
                        <div class="text-warning small mb-2">
                            <?php 
                            if ($row['review_count'] > 0) {
                                $avg = round($row['avg_rating']);
                                for($i=1; $i<=5; $i++) {
                                    echo ($i <= $avg) ? "<i class='bi bi-star-fill'></i>" : "<i class='bi bi-star'></i>";
                                }
                                echo " <span class='text-muted'>(" . $row['review_count'] . ")</span>";
                            } else {
                                echo "<span class='text-muted fst-italic'>No reviews yet</span>";
                            }
                            ?>
                        </div>

                        <p class="card-text text-muted small mb-2"><i class="bi bi-geo-alt text-danger"></i> <?php echo htmlspecialchars($row['location']); ?></p>
                        <p class="text-secondary small fst-italic mb-3">"<?php echo $snippet; ?>"</p>
                        <h5 class="text-success mb-3 fw-bold"><i class="bi bi-tag-fill"></i> $<?php echo number_format($row['rent_amount'], 2); ?> <small class="text-muted fs-6 fw-normal">/ month</small></h5>
                        <div class="d-flex justify-content-between text-muted small mb-3 p-2 bg-light rounded">
                            <span><i class="bi bi-door-open-fill text-primary"></i> <?php echo htmlspecialchars($row['rooms']); ?> Rooms</span>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-0 pb-3 pt-0 d-flex gap-2">
                        <a href="details.php?id=<?php echo $house_id; ?>" class="btn btn-primary flex-grow-1 fw-bold">View Details</a>
                        
                        <?php if(isset($_SESSION['logged_in']) && $_SESSION['role'] === 'user'): ?>
                            <?php
                            $user_id = $_SESSION['user_id'];
                            $fav_check = $conn->query("SELECT * FROM favorites WHERE user_id = $user_id AND house_id = $house_id");
                            $is_fav = ($fav_check->num_rows > 0);
                            ?>
                            <a href="toggle_favorite.php?id=<?php echo $house_id; ?>" class="btn <?php echo $is_fav ? 'btn-danger' : 'btn-outline-danger'; ?>" title="Save">
                                <i class="bi <?php echo $is_fav ? 'bi-heart-fill' : 'bi-heart'; ?>"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='col-12'><div class='alert alert-warning text-center p-4'><i class='bi bi-emoji-frown fs-2 d-block mb-2'></i> No properties found.</div></div>";
    }
    ?>
</div>

<?php if ($total_pages > 1): ?>
<nav aria-label="Page navigation" class="mt-4 mb-5">
    <ul class="pagination justify-content-center">
        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $url_params; ?>">Previous</a>
        </li>
        <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                <a class="page-link" href="?page=<?php echo $i; ?><?php echo $url_params; ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $url_params; ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>