<?php
include 'config.php';
redirectIfNotLoggedIn();

$role = getUserRole();

// Get dashboard data
$totalRevenue = $conn->query("SELECT SUM(total) as total FROM orders WHERE status = 'delivered'")->fetch_assoc()['total'] ?? 0;
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'] ?? 0;
$pendingOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'")->fetch_assoc()['total'] ?? 0;
$totalProducts = $conn->query("SELECT SUM(stock) as total FROM products")->fetch_assoc()['total'] ?? 0;
$lowStockProducts = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock < 10")->fetch_assoc()['total'] ?? 0;
$totalCustomers = $conn->query("SELECT COUNT(*) as total FROM customers")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Retail System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Dashboard Overview</h1>
                    <p class="page-subtitle">Welcome back, <?php echo $_SESSION['name']; ?></p>
                </div>
            </div>
            
            <div class="stats">
                <div class="stat-card">
                    <h3>Tổng doanh thu</h3>
                    <p><?php echo number_format($totalRevenue, 0, ',', '.'); ?> VND</p>
                </div>
                <div class="stat-card">
                    <h3>Tổng đơn hàng</h3>
                    <p><?php echo $totalOrders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Đơn chờ duyệt</h3>
                    <p><?php echo $pendingOrders; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Khách hàng</h3>
                    <p><?php echo $totalCustomers; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Tổng tồn kho</h3>
                    <p><?php echo $totalProducts; ?> SP</p>
                </div>
                <div class="stat-card" style="<?php if($lowStockProducts > 0) echo 'border-color: #fca5a5; background: #fef2f2;'; ?>">
                    <h3 style="<?php if($lowStockProducts > 0) echo 'color: #991b1b;'; ?>">Sắp hết hàng</h3>
                    <p style="<?php if($lowStockProducts > 0) echo 'color: #991b1b;'; ?>"><?php echo $lowStockProducts; ?> SKU</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>