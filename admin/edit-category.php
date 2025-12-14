<?php
require_once '../config/db.php';
include './layouts/admin-header.php';

$db = new Database();
$conn = $db->conn;
$id = $_GET['id'] ?? null;

if (!$id) {
  header("Location: manage-categories.php");
  exit;
}


$stmt = $conn->prepare("SELECT * FROM categories WHERE id = :id");
$stmt->execute([':id' => $id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);


$categories = $conn->prepare("SELECT * FROM categories WHERE id != :id ORDER BY name");
$categories->execute([':id' => $id]);
$allCategories = $categories->fetchAll(PDO::FETCH_ASSOC);


if (isset($_POST['update_category'])) {
  $name = $_POST['name'];
  $parent = !empty($_POST['parent_id']) ? $_POST['parent_id'] : NULL;

  $update = $conn->prepare("UPDATE categories SET name = :name, parent_id = :parent WHERE id = :id");
  $update->execute([':name' => $name, ':parent' => $parent, ':id' => $id]);

  $_SESSION['message'] = "✅ Category updated successfully!";
  header("Location: manage-categories.php");
  exit;
}
?>

<div class="container my-5">
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      <i class="fas fa-edit"></i> Edit Category
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="form-group">
          <label>Category Name</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']); ?>" required>
        </div>

        <div class="form-group">
          <label>Parent Category</label>
          <select name="parent_id" class="form-control">
            <option value="">None</option>
            <?php foreach ($allCategories as $cat): ?>
              <option value="<?= $cat['id']; ?>" <?= $cat['id'] == $category['parent_id'] ? 'selected' : ''; ?>>
                <?= htmlspecialchars($cat['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" name="update_category" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
      </form>
    </div>
  </div>
</div>

<?php include './layouts/admin-footer.php'; ?>
