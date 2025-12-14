<?php
session_start();
require_once './config/db.php';
include './layouts/header.php';
include './layouts/navbar.php';

$db = new Database();
$conn = $db->conn;


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container my-5'><div class='alert alert-danger text-center'>Invalid Product ID.</div></div>";
    include './layouts/footer.php';
    exit;
}

$product_id = $_GET['id'];


$stmt = $conn->prepare("
    SELECT p.*, c.name AS category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = :id
");
$stmt->execute([':id' => $product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='container my-5'><div class='alert alert-warning text-center'>Product not found.</div></div>";
    include './layouts/footer.php';
    exit;
}
?>

<div class="container my-5">
    <div class="row">
       
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm">
                <img src="./uploads/<?= htmlspecialchars($product['image_url']); ?>" 
                     class="card-img-top" 
                     alt="<?= htmlspecialchars($product['name']); ?>" 
                     style="height: 350px; object-fit: cover;">
            </div>
        </div>

        <div class="col-md-7">
            <h3><?= htmlspecialchars($product['name']); ?></h3>
            <p class="text-muted mb-1">Category: 
                <span class="badge badge-secondary"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
            </p>

            <h4 class="text-success mt-3">$<?= number_format($product['price'], 2); ?></h4>
            <p class="mt-3"><?= nl2br(htmlspecialchars($product['description'])); ?></p>

            <?php if ($product['stock_quantity'] > 0): ?>
                <p class="text-success"><i class="fas fa-check-circle"></i> In Stock (<?= $product['stock_quantity']; ?> available)</p>
                <a href="cart.php?add=<?= $product['id']; ?>" class="btn btn-primary btn-lg mt-2">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </a>
            <?php else: ?>
                <p class="text-danger"><i class="fas fa-times-circle"></i> Out of Stock</p>
            <?php endif; ?>

            <a href="product-list.php" class="btn btn-outline-secondary btn-lg mt-2 ml-2">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>
</div>

<?php include './layouts/footer.php'; ?>
