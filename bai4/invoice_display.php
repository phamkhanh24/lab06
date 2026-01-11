<?php
$filename = $_GET['file'] ?? '';

if (empty($filename) || !preg_match('/^invoice_\d+\.json$/', $filename)) {
    header('Location: invoice_form.php');
    exit;
}

$filepath = 'data/invoices/' . $filename;
if (!file_exists($filepath)) {
    header('Location: invoice_form.php');
    exit;
}

$invoice_data = json_decode(file_get_contents($filepath), true);
if (!$invoice_data) {
    header('Location: invoice_form.php');
    exit;
}

// Format số tiền VND
function formatVND($amount) {
    return number_format($amount, 0, ',', '.') . ' đ';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn bán hàng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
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
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .header .invoice-number {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .info-section {
            margin-bottom: 30px;
        }
        
        .info-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-table td {
            padding: 10px 0;
            font-size: 15px;
        }
        
        .info-table td:first-child {
            font-weight: 600;
            color: #555;
            width: 180px;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .products-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .products-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        .products-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .products-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .products-table .text-right {
            text-align: right;
        }
        
        .summary-section {
            margin-top: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 16px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
            margin-top: 10px;
            padding-top: 20px;
        }
        
        .summary-label {
            font-weight: 600;
            color: #555;
        }
        
        .summary-value {
            font-weight: 600;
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
            <h1>🧾 HÓA ĐƠN BÁN HÀNG</h1>
            <div class="invoice-number">Mã hóa đơn: <?php echo htmlspecialchars($filename, ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
        
        <div class="content">
            <div class="info-section">
                <h3>Thông tin khách hàng</h3>
                <table class="info-table">
                    <tr>
                        <td>Họ tên:</td>
                        <td><?php echo htmlspecialchars($invoice_data['thong_tin_khach']['ho_ten'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td><?php echo !empty($invoice_data['thong_tin_khach']['email']) ? htmlspecialchars($invoice_data['thong_tin_khach']['email'], ENT_QUOTES, 'UTF-8') : '<em style="color: #999;">Không có</em>'; ?></td>
                    </tr>
                    <tr>
                        <td>Số điện thoại:</td>
                        <td><?php echo htmlspecialchars($invoice_data['thong_tin_khach']['so_dien_thoai'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <td>Ngày tạo:</td>
                        <td><?php echo htmlspecialchars($invoice_data['ngay_tao'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="info-section">
                <h3>Danh sách hàng hóa</h3>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Mặt hàng</th>
                            <th class="text-right">SL</th>
                            <th class="text-right">Đơn giá</th>
                            <th class="text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoice_data['danh_sach_hang'] as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['ten_hang'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-right"><?php echo number_format($product['so_luong'], 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo formatVND($product['don_gia']); ?></td>
                            <td class="text-right"><strong><?php echo formatVND($product['thanh_tien']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="summary-section">
                <div class="summary-row">
                    <span class="summary-label">Tạm tính:</span>
                    <span class="summary-value"><?php echo formatVND($invoice_data['tam_tinh']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Giảm giá (<?php echo $invoice_data['giam_gia']; ?>%):</span>
                    <span class="summary-value" style="color: #e74c3c;">-<?php echo formatVND($invoice_data['tien_giam_gia']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">VAT (<?php echo $invoice_data['vat']; ?>%):</span>
                    <span class="summary-value"><?php echo formatVND($invoice_data['tien_vat']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Tổng thanh toán:</span>
                    <span class="summary-value"><?php echo formatVND($invoice_data['tong_thanh_toan']); ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Phương thức thanh toán:</span>
                    <span class="summary-value"><?php echo htmlspecialchars($invoice_data['phuong_thuc_thanh_toan'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            </div>
            
            <div class="button-group">
                <a href="invoice_form.php" class="btn">Tạo hóa đơn mới</a>
                <a href="../bai5/search.php" class="btn btn-secondary">Tìm kiếm sách</a>
            </div>
        </div>
    </div>
</body>
</html>
