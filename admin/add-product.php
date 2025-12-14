<?php
require_once '../config/db.php';
include './layouts/admin-header.php';

$db = new Database();
$conn = $db->conn;

// Fetch categories
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $cat = $_POST['category'];

    if ($name && $price && $stock) {
        // Insert main product record
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock_quantity, category_id) 
                                VALUES (:name, :desc, :price, :stock, :cat)");
        $stmt->execute([
            ':name' => $name,
            ':desc' => $desc,
            ':price' => $price,
            ':stock' => $stock,
            ':cat' => $cat ?: NULL
        ]);

        $product_id = $conn->lastInsertId();

        // Handle multiple images
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = "../";
            foreach ($_FILES['images']['name'] as $key => $imageName) {
                $tmpName = $_FILES['images']['tmp_name'][$key];
                $fileName = time() . '_' . basename($imageName);
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($tmpName, $targetPath)) {
                    // Store image reference in DB
                    $imgStmt = $conn->prepare("INSERT INTO product_images (product_id, image_url) VALUES (:pid, :img)");
                    $imgStmt->execute([':pid' => $product_id, ':img' => $fileName]);
                }
            }
        }

        $success = "Product added successfully!";
    } else {
        $error = "Please fill all required fields.";
    }
}
?>

<div class="card shadow-sm p-4">
  <h4 class="mb-4"><i class="fas fa-plus-circle"></i> Add New Product</h4>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success; ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error; ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label>Product Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="form-row">
      <div class="form-group col-md-4">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>
      <div class="form-group col-md-4">
        <label>Stock Quantity</label>
        <input type="number" name="stock_quantity" class="form-control" required>
      </div>
      <div class="form-group col-md-4">
        <label>Category</label>
        <select name="category" class="form-control">
          <option value="">Select Category</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label>Upload Product Images (You can select multiple)</label>
      <input type="file" name="images[]" multiple class="form-control-file" accept="image/*">
      <small class="text-muted">You can upload multiple images (JPG, PNG, WEBP)</small>
    </div>

    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save"></i> Save Product</button>
  </form>
</div>

<?php include './layouts/admin-footer.php'; ?>
