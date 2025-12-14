<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="nav">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-md bg-dark navbar-dark">
            <a href="#" class="navbar-brand">MENU</a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav mr-auto">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="product-list.php" class="nav-item nav-link">Products</a>
                    <a href="product-detail.php" class="nav-item nav-link">Product Detail</a>
                    <a href="cart.php" class="nav-item nav-link">Cart</a>
                    <a href="checkout.php" class="nav-item nav-link">Checkout</a>
                    <a href="my-account.php" class="nav-item nav-link">My Account</a>

                    <!-- Show Login only when NOT logged in -->
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="login.php" class="nav-item nav-link">Login</a>
                    <?php endif; ?>

                    <!-- Show Logout only when logged in -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="nav-item nav-link ">Logout</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</div>

             
        
        
        <div class="bottom-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="logo">
                            <a href="index.html">
                                <img src="img/logo.png" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="search">
                            <input type="text" placeholder="Search">
                            <button><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="user">
                            <a href="wishlist.html" class="btn wishlist">
                                <i class="fa fa-heart"></i>
                                <span>(0)</span>
                            </a>
                            <a href="cart.html" class="btn cart">
                                <i class="fa fa-shopping-cart"></i>
                                <span>(0)</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- navBar End -->     