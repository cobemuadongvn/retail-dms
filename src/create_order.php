<?php
include 'config.php';
redirectIfNotLoggedIn();

if (getUserRole() != 'sales') {
    header('Location: dashboard.php');
    exit();
}

$customers = $conn->query("SELECT * FROM customers");
$products = $conn->query("SELECT * FROM products");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $order_items = $_POST['products']; // array of [product_id => quantity]

    $total = 0;
    $valid = true;
    $errors = [];

    foreach ($order_items as $product_id => $quantity) {
        if ($quantity > 0) {
            $product = $conn->query("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();
            if ($product['stock'] < $quantity) {
                $valid = false;
                $errors[] = "Sản phẩm {$product['name']} không đủ tồn kho";
            } else {
                $total += $product['price'] * $quantity;
            }
        }
    }

    if ($valid && $total > 0) {
        $user_id = $_SESSION['user_id'];
        $conn->query("INSERT INTO orders (customer_id, user_id, total) VALUES ($customer_id, $user_id, $total)");
        $order_id = $conn->insert_id;

        foreach ($order_items as $product_id => $quantity) {
            if ($quantity > 0) {
                $product = $conn->query("SELECT price FROM products WHERE id = $product_id")->fetch_assoc();
                $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $product_id, $quantity, {$product['price']})");
            }
        }

        $success = "Đơn hàng đã được tạo thành công!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo đơn hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Tạo đơn hàng mới</h1>
                </div>
            </div>
            
            <div class="page-card">
                <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
                <?php if (!empty($errors)) foreach ($errors as $error) echo "<div class='error-message'>$error</div>"; ?>
                <form method="POST">
                    <div class="form-grid">
                        <div>
                            <label>Chọn khách hàng:</label>
                            <select name="customer_id" required style="margin-top: 8px;">
                                <option value="">-- Chọn khách hàng --</option>
                                <?php while ($customer = $customers->fetch_assoc()) { ?>
                                    <option value="<?php echo $customer['id']; ?>"><?php echo $customer['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div style="align-self:end;">
                            <button class="button" type="submit">Xác nhận tạo đơn</button>
                        </div>
                    </div>

                    <div style="margin-top:32px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 16px;">
                            <h2>Danh sách sản phẩm</h2>
                            <h2 style="color: #16a34a; font-size: 1.5rem;">Tổng tiền: <span id="total_amount">0</span> VND</h2>
                        </div>
                        <div class="form-grid">
                        <?php while ($product = $products->fetch_assoc()) { ?>
                            <div class="product-item">
                                <input type="number" class="qty-input" name="products[<?php echo $product['id']; ?>]" data-price="<?php echo $product['price']; ?>" data-stock="<?php echo $product['stock']; ?>" placeholder="SL" min="0" max="<?php echo $product['stock']; ?>" value="0" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                <div>
                                    <strong><?php echo $product['name']; ?></strong><br>
                                    <span style="color:#64748b; font-size:0.9rem;">Đơn giá: <?php echo number_format($product['price'], 0, ',', '.'); ?> VND</span><br>
                                    <span style="color:#0f172a; font-size:0.9rem; font-weight:600;">Thành tiền: <span class="subtotal-display">0</span> VND</span><br>
                                    <span style="font-size:0.85rem; <?php echo $product['stock']>0?'color:#166534':'color:#dc2626'; ?>">Tồn kho: <?php echo $product['stock']; ?></span>
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.qty-input');
            const totalDisplay = document.getElementById('total_amount');

            function updateTotal() {
                let total = 0;
                inputs.forEach(input => {
                    let qty = parseInt(input.value) || 0;
                    const stock = parseInt(input.dataset.stock) || 0;

                    if (qty < 0) {
                        input.value = 0;
                        qty = 0;
                    } else if (qty > stock) {
                        alert('Số lượng đặt (' + qty + ') vượt quá tồn kho hiện tại (' + stock + ')!');
                        input.value = stock;
                        qty = stock;
                    }

                    const price = parseFloat(input.dataset.price) || 0;
                    const subtotal = qty * price;
                    
                    input.parentElement.querySelector('.subtotal-display').textContent = subtotal.toLocaleString('vi-VN');
                    total += subtotal;
                });
                totalDisplay.textContent = total.toLocaleString('vi-VN');
            }

            inputs.forEach(input => {
                input.addEventListener('input', updateTotal);
            });
        });
    </script>
</body>
</html>