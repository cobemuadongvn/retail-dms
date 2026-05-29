<?php
include 'config.php';
redirectIfNotLoggedIn();

if (!in_array(getUserRole(), ['admin', 'manager'])) {
    header('Location: dashboard.php');
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

$query = "SELECT SUM(total) as revenue, COUNT(*) as order_count 
          FROM orders 
          WHERE status = 'delivered' 
          AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'";

$result = $conn->query($query)->fetch_assoc();
$revenue = $result['revenue'] ?? 0;
$order_count = $result['order_count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo doanh thu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Báo cáo doanh thu</h1>
                </div>
            </div>
            
            <div class="page-card">
                <form method="GET" class="form-grid">
                    <div>
                        <label>Từ ngày:</label>
                        <input type="date" name="start_date" value="<?php echo $start_date; ?>" required>
                    </div>
                    <div>
                        <label>Đến ngày:</label>
                        <input type="date" name="end_date" value="<?php echo $end_date; ?>" required>
                    </div>
                    <div style="align-self:end;">
                        <button type="submit">Xem báo cáo</button>
                    </div>
                </form>

                <div class="page-card" style="margin-top: 24px; padding: 24px; background: #f8fafc;">
                    <h2>Báo cáo từ <?php echo date('d/m/Y', strtotime($start_date)); ?> đến <?php echo date('d/m/Y', strtotime($end_date)); ?></h2>
                    <p style="font-size: 1.2rem;"><strong>Tổng doanh thu:</strong> <span style="color: #16a34a; font-size: 1.8rem;"><?php echo number_format($revenue, 0, ',', '.'); ?> VND</span></p>
                    <p style="font-size: 1.2rem;"><strong>Số đơn hàng hoàn tất:</strong> <?php echo $order_count; ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>