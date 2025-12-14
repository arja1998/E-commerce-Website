<?php
require_once '../config/db.php';
include './layouts/admin-header.php';

$db = new Database();
$conn = $db->conn;

// ======= Fetch Dashboard Metrics =======

// Total Products
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();

// Total Users (excluding admins)
$totalUsers = $conn->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();

// Total Orders
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// Total Sales (sum of delivered orders)
$totalSales = $conn->query("SELECT IFNULL(SUM(total_price), 0) FROM orders WHERE status = 'delivered'")->fetchColumn();
?>

<div class="container-fluid">
  <h3 class="mb-4"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h3>

  <!-- Dashboard Cards -->
  <div class="row">
    <!-- Total Sales -->
    <div class="col-md-3 mb-4">
      <div class="card bg-success text-white shadow p-3">
        <div class="card-body">
          <h5><i class="fas fa-dollar-sign"></i> Total Sales</h5>
          <h3>$<?= number_format($totalSales, 2); ?></h3>
        </div>
      </div>
    </div>

    <!-- Total Orders -->
    <div class="col-md-3 mb-4">
      <div class="card bg-primary text-white shadow p-3">
        <div class="card-body">
          <h5><i class="fas fa-shopping-cart"></i> Orders</h5>
          <h3><?= $totalOrders; ?></h3>
        </div>
      </div>
    </div>

    <!-- Total Users -->
    <div class="col-md-3 mb-4">
      <div class="card bg-info text-white shadow p-3">
        <div class="card-body">
          <h5><i class="fas fa-users"></i> Customers</h5>
          <h3><?= $totalUsers; ?></h3>
        </div>
      </div>
    </div>

    <!-- Total Products -->
    <div class="col-md-3 mb-4">
      <div class="card bg-warning text-white shadow p-3">
        <div class="card-body">
          <h5><i class="fas fa-box"></i> Products</h5>
          <h3><?= $totalProducts; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Orders Table -->
  <div class="card shadow-sm mt-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
      <span><i class="fas fa-receipt"></i> Recent Orders</span>
      <a href="manage-orders.php" class="btn btn-sm btn-light">View All</a>
    </div>
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead class="thead-light">
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Created</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $stmt = $conn->query("
            SELECT o.*, u.name AS customer_name 
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT 5
          ");
          $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

          if ($orders):
            foreach ($orders as $o):
              
              $badge = [
                'pending' => 'warning',
                'shipped' => 'info',
                'delivered' => 'success',
                'cancelled' => 'danger'
              ][$o['status']] ?? 'secondary';
          ?>
              <tr>
                <td><?= $o['id']; ?></td>
                <td><?= htmlspecialchars($o['customer_name']); ?></td>
                <td>$<?= number_format($o['total_price'], 2); ?></td>
                <td><span class="badge badge-<?= $badge; ?>"><?= ucfirst($o['status']); ?></span></td>
                <td><?= date('M d, Y', strtotime($o['created_at'])); ?></td>
              </tr>
          <?php
            endforeach;
          else:
            echo "<tr><td colspan='5' class='text-center text-muted'>No orders found</td></tr>";
          endif;
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include './layouts/admin-footer.php'; ?>
