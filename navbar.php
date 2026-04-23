<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = strtolower(str_replace(' ', '_', $_SESSION['role'] ?? ''));
?>

<header class="urent-header">
    <nav class="navbar section-content">

        <a href="<?php
            echo ($role === 'admin') ? 'userdashboard.php' :
                 (($role === 'green_verifier') ? 'gv-home.php' : 'userdashboard.php');
        ?>" class="nav-logo">
            <img src="urent.png" alt="U-Rent logo" class="logo-img">
            <h2 class="logo-text">U-Rent</h2>
        </a>

        <ul class="nav-menu">
            <button id="menu-close-button" class="menu-close" aria-label="Close menu">
                &times;
            </button>

            <?php if ($role === 'user'): ?>
                <li><a href="userdashboard.php" class="nav-link">Home</a></li>
                <li><a href="itemPage.php" class="nav-link">Item</a></li>
                <li><a href="user-history1.php" class="nav-link">History</a></li>
                <li><a href="rewardPage.php" class="nav-link">Reward</a></li>
                <li><a href="GreenCommunityPage.php" class="nav-link">Green Community</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>

            <?php elseif ($role === 'admin'): ?>
                <li><a href="admin_dashboard.php" class="nav-link">Home</a></li>
                <li><a href="ManageUsers.php" class="nav-link">Users</a></li>
                <li><a href="manage_items.php" class="nav-link">Items</a></li>
                <li><a href="create_challenge.php" class="nav-link">Challenges</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>

            <?php elseif ($role === 'green_verifier'): ?>
                <li><a href="gv-home.php" class="nav-link">Home</a></li>
                <li><a href="gv-donation.php" class="nav-link">Donation</a></li>
                <li><a href="gv-repair.php" class="nav-link">Repair Zone</a></li>
                <li><a href="gv-tree.php" class="nav-link">Tree Status</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
            <?php endif; ?>

        </ul>

        <button id="menu-open-button" class="menu-icon" aria-label="Open menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
    </nav>
</header>

<link rel="stylesheet" href="navbar.css">
<script src="navbar.js"></script>
