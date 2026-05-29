<?php
include 'config.php';
redirectIfNotLoggedIn();

$role = getUserRole();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];

    if ($action == 'approve' && in_array($role, ['manager', 'admin'])) {
        // Duyệt đơn: trừ tồn kho (như mentor yêu cầu)
        $order_items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
        while ($item = $order_items->fetch_assoc()) {
            $conn->query("UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['product_id']}");
        }
        $conn->query("UPDATE orders SET status = 'approved' WHERE id = $order_id");
    } elseif ($action == 'deliver' && in_array($role, ['warehouse', 'admin'])) {
        // Giao hàng: xác nhận hoàn tất (không cần trừ tồn kho nữa)
        $conn->query("UPDATE orders SET status = 'delivered' WHERE id = $order_id");
    } elseif ($action == 'cancel' && in_array($role, ['manager', 'admin'])) {
        // Hủy đơn: hoàn lại tồn kho nếu đã duyệt
        $current_status = $conn->query("SELECT status FROM orders WHERE id = $order_id")->fetch_assoc()['status'];
        if ($current_status == 'approved') {
            $order_items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
            while ($item = $order_items->fetch_assoc()) {
                $conn->query("UPDATE products SET stock = stock + {$item['quantity']} WHERE id = {$item['product_id']}");
            }
        }
        $conn->query("UPDATE orders SET status = 'cancelled' WHERE id = $order_id");
    }
}

$query = "SELECT o.*, c.name as customer_name, u.name as user_name FROM orders o 
          JOIN customers c ON o.customer_id = c.id 
          JOIN users u ON o.user_id = u.id";

if ($role == 'sales') {
    $query .= " WHERE o.user_id = {$_SESSION['user_id']}";
} elseif ($role == 'warehouse') {
    $query .= " WHERE o.status = 'approved'";
}

$orders = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Quản lý đơn hàng</h1>
                </div>
            </div>
            
            <div class="page-card">
                <table class="table">
                    <tr>
                        <th>STT</th>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Nhân viên</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                    <?php $stt = 1; while ($order = $orders->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td>ORD<?php echo str_pad($order['id'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo $order['customer_name']; ?></td>
                        <td><?php echo $order['user_name']; ?></td>
                        <td><?php echo number_format($order['total'], 0, ',', '.'); ?> VND</td>
                        <td><span class="status-pill status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="button button-secondary" style="display:inline-block; margin-bottom:8px; padding: 6px 12px; font-size: 0.9rem;">Chi tiết</a>
                            <br>
                            <?php if (in_array($role, ['manager', 'admin']) && $order['status'] == 'pending') { ?>
                                <form method="POST" style="display: inline; gap: 8px;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button class="button" style="padding: 6px 12px; font-size: 0.9rem;" type="submit" name="action" value="approve">Duyệt</button>
                                    <button class="button button-secondary" style="padding: 6px 12px; font-size: 0.9rem;" type="submit" name="action" value="cancel">Từ chối</button>
                                </form>
                            <?php } ?>
                            
                            <?php if (in_array($role, ['manager', 'admin']) && $order['status'] == 'approved') { ?>
                                <form method="POST" style="display: inline; gap: 8px;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button class="button button-secondary" style="padding: 6px 12px; font-size: 0.9rem;" type="submit" name="action" value="cancel">Hủy đơn</button>
                                </form>
                            <?php } ?>
                            
                            <?php if (in_array($role, ['warehouse', 'admin']) && $order['status'] == 'approved') { ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button class="button" style="padding: 6px 12px; font-size: 0.9rem;" type="submit" name="action" value="deliver">Xuất hàng</button>
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>