<?php
$role = getUserRole();
$current_page = basename($_SERVER['PHP_SELF']);

function is_active($page, $current_page) {
    return $page == $current_page ? 'active' : '';
}
?>
<div class="sidebar">
    <div class="sidebar-header">
        <h2>Retail-DMS</h2>
        <p>Hi, <?php echo $_SESSION['name']; ?></p>
        <span class="role-badge"><?php echo ucfirst($role); ?></span>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="menu-item <?php echo is_active('dashboard.php', $current_page); ?>">📊 Dashboard</a>
        
        <?php if (in_array($role, ['admin', 'manager', 'sales'])) { ?>
            <a href="products.php" class="menu-item <?php echo is_active('products.php', $current_page); ?>">📦 Products</a>
        <?php } ?>
        
        <?php if (in_array($role, ['admin', 'manager', 'sales'])) { ?>
            <a href="customers.php" class="menu-item <?php echo is_active('customers.php', $current_page); ?>">👥 Customers</a>
        <?php } ?>
        
        <?php if (in_array($role, ['admin', 'manager', 'sales', 'warehouse'])) { ?>
            <a href="orders.php" class="menu-item <?php echo is_active('orders.php', $current_page); ?>">🛒 Orders</a>
        <?php } ?>
        
        <?php if ($role == 'sales') { ?>
            <a href="create_order.php" class="menu-item <?php echo is_active('create_order.php', $current_page); ?>">➕ Create Order</a>
        <?php } ?>
        
        <?php if (in_array($role, ['admin', 'manager'])) { ?>
            <a href="reports.php" class="menu-item <?php echo is_active('reports.php', $current_page); ?>">📈 Reports</a>
        <?php } ?>
        
        <?php if ($role == 'admin') { ?>
            <a href="import.php" class="menu-item <?php echo is_active('import.php', $current_page); ?>">⬇️ Import Data</a>
        <?php } ?>
    </div>
    <div class="sidebar-footer">
        <a href="logout.php" class="menu-item logout-btn">🚪 Logout</a>
    </div>
</div>
