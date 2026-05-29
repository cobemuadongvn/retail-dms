<?php
include 'config.php';
redirectIfNotLoggedIn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $conn->query("INSERT INTO customers (name, email, address) VALUES ('$name', '$email', '$address')");
    }
}

$customers = $conn->query("SELECT * FROM customers");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý khách hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Quản lý khách hàng</h1>
                </div>
            </div>
            
            <div class="page-card">
                <h2>Thêm khách hàng</h2>
                <form method="POST" class="form-grid" style="margin-bottom: 24px;">
                    <input type="text" name="name" placeholder="Tên khách hàng" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="text" name="address" placeholder="Địa chỉ" required>
                    <button class="button" type="submit" name="add">Thêm mới</button>
                </form>

                <h2>Danh sách khách hàng</h2>
                <table class="table">
                    <tr>
                        <th>STT</th>
                        <th>Mã KH</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Địa chỉ</th>
                        <th>Ngày tạo</th>
                        <th>Action</th>
                    </tr>
                    <?php $stt = 1; while ($customer = $customers->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td>KH<?php echo str_pad($customer['id'], 4, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo $customer['name']; ?></td>
                        <td><?php echo $customer['email']; ?></td>
                        <td><?php echo $customer['address']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($customer['created_at'])); ?></td>
                        <td><button class="button button-secondary" onclick="alert('Demo view KH')">View</button></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>