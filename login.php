<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

// If user is already logged in, redirect them away from the login page
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['role'] === 'owner') {
        header("Location: owner_dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role']; // 'user' (Tenant) or 'owner'
    
    // Determine which table and ID column to look at
    $table = ($role === 'owner') ? 'owners' : 'users';
    $id_column = ($role === 'owner') ? 'owner_id' : 'user_id';
    
    // Find the user by email
    $sql = "SELECT * FROM $table WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify the hashed password
        if (password_verify($password, $row['password'])) {
            // Set session variables
            $_SESSION['logged_in'] = true;
            $_SESSION['role'] = $role;
            $_SESSION['user_id'] = $row[$id_column];
            $_SESSION['name'] = $row['full_name'];
            
            // Redirect based on their role
            if ($role === 'owner') {
                header("Location: owner_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "<div class='alert alert-danger'>Incorrect password. Please try again.</div>";
        }
    } else {
        $error = "<div class='alert alert-danger'>No account found with that email.</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow mt-5">
            <div class="card-header bg-success text-white text-center">
                <h4>Welcome Back!</h4>
            </div>
            <div class="card-body">
                <?php echo $error; ?>
                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label">Log in as a...</label>
                        <select class="form-select" name="role" required>
                            <option value="user">Tenant</option>
                            <option value="owner">House Owner</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>