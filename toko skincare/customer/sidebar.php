<?php
// Ambil page dari URL untuk active state
$current_page = $_GET['page'] ?? 'profile';
?>

<!-- My Profile Section -->
<div class="sidebar-section">
    <h6 class="sidebar-title">My Profile</h6>
    <ul class="sidebar-menu">
        <li>
            <a href="account.php?page=profile" class="<?= $current_page === 'profile' ? 'active' : '' ?>">
                <span>📋</span> Profile Detail
            </a>
        </li>
        <li>
            <a href="account.php?page=beauty" class="<?= $current_page === 'beauty' ? 'active' : '' ?>">
                <span>💄</span> Beauty Profile
            </a>
        </li>
        <li>
            <a href="account.php?page=member" class="<?= $current_page === 'member' ? 'active' : '' ?>">
                <span>⭐</span> Get Member
            </a>
        </li>
        <li>
            <a href="account.php?page=preferences" class="<?= $current_page === 'preferences' ? 'active' : '' ?>">
                <span>⚙️</span> Preferences
            </a>
        </li>
    </ul>
</div>

<!-- My Shopping Section -->
<div class="sidebar-section">
    <h6 class="sidebar-title">My Shopping</h6>
    <ul class="sidebar-menu">
        <li>
            <a href="account.php?page=orders" class="<?= $current_page === 'orders' ? 'active' : '' ?>">
                <span>📦</span> My Orders
            </a>
        </li>
        <li>
            <a href="account.php?page=shipping" class="<?= $current_page === 'shipping' ? 'active' : '' ?>">
                <span>🚚</span> Shipping Address
            </a>
        </li>
        <li>
            <a href="account.php?page=wishlist" class="<?= $current_page === 'wishlist' ? 'active' : '' ?>">
                <span>❤️</span> Wishlist
            </a>
        </li>
    </ul>
</div>

<!-- Edit Profile & Logout -->
<div class="sidebar-section">
    <ul class="sidebar-menu">
        <li>
            <a href="account.php?page=edit" class="<?= $current_page === 'edit' ? 'active' : '' ?>">
                <span>✏️</span> Edit Profile
            </a>
        </li>
    </ul>
</div>

<div class="logout-btn">
    <a href="<?= BASE_URL ?>logout.php" onclick="return confirm('Yakin ingin keluar?')">
        <span>🚪</span> Logout
    </a>
</div>

<style>
/* Sidebar Section Styling */
.sidebar-section {
    margin-bottom: 25px;
}

.sidebar-title {
    font-size: 12px;
    font-weight: 600;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
    padding-left: 15px;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin-bottom: 5px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: #666;
    text-decoration: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.sidebar-menu a:hover {
    background: #f8f9fa;
    color: #e91e63;
    transform: translateX(3px);
}

.sidebar-menu a.active {
    background: linear-gradient(135deg, #e91e63 0%, #f06292 100%);
    color: #fff;
}

.sidebar-menu a span {
    margin-right: 12px;
    font-size: 16px;
    min-width: 20px;
    text-align: center;
}

.logout-btn {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.logout-btn a {
    background: #fff;
    border: 2px solid #e0e0e0;
    color: #dc3545;
    font-weight: 600;
}

.logout-btn a:hover {
    background: #fff5f5;
    border-color: #dc3545;
    color: #dc3545;
    transform: translateX(0);
}

/* Responsive */
@media (max-width: 992px) {
    .sidebar-section {
        margin-bottom: 15px;
    }
    
    .sidebar-title {
        display: none;
    }
    
    .sidebar-menu {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .sidebar-menu li {
        flex: 1;
        min-width: 140px;
        margin: 0;
    }
    
    .logout-btn {
        margin-top: 10px;
        padding-top: 10px;
    }
}
</style>