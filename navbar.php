<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark warna3">
    <div class="container">
        <!-- Logo atau Brand -->
        <a class="navbar-brand" href="index.php">Ncun's Fotografi</a>

        <!-- Tombol Toggle untuk Navbar Responsif -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navbar -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php') ? 'active text-white' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'produk.php') ? 'active text-white' : '' ?>" href="produk.php">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'tentang-kami.php') ? 'active text-white' : '' ?>" href="tentang-kami.php">Tentang Kami</a>
                </li>
            </ul>

            <!-- Menu Dropdown -->
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Hi, <?= htmlspecialchars($_SESSION['username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="user/profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="cart/cart.php">My Cart</a></li>
                            <li><a class="dropdown-item" href="my-order.php">My Orders</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="user/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white px-3 py-1 rounded-pill" href="user/login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
