<?php
// Include database connection and header
require_once 'includes/db_connect.php';
include 'includes/header.php';

$message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Grab data from the form and protect against SQL injection
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $role = $_POST['role']; // Will be either 'user' or 'owner'
    
    // Hash the password for security
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Determine which database table to use based on the selected role
    $table = ($role === 'owner') ? 'owners' : 'users';

    // Check if the email is already registered in that table
    $check_query = "SELECT email FROM $table WHERE email = '$email'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        $message = "<div class='alert alert-danger'>This email is already registered! Please login.</div>";
    } else {
        // Insert the new account into the database
        $insert_query = "INSERT INTO $table (full_name, email, password, phone) 
                         VALUES ('$full_name', '$email', '$password', '$phone')";
        
        if ($conn->query($insert_query) === TRUE) {
            $message = "<div class='alert alert-success'>Registration successful! You can now <a href='login.php'>Login</a>.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mt-4">
            <div class="card-header bg-primary text-white text-center">
                <h4>Create an Account</h4>
            </div>
            <div class="card-body">
                <?php echo $message; ?>

                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label">I am a...</label>
                        <select class="form-select" name="role" required>
                            <option value="user">Tenant (Looking for a house)</option>
                            <option value="owner">House Owner (Listing a house)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>