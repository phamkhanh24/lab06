<?php
session_start();

// Kiểm tra xem có dữ liệu từ form không (từ session)
if (!isset($_SESSION['form_data'])) {
    die('
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <title>Lỗi truy cập</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: #f5f5f5;
            }
            .error-box {
                background: white;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-align: center;
            }
            .error-box h1 { color: #e74c3c; margin-bottom: 20px; }
            .error-box a {
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background: #667eea;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h1>⚠️ Lỗi truy cập</h1>
            <p>Bạn không thể truy cập trực tiếp trang này.</p>
            <p>Vui lòng điền form đăng ký trước.</p>
            <a href="register_member.php">Quay lại form đăng ký</a>
        </div>
    </body>
    </html>
    ');
}

// Lấy dữ liệu từ session
$form_data = $_SESSION['form_data'];
$ho_ten = trim($form_data['ho_ten'] ?? '');
$email = trim($form_data['email'] ?? '');
$so_dien_thoai = trim($form_data['so_dien_thoai'] ?? '');
$ngay_sinh = $form_data['ngay_sinh'] ?? '';
$gioi_tinh = $form_data['gioi_tinh'] ?? '';
$dia_chi = trim($form_data['dia_chi'] ?? '');

// Xóa session sau khi lấy dữ liệu
unset($_SESSION['form_data']);

// Validation lại
$errors = [];
if (empty($ho_ten)) $errors[] = "Họ tên không được để trống";
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email không hợp lệ";
if (empty($so_dien_thoai) || !preg_match('/^\d{9,11}$/', $so_dien_thoai)) $errors[] = "Số điện thoại không hợp lệ";
if (empty($ngay_sinh)) $errors[] = "Ngày sinh không được để trống";
if (empty($gioi_tinh)) $errors[] = "Giới tính không được để trống";

if (!empty($errors)) {
    header('Location: register_member.php');
    exit;
}

// Tạo thư mục data nếu chưa có
if (!file_exists('data')) {
    mkdir('data', 0777, true);
}

// Lưu vào CSV
$csv_file = 'data/members.csv';
$csv_line = [
    $ho_ten,
    $email,
    $so_dien_thoai,
    $ngay_sinh,
    $gioi_tinh,
    $dia_chi
];

// Mở file để ghi (append mode)
$fp = fopen($csv_file, 'a');
if ($fp) {
    // Ghi header nếu file mới
    if (filesize($csv_file) == 0) {
        fputcsv($fp, ['Họ tên', 'Email', 'Số điện thoại', 'Ngày sinh', 'Giới tính', 'Địa chỉ']);
    }
    fputcsv($fp, $csv_line);
    fclose($fp);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký thành công</title>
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
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .success-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        .content {
            padding: 40px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .info-table tr {
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-table tr:last-child {
            border-bottom: none;
        }
        
        .info-table td {
            padding: 15px 0;
            font-size: 15px;
        }
        
        .info-table td:first-child {
            font-weight: 600;
            color: #555;
            width: 180px;
        }
        
        .info-table td:last-child {
            color: #333;
        }
        
        .button-group {
            text-align: center;
            margin-top: 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #95a5a6;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">✅</div>
            <h1>Đăng ký thành công!</h1>
            <p>Thông tin của bạn đã được lưu vào hệ thống</p>
        </div>
        
        <div class="content">
            <table class="info-table">
                <tr>
                    <td>Họ tên:</td>
                    <td><?php echo htmlspecialchars($ho_ten, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Email:</td>
                    <td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Số điện thoại:</td>
                    <td><?php echo htmlspecialchars($so_dien_thoai, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Ngày sinh:</td>
                    <td><?php echo htmlspecialchars($ngay_sinh, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Giới tính:</td>
                    <td><?php echo htmlspecialchars($gioi_tinh, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Địa chỉ:</td>
                    <td><?php echo !empty($dia_chi) ? htmlspecialchars($dia_chi, ENT_QUOTES, 'UTF-8') : '<em style="color: #999;">Không có</em>'; ?></td>
                </tr>
            </table>
            
            <div class="button-group">
                <a href="register_member.php" class="btn">Đăng ký thêm</a>
                <a href="../bai2/list_books.php" class="btn btn-secondary">Xem danh sách sách</a>
            </div>
        </div>
    </div>
</body>
</html>
