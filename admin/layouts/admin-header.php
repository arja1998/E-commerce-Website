<?php


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - E-Store</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Open Sans', sans-serif;
    }
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      padding-top: 20px;
    }
    .sidebar a {
      color: #cfd8dc;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #495057;
      color: #fff;
    }
    .content {
      margin-left: 240px;
      padding: 30px;
    }
    .topbar {
      background: #fff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      padding: 10px 20px;
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .topbar h4 {
      margin: 0;
    }
    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        height: auto;
        width: 100%;
      }
      .content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center mb-4"><i class="fas fa-cog"></i> Admin Panel</h4>
  <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home mr-2"></i> Dashboard</a>
  <a href="manage-products.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage-products.php' ? 'active' : '' ?>"><i class="fas fa-box mr-2"></i> Products</a>
  <a href="add-product.php" class="<?= basename($_SERVER['PHP_SELF']) == 'add-product.php' ? 'active' : '' ?>"><i class="fas fa-plus mr-2"></i> Add Product</a>
  <a href="manage-categories.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage-categories.php' ? 'active' : '' ?>"><i class="fas fa-tags mr-2"></i> Categories</a>
  <a href="manage-users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage-users.php' ? 'active' : '' ?>"><i class="fas fa-users mr-2"></i> Users</a>
  <a href="manage-orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage-orders.php' ? 'active' : '' ?>">
  <i class="fas fa-receipt mr-2"></i> Manage Orders
</a>

  <a href="../logout.php"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
</div>

<!-- Main Content Area -->
 
<div class="content">
  <div class="topbar">
    <h4>Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></h4>
    <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
