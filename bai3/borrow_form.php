<?php
// Xử lý form trước khi output HTML
$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $old_data['ma_thanh_vien'] = trim($_POST['ma_thanh_vien'] ?? '');
    $old_data['ma_sach'] = trim($_POST['ma_sach'] ?? '');
    $old_data['ngay_muon'] = $_POST['ngay_muon'] ?? '';
    $old_data['so_ngay_muon'] = $_POST['so_ngay_muon'] ?? '';
    
    // Validation
    if (empty($old_data['ma_thanh_vien'])) {
        $errors[] = "Mã thành viên không được để trống";
    } else {
        // Kiểm tra mã thành viên có tồn tại trong members.csv không
        // Mã thành viên là email (cột thứ 2, index 1)
        $members_file = '../bail/data/members.csv';
        $member_exists = false;
        if (file_exists($members_file)) {
            $fp = fopen($members_file, 'r');
            if ($fp) {
                // Bỏ qua dòng header
                fgetcsv($fp);
                while (($row = fgetcsv($fp)) !== FALSE) {
                    if (!empty($row) && isset($row[1]) && trim($row[1]) === $old_data['ma_thanh_vien']) {
                        $member_exists = true;
                        break;
                    }
                }
                fclose($fp);
            }
        }
        if (!$member_exists) {
            $errors[] = "Mã thành viên không tồn tại trong hệ thống";
        }
    }
    
    if (empty($old_data['ma_sach'])) {
        $errors[] = "Mã sách không được để trống";
    } else {
        // Kiểm tra mã sách có tồn tại trong books.json không
        $books_file = '../bail/data/books.json';
        $book_exists = false;
        $book_quantity = 0;
        if (file_exists($books_file)) {
            $books = json_decode(file_get_contents($books_file), true) ?? [];
            foreach ($books as $index => $book) {
                if ($book['ma_sach'] === $old_data['ma_sach']) {
                    $book_exists = true;
                    $book_quantity = (int)($book['so_luong'] ?? 0);
                    break;
                }
            }
        }
        if (!$book_exists) {
            $errors[] = "Mã sách không tồn tại trong hệ thống";
        } elseif ($book_quantity <= 0) {
            $errors[] = "Số lượng sách trong kho không đủ (hiện tại: " . $book_quantity . ")";
        }
    }
    
    if (empty($old_data['ngay_muon'])) {
        $errors[] = "Ngày mượn không được để trống";
    }
    
    if (empty($old_data['so_ngay_muon'])) {
        $errors[] = "Số ngày mượn không được để trống";
    } else {
        $so_ngay = (int)$old_data['so_ngay_muon'];
        if ($so_ngay < 1 || $so_ngay > 30) {
            $errors[] = "Số ngày mượn phải từ 1 đến 30 ngày";
        }
    }
    
    // Nếu không có lỗi, lưu vào session và chuyển hướng
    if (empty($errors)) {
        session_start();
        $_SESSION['borrow_data'] = $old_data;
        header('Location: borrow_process.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu mượn sách</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
        .form-group input[type="date"],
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
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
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
            <h1>📖 Phiếu mượn sách</h1>
            <p>Điền thông tin để tạo phiếu mượn sách</p>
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
                    <label for="ma_thanh_vien">Mã thành viên <span class="required">*</span></label>
                    <input type="text" 
                           id="ma_thanh_vien" 
                           name="ma_thanh_vien" 
                           value="<?php echo isset($old_data['ma_thanh_vien']) ? htmlspecialchars($old_data['ma_thanh_vien'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">Nhập email đã đăng ký trong hệ thống (dùng làm mã thành viên)</small>
                </div>
                
                <div class="form-group">
                    <label for="ma_sach">Mã sách <span class="required">*</span></label>
                    <input type="text" 
                           id="ma_sach" 
                           name="ma_sach" 
                           value="<?php echo isset($old_data['ma_sach']) ? htmlspecialchars($old_data['ma_sach'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">Nhập mã sách có trong kho</small>
                </div>
                
                <div class="form-group">
                    <label for="ngay_muon">Ngày mượn <span class="required">*</span></label>
                    <input type="date" 
                           id="ngay_muon" 
                           name="ngay_muon" 
                           value="<?php echo isset($old_data['ngay_muon']) ? htmlspecialchars($old_data['ngay_muon'], ENT_QUOTES, 'UTF-8') : date('Y-m-d'); ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="so_ngay_muon">Số ngày mượn <span class="required">*</span></label>
                    <input type="number" 
                           id="so_ngay_muon" 
                           name="so_ngay_muon" 
                           min="1" 
                           max="30" 
                           value="<?php echo isset($old_data['so_ngay_muon']) ? htmlspecialchars($old_data['so_ngay_muon'], ENT_QUOTES, 'UTF-8') : ''; ?>" 
                           required>
                    <small style="color: #666; font-size: 12px; margin-top: 5px; display: block;">Từ 1 đến 30 ngày</small>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-submit">Tạo phiếu mượn</button>
                    <button type="reset" class="btn btn-reset">Nhập lại</button>
                </div>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="return_form.php" class="btn-link">📤 Trả sách</a>
            </div>
        </div>
    </div>
</body>
</html>
