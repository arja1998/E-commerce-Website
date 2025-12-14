<?php
require_once './config/db.php';
$db = new Database();
$conn = $db->conn;

$token = $_GET['token'] ?? '';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = :token AND reset_expires > NOW()");
    $stmt->bindParam(':token', $token);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $stmt = $conn->prepare("UPDATE users SET password=:pass, reset_token=NULL, reset_expires=NULL WHERE id=:id");
        $stmt->execute([':pass'=>$password, ':id'=>$user['id']]);
        $message = "Password reset successful. <a href='login.php'>Login now</a>";
    } else {
        $message = "Invalid or expired reset link.";
    }
}

include './layouts/navbar.php';
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow-sm">
        <h4 class="text-center mb-4">Reset Password</h4>
        <?php if ($message): ?>
          <div class="alert alert-info text-center"><?= $message ?></div>
        <?php endif; ?>

        <?php if (!isset($_POST['password'])): ?>
        <form method="POST">
          <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
          <div class="form-group mb-3">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-success w-100">Reset Password</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include './layouts/footer.php'; ?>
