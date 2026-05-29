<?php
include 'config.php';
redirectIfNotLoggedIn();

$role = getUserRole();

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit();
}

$order_id = (int)$_GET['id'];

// Get order info
$query = "SELECT o.*, c.name as customer_name, c.email as customer_email, c.address as customer_address, u.name as user_name 
          FROM orders o 
          JOIN customers c ON o.customer_id = c.id 
          JOIN users u ON o.user_id = u.id 
          WHERE o.id = $order_id";
$order = $conn->query($query)->fetch_assoc();

if (!$order) {
    echo "Order not found";
    exit();
}

// Get order items
$items_query = "SELECT oi.*, p.name as product_name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $order_id";
$items = $conn->query($items_query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 class="page-title">Chi tiết đơn hàng: ORD<?php echo str_pad($order['id'], 4, '0', STR_PAD_LEFT); ?></h1>
                    <p class="page-subtitle">Ngày tạo: <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                </div>
                <div>
                    <a href="orders.php" class="button button-secondary">Quay lại</a>
                </div>
            </div>
            
            <div class="form-grid">
                <div class="page-card">
                    <h3>Thông tin khách hàng</h3>
                    <p><strong>Khách hàng:</strong> <?php echo $order['customer_name']; ?></p>
                    <p><strong>Email:</strong> <?php echo $order['customer_email']; ?></p>
                    <p><strong>Địa chỉ:</strong> <?php echo $order['customer_address']; ?></p>
                </div>
                <div class="page-card">
                    <h3>Thông tin nghiệp vụ</h3>
                    <p><strong>Trạng thái:</strong> <span class="status-pill status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>
                    <p><strong>Nhân viên tạo (Created By):</strong> <?php echo $order['user_name']; ?></p>
                    <p><strong>Tổng tiền (Total Amount):</strong> <span style="color: #16a34a; font-weight: bold;"><?php echo number_format($order['total'], 0, ',', '.'); ?> VND</span></p>
                </div>
            </div>

            <div class="page-card" style="margin-top: 24px;">
                <h3>Sản phẩm trong đơn</h3>
                <table class="table">
                    <tr>
                        <th>STT</th>
                        <th>Sản phẩm (Product)</th>
                        <th>Đơn giá (Unit Price)</th>
                        <th>Số lượng (Quantity)</th>
                        <th>Thành tiền (Subtotal)</th>
                    </tr>
                    <?php $stt = 1; while ($item = $items->fetch_assoc()) { 
                        $subtotal = $item['price'] * $item['quantity'];
                    ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td><?php echo $item['product_name']; ?></td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($subtotal, 0, ',', '.'); ?> VND</td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
