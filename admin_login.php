<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Set Admin Sessions
            $_SESSION['logged_in'] = true;
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $row['username'];
            
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "<div class='alert alert-danger'>Incorrect password.</div>";
        }
    } else {
        $error = "<div class='alert alert-danger'>Admin not found.</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow mt-5">
            <div class="card-header bg-dark text-white text-center">
                <h4>Admin Access Portal</h4>
            </div>
            <div class="card-body">
                <?php echo $error; ?>
                <form action="admin_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Admin Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Log In</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>