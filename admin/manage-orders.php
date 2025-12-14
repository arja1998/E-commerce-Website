<?php
require_once '../config/db.php';
include './layouts/admin-header.php';

$db = new Database();
$conn = $db->conn;

// ✅ Update Order Status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $new_status, ':id' => $order_id]);

    $_SESSION['message'] = " Order #$order_id status updated to '$new_status'.";
    header("Location: manage-orders.php");
    exit;
}

// ✅ Cancel Order
if (isset($_GET['cancel'])) {
    $order_id = $_GET['cancel'];
    $stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = :id");
    $stmt->execute([':id' => $order_id]);

    $_SESSION['message'] = " Order #$order_id has been cancelled.";
    header("Location: manage-orders.php");
    exit;
}

// ✅ Fetch All Orders with User Info
$stmt = $conn->query("
    SELECT o.*, u.name AS customer_name, u.email 
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-receipt"></i> Manage Orders</h3>
  </div>

  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success">
      <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Total Price ($)</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($orders): ?>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td><?= $o['id']; ?></td>
                <td><?= htmlspecialchars($o['customer_name']); ?></td>
                <td><?= htmlspecialchars($o['email']); ?></td>
                <td>$<?= number_format($o['total_price'], 2); ?></td>
                <td>
                  <form method="POST" class="d-flex align-items-center">
                    <input type="hidden" name="order_id" value="<?= $o['id']; ?>">
                    <select name="status" class="form-control form-control-sm mr-2" style="width:130px;">
                      <option value="pending"   <?= $o['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                      <option value="shipped"   <?= $o['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                      <option value="delivered" <?= $o['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                      <option value="cancelled" <?= $o['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                  </form>
                </td>
                <td><?= date('M d, Y', strtotime($o['created_at'])); ?></td>
                <td>
                  <?php if ($o['status'] !== 'cancelled' && $o['status'] !== 'delivered'): ?>
                    <a href="manage-orders.php?cancel=<?= $o['id']; ?>" 
                       onclick="return confirm('Cancel this order?');"
                       class="btn btn-sm btn-danger">
                       <i class="fas fa-times"></i> Cancel
                    </a>
                  <?php else: ?>
                    <span class="badge badge-secondary">No Action</span>
                  <?php endif; ?>
                </td>
              </tr>

              <!-- Order items (collapsible row) -->
              <tr class="bg-light">
                <td colspan="7">
                  <strong>Items:</strong><br>
                  <?php
                    $itemsStmt = $conn->prepare("
                      SELECT oi.*, p.name AS product_name
                      FROM order_items oi
                      LEFT JOIN products p ON oi.product_id = p.id
                      WHERE oi.order_id = :oid
                    ");
                    $itemsStmt->execute([':oid' => $o['id']]);
                    $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($items):
                  ?>
                    <table class="table table-sm table-bordered mt-2">
                      <thead class="thead-light">
                        <tr>
                          <th>Product</th>
                          <th>Quantity</th>
                          <th>Price ($)</th>
                          <th>Subtotal ($)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($items as $item): ?>
                          <tr>
                            <td><?= htmlspecialchars($item['product_name']); ?></td>
                            <td><?= $item['quantity']; ?></td>
                            <td><?= number_format($item['price'], 2); ?></td>
                            <td><?= number_format($item['quantity'] * $item['price'], 2); ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  <?php else: ?>
                    <p class="text-muted mb-0">No items found for this order.</p>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-3">No orders found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include './layouts/admin-footer.php'; ?>
