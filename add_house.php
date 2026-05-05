<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

// Protect this page: Kick out anyone who isn't logged in OR isn't an owner
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Grab text data and protect against SQL injection
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $rent_amount = $_POST['rent_amount'];
    $location = $conn->real_escape_string($_POST['location']);
    $rooms = $_POST['rooms'];
    $owner_id = $_SESSION['user_id']; // We get this from the logged-in session!

    // Handle the Image Upload
    $target_dir = "uploads/";
    
    // Create the uploads folder automatically if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true); 
    }

    $image_name = basename($_FILES["image"]["name"]);
    // Add a timestamp to the image name so files with the same name don't overwrite each other
    $unique_image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $image_name);
    $target_file = $target_dir . $unique_image_name;

    // Move the uploaded file from the temporary location to our uploads folder
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        
        // Insert the house details and the image file path into the database
        $sql = "INSERT INTO houses (owner_id, title, description, rent_amount, location, rooms, image_path) 
                VALUES ('$owner_id', '$title', '$description', '$rent_amount', '$location', '$rooms', '$target_file')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert alert-success'>House listed successfully! <a href='owner_dashboard.php' class='alert-link'>Return to Dashboard</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Database Error: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Sorry, there was an error uploading your image. Make sure the 'uploads' folder exists.</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow mt-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Add a New Rental House</h4>
                <a href="owner_dashboard.php" class="btn btn-light btn-sm">Back to Dashboard</a>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                
                <form action="add_house.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Property Title (e.g., Cozy 2BHK Apartment)</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location / Address</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rent_amount" class="form-label">Monthly Rent ($)</label>
                            <input type="number" step="0.01" class="form-control" name="rent_amount" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="rooms" class="form-label">Number of Rooms</label>
                            <input type="number" class="form-control" name="rooms" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">Property Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Post House Listing</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>