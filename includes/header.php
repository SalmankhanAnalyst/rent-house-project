<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Rent House Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/rent_house_system/index.php">RentHouse</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="/rent_house_system/index.php">Home</a>
        </li>
        
        <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <li class="nav-item">
                <span class="nav-link text-warning">Hello, <?php echo $_SESSION['name']; ?></span>
            </li>
            
            <?php if($_SESSION['role'] === 'owner'): ?>
                <li class="nav-item"><a class="nav-link" href="/rent_house_system/owner_dashboard.php">My Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-info" href="/rent_house_system/owner_inbox.php"><i class="bi bi-envelope-fill"></i> Inbox</a></li>
            <?php elseif($_SESSION['role'] === 'user'): ?>
                <li class="nav-item"><a class="nav-link" href="/rent_house_system/my_favorites.php"><i class="bi bi-heart-fill text-danger"></i> Saved</a></li>
            <?php endif; ?>
            
            <li class="nav-item">
                <a class="nav-link text-danger" href="/rent_house_system/logout.php">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
            <a class="nav-link" href="/rent_house_system/login.php">Login</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="/rent_house_system/register.php">Register</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">