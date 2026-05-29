<?php
include 'config.php';
redirectIfNotLoggedIn();

if (!in_array(getUserRole(), ['admin', 'manager', 'sales'])) {
    header('Location: dashboard.php');
    exit();
}

$role = getUserRole();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (in_array($role, ['admin', 'manager'])) {
        if (isset($_POST['add'])) {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $conn->query("INSERT INTO products (name, price, stock) VALUES ('$name', $price, $stock)");
        } elseif (isset($_POST['delete'])) {
            $id = $_POST['id'];
            $conn->query("DELETE FROM products WHERE id = $id");
        }
    }
}

$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Quản lý sản phẩm</h1>
                </div>
            </div>
            
            <div class="page-card">
                <?php if (in_array($role, ['admin', 'manager'])) { ?>
                <h2>Thêm sản phẩm</h2>
                <form method="POST" class="form-grid" style="margin-bottom: 24px;">
                    <input type="text" name="name" placeholder="Tên sản phẩm" required>
                    <input type="number" name="price" placeholder="Giá" step="0.01" required>
                    <input type="number" name="stock" placeholder="Tồn kho" required>
                    <button class="button" type="submit" name="add">Thêm mới</button>
                </form>
                <?php } ?>

                <h2>Danh sách sản phẩm</h2>
                <table class="table">
                    <tr>
                        <th>STT</th>
                        <th>Mã SP</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Trạng thái (Tồn kho)</th>
                        <th>Ngày tạo</th>
                        <th>Action</th>
                    </tr>
                    <?php $stt = 1; while ($product = $products->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td>SP<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo $product['name']; ?></td>
                        <td><?php echo number_format($product['price'], 0, ',', '.'); ?> VND</td>
                        <td><?php echo $product['stock'] > 0 ? "<span class='status-pill status-delivered'>Còn {$product['stock']}</span>" : "<span class='status-pill status-cancelled'>Hết hàng</span>"; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></td>
                        <td>
                            <?php if (in_array($role, ['admin', 'manager'])) { ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button class="button button-secondary" type="submit" name="delete" onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                            </form>
                            <?php } else { echo "-"; } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>