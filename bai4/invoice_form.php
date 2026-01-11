<?php
// Xử lý form trước khi output HTML
$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu khách hàng
    $old_data['ho_ten'] = trim($_POST['ho_ten'] ?? '');
    $old_data['email'] = trim($_POST['email'] ?? '');
    $old_data['so_dien_thoai'] = trim($_POST['so_dien_thoai'] ?? '');
    
    // Lấy dữ liệu sản phẩm
    $old_data['products'] = [];
    for ($i = 1; $i <= 3; $i++) {
        $old_data['products'][$i] = [
            'ten_hang' => trim($_POST['ten_hang_' . $i] ?? ''),
            'so_luong' => $_POST['so_luong_' . $i] ?? '',
            'don_gia' => $_POST['don_gia_' . $i] ?? ''
        ];
    }
    
    // Lấy thông tin khác
    $old_data['giam_gia'] = $_POST['giam_gia'] ?? '0';
    $old_data['vat'] = $_POST['vat'] ?? '0';
    $old_data['phuong_thuc'] = $_POST['phuong_thuc'] ?? '';
    
    // Validation
    if (empty($old_data['ho_ten'])) {
        $errors[] = "Họ tên khách hàng không được để trống";
    }
    
    if (empty($old_data['so_dien_thoai'])) {
        $errors[] = "Số điện thoại không được để trống";
    }
    
    // Kiểm tra ít nhất 1 sản phẩm hợp lệ
    $valid_products = 0;
    foreach ($old_data['products'] as $i => $product) {
        $ten = $product['ten_hang'];
        $sl = (float)($product['so_luong'] ?? 0);
        $gia = (float)($product['don_gia'] ?? 0);
        
        if (!empty($ten) && $sl > 0 && $gia > 0) {
            $valid_products++;
        }
    }
    
    if ($valid_products < 1) {
        $errors[] = "Cần ít nhất 1 dòng hàng hóa hợp lệ (tên không rỗng, số lượng > 0, đơn giá > 0)";
    }
    
    $giam_gia = (float)$old_data['giam_gia'];
    if ($giam_gia < 0 || $giam_gia > 30) {
        $errors[] = "Giảm giá phải từ 0% đến 30%";
    }
    
    $vat = (float)$old_data['vat'];
    if ($vat < 0 || $vat > 15) {
        $errors[] = "VAT phải từ 0% đến 15%";
    }
    
    if (empty($old_data['phuong_thuc'])) {
        $errors[] = "Vui lòng chọn phương thức thanh toán";
    }
    
    // Nếu không có lỗi, lưu vào session và chuyển hướng
    if (empty($errors)) {
        session_start();
        $_SESSION['invoice_data'] = $old_data;
        header('Location: invoice_process.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo hóa đơn bán hàng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .form-container {
            padding: 40px;
        }
        
        .section {
            margin-bottom: 35px;
        }
        
        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group label .required {
            color: #e74c3c;
            margin-left: 3px;
        }
        
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .product-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .radio-group {
            display: flex;
            gap: 30px;
            margin-top: 10px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .radio-option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .radio-option label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }
        
        .error-list {
            background: #fee;
            border-left: 4px solid #e74c3c;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 5px;
        }
        
        .error-list h3 {
            color: #e74c3c;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .error-list ul {
            list-style: none;
            padding-left: 0;
        }
        
        .error-list li {
            color: #c0392b;
            margin-bottom: 5px;
            padding-left: 20px;
            position: relative;
        }
        
        .error-list li:before {
            content: "✗";
            position: absolute;
            left: 0;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-reset {
            background: #95a5a6;
            color: white;
        }
        
        .btn-reset:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧾 Tạo hóa đơn bán hàng</h1>
            <p>Nhập thông tin khách hàng và sản phẩm</p>
        </div>
        
        <div class="form-container">
            <?php
            // Hiển thị lỗi nếu có
            if (!empty($errors)) {
                echo '<div class="error-list">';
                echo '<h3>Vui lòng sửa các lỗi sau:</h3>';
                echo '<ul>';
                foreach ($errors as $error) {
                    echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <div class="section">
                    <h2 class="section-title">Thông tin khách hàng</h2>
                    
                    <div class="form-group">
                        <label for="ho_ten">Họ tên <span class="required">*</span></label>
                        <input type="text" 
                               id="ho_ten" 
                               name="ho_ten" 
                               value="<?php echo isset($old_data['ho_ten']) ? htmlspecialchars($old_data['ho_ten'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo isset($old_data['email']) ? htmlspecialchars($old_data['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="so_dien_thoai">Số điện thoại <span class="required">*</span></label>
                        <input type="text" 
                               id="so_dien_thoai" 
                               name="so_dien_thoai" 
                               value="<?php echo isset($old_data['so_dien_thoai']) ? htmlspecialchars($old_data['so_dien_thoai'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="section">
                    <h2 class="section-title">Danh sách hàng hóa (3 dòng)</h2>
                    
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="product-row">
                        <div class="form-group">
                            <label for="ten_hang_<?php echo $i; ?>">Tên hàng <?php echo $i; ?></label>
                            <input type="text" 
                                   id="ten_hang_<?php echo $i; ?>" 
                                   name="ten_hang_<?php echo $i; ?>" 
                                   value="<?php echo isset($old_data['products'][$i]['ten_hang']) ? htmlspecialchars($old_data['products'][$i]['ten_hang'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                                   placeholder="Tên sản phẩm">
                        </div>
                        
                        <div class="form-group">
                            <label for="so_luong_<?php echo $i; ?>">Số lượng</label>
                            <input type="number" 
                                   id="so_luong_<?php echo $i; ?>" 
                                   name="so_luong_<?php echo $i; ?>" 
                                   min="0" 
                                   step="0.01"
                                   value="<?php echo isset($old_data['products'][$i]['so_luong']) ? htmlspecialchars($old_data['products'][$i]['so_luong'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                                   placeholder="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="don_gia_<?php echo $i; ?>">Đơn giá (VNĐ)</label>
                            <input type="number" 
                                   id="don_gia_<?php echo $i; ?>" 
                                   name="don_gia_<?php echo $i; ?>" 
                                   min="0" 
                                   step="1000"
                                   value="<?php echo isset($old_data['products'][$i]['don_gia']) ? htmlspecialchars($old_data['products'][$i]['don_gia'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                                   placeholder="0">
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
                
                <div class="section">
                    <h2 class="section-title">Thông tin thanh toán</h2>
                    
                    <div class="form-group">
                        <label for="giam_gia">Giảm giá (%) <span class="required">*</span></label>
                        <input type="number" 
                               id="giam_gia" 
                               name="giam_gia" 
                               min="0" 
                               max="30" 
                               value="<?php echo isset($old_data['giam_gia']) ? htmlspecialchars($old_data['giam_gia'], ENT_QUOTES, 'UTF-8') : '0'; ?>" 
                               required>
                        <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">Từ 0% đến 30%</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="vat">VAT (%) <span class="required">*</span></label>
                        <input type="number" 
                               id="vat" 
                               name="vat" 
                               min="0" 
                               max="15" 
                               value="<?php echo isset($old_data['vat']) ? htmlspecialchars($old_data['vat'], ENT_QUOTES, 'UTF-8') : '0'; ?>" 
                               required>
                        <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">Từ 0% đến 15%</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Phương thức thanh toán <span class="required">*</span></label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" 
                                       id="tien_mat" 
                                       name="phuong_thuc" 
                                       value="Tiền mặt" 
                                       <?php echo (isset($old_data['phuong_thuc']) && $old_data['phuong_thuc'] === 'Tiền mặt') ? 'checked' : ''; ?> 
                                       required>
                                <label for="tien_mat">Tiền mặt</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" 
                                       id="chuyen_khoan" 
                                       name="phuong_thuc" 
                                       value="Chuyển khoản" 
                                       <?php echo (isset($old_data['phuong_thuc']) && $old_data['phuong_thuc'] === 'Chuyển khoản') ? 'checked' : ''; ?>>
                                <label for="chuyen_khoan">Chuyển khoản</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">Tạo hóa đơn</button>
                    <button type="reset" class="btn btn-reset">Nhập lại</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
