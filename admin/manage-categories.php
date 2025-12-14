<?php
require_once '../config/db.php';
include './layouts/admin-header.php';

$db = new Database();
$conn = $db->conn;


if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $parent = !empty($_POST['parent_id']) ? $_POST['parent_id'] : NULL;

    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO categories (name, parent_id) VALUES (:name, :parent_id)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':parent_id', $parent);
        $stmt->execute();
        $_SESSION['message'] = "✅ Category added successfully!";
        header("Location: manage-categories.php");
        exit;
    } else {
        $error = "⚠️ Category name cannot be empty.";
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $_SESSION['message'] = "🗑️ Category deleted successfully!";
    header("Location: manage-categories.php");
    exit;
}


$stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


function getParentName($categories, $pid) {
    foreach ($categories as $cat) {
        if ($cat['id'] == $pid) return $cat['name'];
    }
    return '—';
}
?>

<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-tags"></i> Manage Categories</h3>
  </div>

 
  <?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
  <?php elseif (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error; ?></div>
  <?php endif; ?>

  
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-dark text-white">
      <i class="fas fa-plus"></i> Add New Category / Subcategory
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter category name" required>
          </div>
          <div class="form-group col-md-6">
            <label>Parent Category (optional)</label>
            <select name="parent_id" class="form-control">
              <option value="">None (Main Category)</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <button type="submit" name="add_category" class="btn btn-primary">
          <i class="fas fa-save"></i> Save
        </button>
      </form>
    </div>
  </div>

  <!-- Categories Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      <i class="fas fa-list"></i> All Categories
    </div>
    <div class="card-body p-0">
      <table class="table table-bordered table-striped mb-0">
        <thead class="thead-light">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Parent Category</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($categories): ?>
            <?php foreach ($categories as $cat): ?>
              <tr>
                <td><?= $cat['id']; ?></td>
                <td><?= htmlspecialchars($cat['name']); ?></td>
                <td><?= htmlspecialchars(getParentName($categories, $cat['parent_id'])); ?></td>
                <td>
                  <a href="edit-category.php?id=<?= $cat['id']; ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <a href="manage-categories.php?delete=<?= $cat['id']; ?>"
                     onclick="return confirm('Delete this category? This will also remove its subcategories.');"
                     class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted">No categories found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include './layouts/admin-footer.php'; ?>
