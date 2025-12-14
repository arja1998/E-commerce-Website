<?php
session_start();
require_once './config/db.php';
include './layouts/header.php';
include './layouts/navbar.php';

$db = new Database();
$conn = $db->conn;


$catStmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);


$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

$query = "SELECT p.*, c.name AS category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";

$params = [];

if (!empty($category)) {
    $query .= " AND p.category_id = :category";
    $params[':category'] = $category;
}

if (!empty($search)) {
    $query .= " AND p.name LIKE :search";
    $params[':search'] = "%$search%";
}

$stmt = $conn->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-th-list"></i> Product List</h3>
    </div>

   
    <form method="GET" class="row mb-4">
        <div class="col-md-4 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Search products..."
                   value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4 mb-2">
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id']; ?>" <?= $category == $cat['id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 mb-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search"></i> Filter
            </button>
        </div>
    </form>

    
    <div class="row">
        <?php if ($products): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="./uploads/<?= htmlspecialchars($product['image_url']); ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($product['name']); ?>" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="card-title"><?= htmlspecialchars($product['name']); ?></h6>
                                <p class="text-muted mb-1"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></p>
                                <p class="font-weight-bold text-dark">$<?= number_format($product['price'], 2); ?></p>
                            </div>

                            <div class="mt-2">
                                <a href="product-detail.php?id=<?= $product['id']; ?>" 
                                   class="btn btn-sm btn-info w-100 mb-2">
                                    <i class="fas fa-info-circle"></i> More Details
                                </a>
                                <a href="cart.php?add=<?= $product['id']; ?>" 
                                   class="btn btn-sm btn-outline-primary w-100">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <div class="alert alert-info">No products found.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include './layouts/footer.php'; ?>
