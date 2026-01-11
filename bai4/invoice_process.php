<?php
session_start();

// Kiểm tra xem có dữ liệu từ form không (từ session)
if (!isset($_SESSION['invoice_data'])) {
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
            <p>Vui lòng điền form tạo hóa đơn trước.</p>
            <a href="invoice_form.php">Quay lại form hóa đơn</a>
        </div>
    </body>
    </html>
    ');
}

// Lấy dữ liệu từ session
$form_data = $_SESSION['invoice_data'];
$ho_ten = trim($form_data['ho_ten'] ?? '');
$email = trim($form_data['email'] ?? '');
$so_dien_thoai = trim($form_data['so_dien_thoai'] ?? '');

// Lấy dữ liệu sản phẩm từ session
$products = [];
foreach ($form_data['products'] as $i => $product) {
    $ten_hang = trim($product['ten_hang'] ?? '');
    $so_luong = (float)($product['so_luong'] ?? 0);
    $don_gia = (float)($product['don_gia'] ?? 0);
    
    if (!empty($ten_hang) && $so_luong > 0 && $don_gia > 0) {
        $products[] = [
            'ten_hang' => $ten_hang,
            'so_luong' => $so_luong,
            'don_gia' => $don_gia,
            'thanh_tien' => $so_luong * $don_gia
        ];
    }
}

$giam_gia = (float)($form_data['giam_gia'] ?? 0);
$vat = (float)($form_data['vat'] ?? 0);
$phuong_thuc = $form_data['phuong_thuc'] ?? '';

// Xóa session sau khi lấy dữ liệu
unset($_SESSION['invoice_data']);

// Validation lại
$errors = [];
if (empty($ho_ten)) $errors[] = "Họ tên không được để trống";
if (empty($so_dien_thoai)) $errors[] = "Số điện thoại không được để trống";
if (count($products) < 1) $errors[] = "Cần ít nhất 1 sản phẩm hợp lệ";
if ($giam_gia < 0 || $giam_gia > 30) $errors[] = "Giảm giá không hợp lệ";
if ($vat < 0 || $vat > 15) $errors[] = "VAT không hợp lệ";
if (empty($phuong_thuc)) $errors[] = "Phương thức thanh toán không được để trống";

if (!empty($errors)) {
    header('Location: invoice_form.php');
    exit;
}

// Tính toán
$tam_tinh = 0;
foreach ($products as $product) {
    $tam_tinh += $product['thanh_tien'];
}

$tien_giam_gia = $tam_tinh * ($giam_gia / 100);
$tien_sau_giam = $tam_tinh - $tien_giam_gia;
$tien_vat = $tien_sau_giam * ($vat / 100);
$tong_thanh_toan = $tien_sau_giam + $tien_vat;

// Tạo thư mục data/invoices nếu chưa có
if (!file_exists('data/invoices')) {
    mkdir('data/invoices', 0777, true);
}

// Tạo dữ liệu hóa đơn
$invoice_data = [
    'thong_tin_khach' => [
        'ho_ten' => $ho_ten,
        'email' => $email,
        'so_dien_thoai' => $so_dien_thoai
    ],
    'danh_sach_hang' => $products,
    'tam_tinh' => $tam_tinh,
    'giam_gia' => $giam_gia,
    'tien_giam_gia' => $tien_giam_gia,
    'vat' => $vat,
    'tien_vat' => $tien_vat,
    'tong_thanh_toan' => $tong_thanh_toan,
    'phuong_thuc_thanh_toan' => $phuong_thuc,
    'ngay_tao' => date('Y-m-d H:i:s')
];

// Lưu vào file
$timestamp = time();
$filename = 'data/invoices/invoice_' . $timestamp . '.json';
file_put_contents($filename, json_encode($invoice_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Chuyển hướng đến trang hiển thị hóa đơn
header('Location: invoice_display.php?file=' . urlencode(basename($filename)));
exit;
