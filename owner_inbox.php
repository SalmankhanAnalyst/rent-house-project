<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

// Protect page: Must be logged in as Owner
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];
?>

<div class="row mb-4">
    <div class="col-12 py-4 bg-white rounded shadow-sm d-flex justify-content-between align-items-center">
        <h2 class="text-primary mb-0"><i class="bi bi-envelope-paper-fill"></i> My Inbox</h2>
        <a href="owner_dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <?php
        // Fetch all inquiries sent to this specific owner, along with tenant details and house title
        $sql = "SELECT inquiries.*, users.full_name AS tenant_name, users.email AS tenant_email, users.phone AS tenant_phone, houses.title AS house_title 
                FROM inquiries 
                JOIN users ON inquiries.user_id = users.user_id 
                JOIN houses ON inquiries.house_id = houses.house_id 
                WHERE inquiries.owner_id = $owner_id 
                ORDER BY inquiries.created_at DESC";
                
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="card shadow-sm mb-3 border-start border-primary border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title text-dark mb-0">
                                <i class="bi bi-person-circle text-secondary"></i> <?php echo htmlspecialchars($row['tenant_name']); ?>
                            </h5>
                            <small class="text-muted"><i class="bi bi-clock"></i> <?php echo date('M j, Y - g:i A', strtotime($row['created_at'])); ?></small>
                        </div>
                        
                        <h6 class="text-success mb-3"><i class="bi bi-house-door"></i> Regarding: <strong><?php echo htmlspecialchars($row['house_title']); ?></strong></h6>
                        
                        <div class="bg-light p-3 rounded mb-3 border">
                            <p class="mb-0 fst-italic">"<?php echo nl2br(htmlspecialchars($row['message'])); ?>"</p>
                        </div>
                        
                        <div class="text-muted small">
                            <strong>Reply Contact Info:</strong><br>
                            <i class="bi bi-envelope"></i> <a href="mailto:<?php echo htmlspecialchars($row['tenant_email']); ?>"><?php echo htmlspecialchars($row['tenant_email']); ?></a> | 
                            <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($row['tenant_phone']); ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='alert alert-info text-center p-4'><i class='bi bi-inbox fs-2 d-block mb-2'></i> You have no messages from tenants yet.</div>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>