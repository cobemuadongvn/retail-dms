<?php
include 'config.php';
redirectIfNotLoggedIn();

if (getUserRole() != 'admin') {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    $handle = fopen($file, "r");
    $success_count = 0;
    $error_count = 0;
    $errors = [];

    // Skip header
    fgetcsv($handle);

    while (($data = fgetcsv($handle)) !== FALSE) {
        $name = trim($data[0]);
        $price = trim($data[1]);
        $stock = trim($data[2]);

        if (empty($name) || !is_numeric($price) || !is_numeric($stock)) {
            $error_count++;
            $errors[] = "Dòng " . ($success_count + $error_count + 1) . ": Dữ liệu không hợp lệ";
            continue;
        }

        $stmt = $conn->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $name, $price, $stock);
        if ($stmt->execute()) {
            $success_count++;
        } else {
            $error_count++;
            $errors[] = "Dòng " . ($success_count + $error_count + 1) . ": Lỗi DB - " . $stmt->error;
        }
    }

    fclose($handle);
    $message = "Import hoàn tất. Thành công: $success_count, Lỗi: $error_count";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Import dữ liệu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-layout">
        <?php include 'sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Import sản phẩm từ CSV</h1>
                    <p class="page-subtitle">Upload file CSV để nhập danh sách sản phẩm nhanh chóng.</p>
                </div>
            </div>
            
            <div class="page-card">
                <p class="description-text">Định dạng CSV có header: name,price,stock. Ví dụ: Sản phẩm A,100,50</p>
                <?php if (isset($message)) echo "<div class='success-message' style='margin-bottom:16px;'>$message</div>"; ?>
                <?php if (!empty($errors)) { ?>
                    <div class="error-message" style="margin-bottom:16px;">
                        <strong>Lỗi chi tiết:</strong><br>
                        <?php foreach ($errors as $error) echo "$error<br>"; ?>
                    </div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div>
                            <input class="file-input" type="file" name="csv_file" accept=".csv" required>
                        </div>
                        <div style="align-self:end;">
                            <button type="submit">Import CSV</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>