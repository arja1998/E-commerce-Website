<?php
session_start();
session_unset();
session_destroy();

// ✅ Delete remember-me cookie
setcookie('remember_user', '', time() - 3600, "/");

header("Location: login.php");
exit;
?>
