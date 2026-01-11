<?php
// Xử lý form trước khi output HTML
$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $old_data['ma_phieu'] = trim($_POST['ma_phieu'] ?? '');
    $old_data['ma_thanh_vien'] = trim($_POST['ma_thanh_vien'] ?? '');
    $old_data['ma_sach'] = trim($_POST['ma_sach'] ?? '');
    $old_data['ngay_tra'] = $_POST['ngay_tra'] ?? '';
    
    // Validation
    $use_slip_id = !empty($old_data['ma_phieu']);
    $use_member_book = !empty($old_data['ma_thanh_vien']) && !empty($old_data['ma_sach']);
    
    if (!$use_slip_id && !$use_member_book) {
        $errors[] = "Vui lòng nhập mã phiếu mượn HOẶC (mã thành viên + mã sách)";
    }
    
    if (empty($old_data['ngay_tra'])) {
        $errors[] = "Ngày trả không được để trống";
    }
    
    // Kiểm tra phiếu mượn
    if (empty($errors)) {
        $borrows_file = '../bail/data/borrows.json';
        $borrow_found = false;
        $borrow_index = -1;
        
        if (file_exists($borrows_file)) {
            $borrows = json_decode(file_get_contents($borrows_file), true) ?? [];
            foreach ($borrows as $index => $borrow) {
                $match = false;
                if ($use_slip_id && $borrow['ma_phieu'] === $old_data['ma_phieu']) {
                    $match = true;
                } elseif ($use_member_book && 
                         $borrow['ma_tv'] === $old_data['ma_thanh_vien'] && 
                         $borrow['ma_sach'] === $old_data['ma_sach']) {
                    $match = true;
                }
                
                if ($match) {
                    if ($borrow['trang_thai'] !== 'Đang mượn') {
                        $errors[] = "Phiếu mượn này đã được trả rồi";
                    } else {
                        $borrow_found = true;
                        $borrow_index = $index;
                    }
                    break;
                }
            }
        }
        
        if (!$borrow_found && empty($errors)) {
            $errors[] = "Không tìm thấy phiếu mượn hợp lệ";
        }
    }
    
    // Nếu không có lỗi, lưu vào session và chuyển hướng
    if (empty($errors)) {
        session_start();
        $_SESSION['return_data'] = $old_data;
        header('Location: return_process.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trả sách</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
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
        
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .form-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .form-group {
            margin-bottom: 25px;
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
        .form-group input[type="date"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #fa709a;
            box-shadow: 0 0 0 3px rgba(250, 112, 154, 0.1);
        }
        
        .divider {
            text-align: center;
            margin: 30px 0;
            color: #999;
            font-weight: 600;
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
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(250, 112, 154, 0.4);
        }
        
        .btn-reset {
            background: #95a5a6;
            color: white;
        }
        
        .btn-reset:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }
        
        .btn-link {
            display: inline-block;
            padding: 12px 25px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 15px;
        }
        
        .btn-link:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📤 Trả sách</h1>
            <p>Điền thông tin để trả sách về thư viện</p>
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
                <div class="form-section">
                    <h3>Cách 1: Tìm bằng mã phiếu mượn</h3>
                    <div class="form-group">
                        <label for="ma_phieu">Mã phiếu mượn</label>
                        <input type="text" 
                               id="ma_phieu" 
                               name="ma_phieu" 
                               value="<?php echo isset($old_data['ma_phieu']) ? htmlspecialchars($old_data['ma_phieu'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                               placeholder="VD: PH000001">
                    </div>
                </div>
                
                <div class="divider">HOẶC</div>
                
                <div class="form-section">
                    <h3>Cách 2: Tìm bằng mã thành viên + mã sách</h3>
                    <div class="form-group">
                        <label for="ma_thanh_vien">Mã thành viên</label>
                        <input type="text" 
                               id="ma_thanh_vien" 
                               name="ma_thanh_vien" 
                               value="<?php echo isset($old_data['ma_thanh_vien']) ? htmlspecialchars($old_data['ma_thanh_vien'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="ma_sach">Mã sách</label>
                        <input type="text" 
                               id="ma_sach" 
                               name="ma_sach" 
                               value="<?php echo isset($old_data['ma_sach']) ? htmlspecialchars($old_data['ma_sach'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="ngay_tra">Ngày trả <span class="required">*</span></label>
                    <input type="date" 
                           id="ngay_tra" 
                           name="ngay_tra" 
                           value="<?php echo isset($old_data['ngay_tra']) ? htmlspecialchars($old_data['ngay_tra'], ENT_QUOTES, 'UTF-8') : date('Y-m-d'); ?>" 
                           required>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">Xác nhận trả sách</button>
                    <button type="reset" class="btn btn-reset">Nhập lại</button>
                </div>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="borrow_form.php" class="btn-link">📖 Mượn sách</a>
            </div>
        </div>
    </div>
</body>
</html>
