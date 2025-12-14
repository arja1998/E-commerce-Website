<?php
require_once '../config/db.php';

$db = new Database();
$conn = $db->conn;


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header("Location: manage-products.php");
    exit;
}


$search = trim($_GET['search'] ?? '');
$min_price = trim($_GET['min_price'] ?? '');
$max_price = trim($_GET['max_price'] ?? '');
$category = trim($_GET['category'] ?? '');


$catStmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);


$query = "
  SELECT p.*, c.name AS category_name 
  FROM products p 
  LEFT JOIN categories c ON p.category_id = c.id
  WHERE 1=1
";

$params = [];

// Search filter
if (!empty($search)) {
    $query .= " AND (p.name LIKE :search OR p.description LIKE :search)";
    $params[':search'] = "%$search%";
}

// Category filter
if (!empty($category)) {
    $query .= " AND p.category_id = :category";
    $params[':category'] = $category;
}

// Price filter
if ($min_price !== '' && $max_price !== '') {
    $query .= " AND p.price BETWEEN :min_price AND :max_price";
    $params[':min_price'] = $min_price;
    $params[':max_price'] = $max_price;
}

// Execute query
$stmt = $conn->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include './layouts/admin-header.php'; ?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Manage Products</h3>
    <a href="add-product.php" class="btn btn-success"> Add Product</a>
  </div>

  <!-- 🔍 Search & Filter Section -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <form method="GET" class="form-row align-items-end">
        <div class="form-group col-md-3">
          <label>Search</label>
          <input type="text" name="search" class="form-control" 
                 value="<?= htmlspecialchars($search) ?>">
        </div>

        <div class="form-group col-md-2">
          <label>Min Price</label>
          <input type="number" step="0.01" name="min_price" class="form-control" value="<?= htmlspecialchars($min_price) ?>">
        </div>

        <div class="form-group col-md-2">
          <label>Max Price</label>
          <input type="number" step="0.01" name="max_price" class="form-control" value="<?= htmlspecialchars($max_price) ?>">
        </div>

        <div class="form-group col-md-3">
          <label>Category</label>
          <select name="category" class="form-control">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id']; ?>" <?= $category == $cat['id'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($cat['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group col-md-2">
          <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-search"></i> Filter
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- 📦 Products Table -->
  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($products) > 0): ?>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?= $p['id']; ?></td>
            <td>
              <?php if ($p['image_url']): ?>
                <img src="../uploads/<?= htmlspecialchars($p['image_url']); ?>" width="60">
              <?php else: ?>
                <small>No image</small>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($p['name']); ?></td>
            <td><?= htmlspecialchars($p['category_name'] ?? 'Uncategorized'); ?></td>
            <td>$<?= number_format($p['price'], 2); ?></td>
            <td><?= $p['stock_quantity']; ?></td>
            <td>
              <a href="edit-product.php?id=<?= $p['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
              <a href="manage-products.php?delete=<?= $p['id']; ?>" class="btn btn-sm btn-danger" 
                 onclick="return confirm('Delete this product?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" class="text-center text-muted py-3">No products found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include './layouts/admin-footer.php'; ?>
