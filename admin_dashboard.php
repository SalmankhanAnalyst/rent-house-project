<?php
require_once 'includes/db_connect.php';
include 'includes/header.php';

// Protect this page
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$total_users = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$total_owners = $conn->query("SELECT COUNT(*) AS count FROM owners")->fetch_assoc()['count'];
$total_houses = $conn->query("SELECT COUNT(*) AS count FROM houses")->fetch_assoc()['count'];
?>

<div class="row mt-4 mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2 class="text-dark"><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
        <a href="logout.php" class="btn btn-danger">Logout Admin</a>
    </div>
</div>

<div class="row text-center mb-5">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <h1 class="display-4 fw-bold"><?php echo $total_houses; ?></h1>
                <h5 class="card-title">Total Houses</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">
                <h1 class="display-4 fw-bold"><?php echo $total_owners; ?></h1>
                <h5 class="card-title">Registered Owners</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3 shadow">
            <div class="card-body">
                <h1 class="display-4 fw-bold"><?php echo $total_users; ?></h1>
                <h5 class="card-title">Registered Tenants</h5>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-3">Manage House Listings</h4>
<div class="table-responsive mb-5 shadow-sm">
    <table class="table table-bordered table-hover align-middle bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Owner Name</th>
                <th>Rent</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $houses_sql = "SELECT houses.*, owners.full_name AS owner_name FROM houses JOIN owners ON houses.owner_id = owners.owner_id ORDER BY houses.created_at DESC";
            $houses_result = $conn->query($houses_sql);
            if ($houses_result->num_rows > 0) {
                while ($h = $houses_result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$h['house_id']}</td>
                        <td>" . htmlspecialchars($h['title']) . "</td>
                        <td>" . htmlspecialchars($h['owner_name']) . "</td>
                        <td>$" . number_format($h['rent_amount'], 2) . "</td>
                        <td><span class='badge bg-secondary'>" . ucfirst($h['status']) . "</span></td>
                        <td>
                            <a href='admin_delete.php?type=house&id={$h['house_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this house?\");'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No houses found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-6 mb-5">
        <h4 class="mb-3">Manage Owners</h4>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-hover align-middle bg-white">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $owners_sql = "SELECT * FROM owners ORDER BY created_at DESC";
                    $owners_result = $conn->query($owners_sql);
                    if ($owners_result->num_rows > 0) {
                        while ($o = $owners_result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$o['owner_id']}</td>
                                <td>" . htmlspecialchars($o['full_name']) . "</td>
                                <td>" . htmlspecialchars($o['email']) . "</td>
                                <td>
                                    <a href='admin_delete.php?type=owner&id={$o['owner_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete owner? This also deletes all their houses!\");'>Delete</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>No owners found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6 mb-5">
        <h4 class="mb-3">Manage Tenants</h4>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-hover align-middle bg-white">
                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users_sql = "SELECT * FROM users ORDER BY created_at DESC";
                    $users_result = $conn->query($users_sql);
                    if ($users_result->num_rows > 0) {
                        while ($u = $users_result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$u['user_id']}</td>
                                <td>" . htmlspecialchars($u['full_name']) . "</td>
                                <td>" . htmlspecialchars($u['email']) . "</td>
                                <td>
                                    <a href='admin_delete.php?type=user&id={$u['user_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this tenant?\");'>Delete</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center'>No tenants found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>