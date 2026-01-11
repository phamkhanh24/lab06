<?php
// Xử lý form trước khi output HTML
$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $old_data['ma_sach'] = trim($_POST['ma_sach'] ?? '');
    $old_data['ten_sach'] = trim($_POST['ten_sach'] ?? '');
    $old_data['tac_gia'] = trim($_POST['tac_gia'] ?? '');
    $old_data['nam_xuat_ban'] = $_POST['nam_xuat_ban'] ?? '';
    $old_data['the_loai'] = $_POST['the_loai'] ?? '';
    $old_data['so_luong'] = $_POST['so_luong'] ?? '';
    
    // Validation
    if (empty($old_data['ma_sach'])) {
        $errors[] = "Mã sách không được để trống";
    } else {
        // Kiểm tra trùng mã sách
        $books_file = 'data/books.json';
        if (file_exists($books_file)) {
            $books = json_decode(file_get_contents($books_file), true) ?? [];
            foreach ($books as $book) {
                if ($book['ma_sach'] === $old_data['ma_sach']) {
                    $errors[] = "Mã sách đã tồn tại trong hệ thống";
                    break;
                }
            }
        }
    }
    
    if (empty($old_data['ten_sach'])) {
        $errors[] = "Tên sách không được để trống";
    }
    
    if (empty($old_data['tac_gia'])) {
        $errors[] = "Tác giả không được để trống";
    }
    
    if (empty($old_data['nam_xuat_ban'])) {
        $errors[] = "Năm xuất bản không được để trống";
    } else {
        $current_year = (int)date('Y');
        $year = (int)$old_data['nam_xuat_ban'];
        if ($year < 1900 || $year > $current_year) {
            $errors[] = "Năm xuất bản phải từ 1900 đến " . $current_year;
        }
    }
    
    if (empty($old_data['the_loai'])) {
        $errors[] = "Vui lòng chọn thể loại";
    }
    
    if (empty($old_data['so_luong']) && $old_data['so_luong'] !== '0') {
        $errors[] = "Số lượng không được để trống";
    } else {
        $so_luong = (int)$old_data['so_luong'];
        if ($so_luong < 0) {
            $errors[] = "Số lượng phải lớn hơn hoặc bằng 0";
        }
    }
    
    // Nếu không có lỗi, lưu vào session và chuyển hướng
    if (empty($errors)) {
        session_start();
        $_SESSION['book_data'] = $old_data;
        header('Location: add_book_process.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sách vào kho</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
        .form-group input[type="number"],
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #f5576c;
            box-shadow: 0 0 0 3px rgba(245, 87, 108, 0.1);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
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
            <h1>📖 Thêm sách vào kho thư viện</h1>
            <p>Nhập thông tin sách để thêm vào hệ thống</p>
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
                    <label for="ma_sach">Mã sách <span class="required">*</span></label>
                    <input type="text" 
                           id="ma_sach" 
                           name="ma_sach" 
                           value="<?php echo isset($old_data['ma_sach']) ? htmlspecialchars($old_data['ma_sach'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="ten_sach">Tên sách <span class="required">*</span></label>
                    <input type="text" 
                           id="ten_sach" 
                           name="ten_sach" 
                           value="<?php echo isset($old_data['ten_sach']) ? htmlspecialchars($old_data['ten_sach'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="tac_gia">Tác giả <span class="required">*</span></label>
                    <input type="text" 
                           id="tac_gia" 
                           name="tac_gia" 
                           value="<?php echo isset($old_data['tac_gia']) ? htmlspecialchars($old_data['tac_gia'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="nam_xuat_ban">Năm xuất bản <span class="required">*</span></label>
                    <input type="number" 
                           id="nam_xuat_ban" 
                           name="nam_xuat_ban" 
                           min="1900" 
                           max="<?php echo date('Y'); ?>" 
                           value="<?php echo isset($old_data['nam_xuat_ban']) ? htmlspecialchars($old_data['nam_xuat_ban'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="the_loai">Thể loại <span class="required">*</span></label>
                    <select id="the_loai" name="the_loai" required>
                        <option value="">-- Chọn thể loại --</option>
                        <option value="Giáo trình" <?php echo (isset($old_data['the_loai']) && $old_data['the_loai'] === 'Giáo trình') ? 'selected' : ''; ?>>Giáo trình</option>
                        <option value="Kỹ năng" <?php echo (isset($old_data['the_loai']) && $old_data['the_loai'] === 'Kỹ năng') ? 'selected' : ''; ?>>Kỹ năng</option>
                        <option value="Văn học" <?php echo (isset($old_data['the_loai']) && $old_data['the_loai'] === 'Văn học') ? 'selected' : ''; ?>>Văn học</option>
                        <option value="Khoa học" <?php echo (isset($old_data['the_loai']) && $old_data['the_loai'] === 'Khoa học') ? 'selected' : ''; ?>>Khoa học</option>
                        <option value="Khác" <?php echo (isset($old_data['the_loai']) && $old_data['the_loai'] === 'Khác') ? 'selected' : ''; ?>>Khác</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="so_luong">Số lượng <span class="required">*</span></label>
                    <input type="number" 
                           id="so_luong" 
                           name="so_luong" 
                           min="0" 
                           value="<?php echo isset($old_data['so_luong']) ? htmlspecialchars($old_data['so_luong'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">Thêm sách</button>
                    <button type="reset" class="btn btn-reset">Nhập lại</button>
                </div>
            </form>
            
            <div style="text-align: center;">
                <a href="list_books.php" class="btn-link">📚 Xem danh sách sách</a>
            </div>
        </div>
    </div>
</body>
</html>
