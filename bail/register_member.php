<?php
// Xử lý form trước khi output HTML
$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $old_data['ho_ten'] = trim($_POST['ho_ten'] ?? '');
    $old_data['email'] = trim($_POST['email'] ?? '');
    $old_data['so_dien_thoai'] = trim($_POST['so_dien_thoai'] ?? '');
    $old_data['ngay_sinh'] = $_POST['ngay_sinh'] ?? '';
    $old_data['gioi_tinh'] = $_POST['gioi_tinh'] ?? '';
    $old_data['dia_chi'] = trim($_POST['dia_chi'] ?? '');
    
    // Validation
    if (empty($old_data['ho_ten'])) {
        $errors[] = "Họ tên không được để trống";
    }
    
    if (empty($old_data['email'])) {
        $errors[] = "Email không được để trống";
    } elseif (!filter_var($old_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không đúng định dạng";
    }
    
    if (empty($old_data['so_dien_thoai'])) {
        $errors[] = "Số điện thoại không được để trống";
    } elseif (!preg_match('/^\d{9,11}$/', $old_data['so_dien_thoai'])) {
        $errors[] = "Số điện thoại phải là số và có từ 9 đến 11 chữ số";
    }
    
    if (empty($old_data['ngay_sinh'])) {
        $errors[] = "Ngày sinh không được để trống";
    }
    
    if (empty($old_data['gioi_tinh'])) {
        $errors[] = "Vui lòng chọn giới tính";
    }
    
    // Nếu không có lỗi, lưu vào session và chuyển hướng
    if (empty($errors)) {
        session_start();
        $_SESSION['form_data'] = $old_data;
        header('Location: member_result.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký thẻ thư viện</title>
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
            max-width: 800px;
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
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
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
        
        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            display: block;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Đăng ký thẻ thư viện</h1>
            <p>Vui lòng điền đầy đủ thông tin để đăng ký thẻ thành viên</p>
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
                <div class="form-group">
                    <label for="ho_ten">Họ tên <span class="required">*</span></label>
                    <input type="text" 
                           id="ho_ten" 
                           name="ho_ten" 
                           value="<?php echo isset($old_data['ho_ten']) ? htmlspecialchars($old_data['ho_ten'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="<?php echo isset($old_data['email']) ? htmlspecialchars($old_data['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="so_dien_thoai">Số điện thoại <span class="required">*</span></label>
                    <input type="text" 
                           id="so_dien_thoai" 
                           name="so_dien_thoai" 
                           value="<?php echo isset($old_data['so_dien_thoai']) ? htmlspecialchars($old_data['so_dien_thoai'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="ngay_sinh">Ngày sinh <span class="required">*</span></label>
                    <input type="date" 
                           id="ngay_sinh" 
                           name="ngay_sinh" 
                           value="<?php echo isset($old_data['ngay_sinh']) ? htmlspecialchars($old_data['ngay_sinh'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label>Giới tính <span class="required">*</span></label>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" 
                                   id="nam" 
                                   name="gioi_tinh" 
                                   value="Nam" 
                                   <?php echo (isset($old_data['gioi_tinh']) && $old_data['gioi_tinh'] === 'Nam') ? 'checked' : ''; ?> 
                                   required>
                            <label for="nam">Nam</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" 
                                   id="nu" 
                                   name="gioi_tinh" 
                                   value="Nữ" 
                                   <?php echo (isset($old_data['gioi_tinh']) && $old_data['gioi_tinh'] === 'Nữ') ? 'checked' : ''; ?>>
                            <label for="nu">Nữ</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" 
                                   id="khac" 
                                   name="gioi_tinh" 
                                   value="Khác" 
                                   <?php echo (isset($old_data['gioi_tinh']) && $old_data['gioi_tinh'] === 'Khác') ? 'checked' : ''; ?>>
                            <label for="khac">Khác</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="dia_chi">Địa chỉ</label>
                    <textarea id="dia_chi" 
                              name="dia_chi" 
                              rows="4"><?php echo isset($old_data['dia_chi']) ? htmlspecialchars($old_data['dia_chi'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">Đăng ký</button>
                    <button type="reset" class="btn btn-reset">Nhập lại</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
