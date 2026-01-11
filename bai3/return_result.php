<?php
$ma_phieu = $_GET['ma_phieu'] ?? '';
$ngay_tra = $_GET['ngay_tra'] ?? '';

if (empty($ma_phieu)) {
    header('Location: return_form.php');
    exit;
}

// Đọc thông tin phiếu mượn
$borrows_file = '../bail/data/borrows.json';
$borrow_info = null;

if (file_exists($borrows_file)) {
    $borrows = json_decode(file_get_contents($borrows_file), true) ?? [];
    foreach ($borrows as $borrow) {
        if ($borrow['ma_phieu'] === $ma_phieu) {
            $borrow_info = $borrow;
            break;
        }
    }
}

if (!$borrow_info) {
    header('Location: return_form.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trả sách thành công</title>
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
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(250, 112, 154, 0.4);
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">✅</div>
            <h1>Trả sách thành công!</h1>
            <p>Sách đã được trả về thư viện</p>
        </div>
        
        <div class="content">
            <h2 style="margin-bottom: 20px; color: #333;">Tóm tắt phiếu mượn:</h2>
            <table class="info-table">
                <tr>
                    <td>Mã phiếu:</td>
                    <td><strong><?php echo htmlspecialchars($borrow_info['ma_phieu'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                </tr>
                <tr>
                    <td>Mã thành viên:</td>
                    <td><?php echo htmlspecialchars($borrow_info['ma_tv'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Mã sách:</td>
                    <td><?php echo htmlspecialchars($borrow_info['ma_sach'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Ngày mượn:</td>
                    <td><?php echo htmlspecialchars($borrow_info['ngay_muon'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Hạn trả:</td>
                    <td><?php echo htmlspecialchars($borrow_info['han_tra'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Ngày trả:</td>
                    <td><strong style="color: #27ae60;"><?php echo htmlspecialchars($ngay_tra, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                </tr>
                <tr>
                    <td>Trạng thái:</td>
                    <td><span class="status-badge"><?php echo htmlspecialchars($borrow_info['trang_thai'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                </tr>
            </table>
            
            <div class="button-group">
                <a href="return_form.php" class="btn">Trả sách khác</a>
                <a href="borrow_form.php" class="btn">Mượn sách</a>
            </div>
        </div>
    </div>
</body>
</html>
