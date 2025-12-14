<?php
session_start();
require_once './config/db.php';
include './layouts/header.php';
include './layouts/navbar.php';


if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$db = new Database();
$conn = $db->conn;


if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        $_SESSION['wishlist'][$product_id] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image_url']
        ];
    }

    header("Location: wishlist.php");
    exit;
}


if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['wishlist'][$product_id]);
    header("Location: wishlist.php");
    exit;
}
?>


<div class="breadcrumb-wrap">
    <div class="container-fluid">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="product-list.php">Products</a></li>
            <li class="breadcrumb-item active">Wishlist</li>
        </ul>
    </div>
</div>



<div class="wishlist-page">
    <div class="container-fluid">
        <div class="wishlist-page-inner">
            <div class="row">
                <div class="col-md-12">
                    <?php if (!empty($_SESSION['wishlist'])): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Add to Cart</th>
                                        <th>Remove</th>
                                    </tr>
                                </thead>
                                <tbody class="align-middle">
                                    <?php foreach ($_SESSION['wishlist'] as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="img d-flex align-items-center">
                                                    <a href="product-detail.php?id=<?= $item['id']; ?>">
                                                        <img src="./uploads/<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>" width="80" class="mr-2">
                                                    </a>
                                                    <p class="mb-0"><?= htmlspecialchars($item['name']); ?></p>
                                                </div>
                                            </td>
                                            <td>$<?= number_format($item['price'], 2); ?></td>
                                            <td>
                                                <a href="cart.php?add=<?= $item['id']; ?>" class="btn btn-sm btn-success">
                                                    <i class="fa fa-shopping-cart"></i> Add to Cart
                                                </a>
                                            </td>
                                            <td>
                                                <a href="wishlist.php?remove=<?= $item['id']; ?>" class="btn btn-sm btn-danger">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center my-5">
                            💔 Your wishlist is empty. <a href="product-list.php">Browse products</a> to add some!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include './layouts/footer.php'; ?>
