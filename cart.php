<?php
session_start();

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ✅ Initialize cart session if not exists
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

require_once './config/db.php';
$db = new Database();
$conn = $db->conn;

// ✅ Add product to cart
if (isset($_GET['add'])) {
    $product_id = (int) $_GET['add'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image_url'],
                'quantity' => 1
            ];
        }
    }

    header("Location: cart.php");
    exit;
}

// ✅ Remove item from cart
if (isset($_GET['remove'])) {
    $product_id = (int) $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// ✅ Update cart quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = (int) $qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

// ✅ Handle coupon
$discount = 0;
$couponMessage = "";

if (isset($_POST['apply_coupon'])) {
    $code = trim($_POST['coupon_code']);

    if (strcasecmp($code, "SAVE10") === 0) {
        $discount = 10; // 10% off
        $_SESSION['discount'] = $discount;
        $couponMessage = "🎉 Coupon applied! You got 10% off.";
    } else {
        unset($_SESSION['discount']);
        $couponMessage = "⚠️ Invalid coupon code.";
    }
}

// Load any previously applied discount
if (isset($_SESSION['discount'])) {
    $discount = $_SESSION['discount'];
}

// ✅ Calculate totals safely
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$discountAmount = ($subtotal * $discount) / 100;
$total = $subtotal - $discountAmount;

// Include layout files
include './layouts/header.php';
include './layouts/navbar.php';
?>

<div class="container my-5">
    <h3 class="mb-4"><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h3>

    <?php if (!empty($_SESSION['cart'])): ?>
        <form method="POST">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <tr>
                            <td><img src="./uploads/<?= htmlspecialchars($item['image']); ?>" width="70"></td>
                            <td><?= htmlspecialchars($item['name']); ?></td>
                            <td>$<?= number_format($item['price'], 2); ?></td>
                            <td style="width:100px;">
                                <input type="number" name="qty[<?= $item['id']; ?>]" value="<?= $item['quantity']; ?>" min="1" class="form-control text-center">
                            </td>
                            <td>$<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
                            <td>
                                <a href="cart.php?remove=<?= $item['id']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="row mt-4">
                <div class="col-md-6">
                    <h5>Coupon Code</h5>
                    <div class="input-group mb-3">
                        <input type="text" name="coupon_code" class="form-control" placeholder="Enter code (e.g. SAVE10)">
                        <div class="input-group-append">
                            <button type="submit" name="apply_coupon" class="btn btn-success">Apply</button>
                        </div>
                    </div>
                    <?php if ($couponMessage): ?>
                        <div class="alert <?= $discount ? 'alert-success' : 'alert-warning'; ?>"><?= $couponMessage; ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 text-right">
                    <h5>Cart Summary</h5>
                    <p>Subtotal: <strong>$<?= number_format($subtotal, 2); ?></strong></p>
                    <p>Discount: <strong><?= $discount; ?>%</strong></p>
                    <p>Total: <strong>$<?= number_format($total, 2); ?></strong></p>
                    <button type="submit" name="update_cart" class="btn btn-primary">Update Cart</button>
                    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-info text-center">
            🛒 Your cart is empty. <a href="product-list.php">Continue shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include './layouts/footer.php'; ?>
