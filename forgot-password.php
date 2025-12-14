<?php
require_once './config/db.php';
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$db = new Database();
$conn = $db->conn;

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $token = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $conn->prepare("UPDATE users SET reset_token=:token, reset_expires=:exp WHERE email=:email");
        $stmt->execute([
            ':token' => $token,
            ':exp'   => $expires,
            ':email' => $email
        ]);

        $resetLink = "http://localhost/ecommerce-website/reset-password.php?token=$token";

        // ✉️ Send email using Gmail SMTP
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'yourgmail@gmail.com'; // 🔹 your Gmail
            $mail->Password   = 'your-app-password';   // 🔹 App Password (not your normal Gmail password)
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('yourgmail@gmail.com', 'E-Store Support');
            $mail->addAddress($email, $user['name']);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Reset Your Password';
            $mail->Body    = "
                <p>Hi <b>{$user['name']}</b>,</p>
                <p>Click the link below to reset your password:</p>
                <p><a href='$resetLink'>$resetLink</a></p>
                <p>This link will expire in 1 hour.</p>
                <p>– E-Store Team</p>
            ";

            $mail->send();
            $message = "✅ Password reset link sent to your email.";
        } catch (Exception $e) {
            $message = "❌ Message could not be sent. Error: {$mail->ErrorInfo}";
        }
    } else {
        $message = "⚠️ No account found with that email.";
    }
}

include './layouts/header.php';
include './layouts/navbar.php';
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow-sm">
        <h4 class="text-center mb-4">Forgot Password</h4>

        <?php if ($message): ?>
          <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group mb-3">
            <label>Enter your registered email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include './layouts/footer.php'; ?>
