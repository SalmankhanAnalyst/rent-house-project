<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

// Protect this page: Must be logged in AND be an owner
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$message = "";
$owner_id = $_SESSION['user_id'];

// Check if an ID was provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Error: House ID missing.</div></div>");
}

$house_id = intval($_GET['id']);

// ==========================================
// 1. HANDLE FORM SUBMISSION (UPDATE THE DB)
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $rent_amount = $_POST['rent_amount'];
    $location = $conn->real_escape_string($_POST['location']);
    $rooms = $_POST['rooms'];
    $status = $_POST['status']; // 'available' or 'rented'

    // Did the owner upload a NEW image?
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "uploads/";
        $image_name = basename($_FILES["image"]["name"]);
        $unique_image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $image_name);
        $target_file = $target_dir . $unique_image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Update query WITH the new image path
            $sql = "UPDATE houses SET title='$title', description='$description', rent_amount='$rent_amount', location='$location', rooms='$rooms', status='$status', image_path='$target_file' WHERE house_id=$house_id AND owner_id=$owner_id";
        } else {
            $message = "<div class='alert alert-danger'>Failed to upload the new image.</div>";
        }
    } else {
        // Update query WITHOUT changing the image path
        $sql = "UPDATE houses SET title='$title', description='$description', rent_amount='$rent_amount', location='$location', rooms='$rooms', status='$status' WHERE house_id=$house_id AND owner_id=$owner_id";
    }

    // Execute the update
    if (isset($sql) && $conn->query($sql) === TRUE) {
        $message = "<div class='alert alert-success'>House details updated successfully! <a href='owner_dashboard.php' class='alert-link'>Return to Dashboard</a></div>";
    } elseif (isset($sql)) {
        $message = "<div class='alert alert-danger'>Database Error: " . $conn->error . "</div>";
    }
}

// ==========================================
// 2. FETCH CURRENT DATA TO PRE-FILL THE FORM
// ==========================================
$sql = "SELECT * FROM houses WHERE house_id = $house_id AND owner_id = $owner_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("<div class='container mt-5'><div class='alert alert-danger'>Error: House not found or you do not have permission to edit it.</div></div>");
}

$house = $result->fetch_assoc();

// Get the safe image path so we can show them their current photo
$filename = basename($house['image_path']); 
$safe_image_path = "uploads/" . $filename; 
?>

<div class="row justify-content-center mb-5">
    <div class="col-md-8">
        <div class="card shadow mt-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Edit Property Details</h4>
                <a href="owner_dashboard.php" class="btn btn-light btn-sm">Back to Dashboard</a>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                
                <form action="edit_house.php?id=<?php echo $house_id; ?>" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold text-primary">Property Status</label>
                        <select class="form-select border-primary" name="status" required>
                            <option value="available" <?php echo ($house['status'] == 'available') ? 'selected' : ''; ?>>Available</option>
                            <option value="rented" <?php echo ($house['status'] == 'rented') ? 'selected' : ''; ?>>Rented (Hide from homepage)</option>
                        </select>
                    </div>
                    
                    <hr>

                    <div class="mb-3">
                        <label for="title" class="form-label">Property Title</label>
                        <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($house['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location / Address</label>
                        <input type="text" class="form-control" name="location" value="<?php echo htmlspecialchars($house['location']); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rent_amount" class="form-label">Monthly Rent ($)</label>
                            <input type="number" step="0.01" class="form-control" name="rent_amount" value="<?php echo $house['rent_amount']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="rooms" class="form-label">Number of Rooms</label>
                            <input type="number" class="form-control" name="rooms" value="<?php echo $house['rooms']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($house['description']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Current Property Image</label><br>
                        <img src="<?php echo htmlspecialchars($safe_image_path); ?>" class="img-thumbnail mb-2" style="height: 100px;">
                        
                        <label for="image" class="form-label d-block">Upload New Image (Leave blank to keep current image)</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>