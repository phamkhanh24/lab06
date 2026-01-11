<?php
session_start();

// Kiểm tra xem có dữ liệu từ form không (từ session)
if (!isset($_SESSION['borrow_data'])) {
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
                background: #4facfe;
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
            <p>Vui lòng điền form mượn sách trước.</p>
            <a href="borrow_form.php">Quay lại form mượn sách</a>
        </div>
    </body>
    </html>
    ');
}

// Lấy dữ liệu từ session
$borrow_data = $_SESSION['borrow_data'];
$ma_thanh_vien = trim($borrow_data['ma_thanh_vien'] ?? '');
$ma_sach = trim($borrow_data['ma_sach'] ?? '');
$ngay_muon = $borrow_data['ngay_muon'] ?? '';
$so_ngay_muon = (int)($borrow_data['so_ngay_muon'] ?? 0);

// Xóa session sau khi lấy dữ liệu
unset($_SESSION['borrow_data']);

// Validation lại
$errors = [];
if (empty($ma_thanh_vien)) $errors[] = "Mã thành viên không được để trống";
if (empty($ma_sach)) $errors[] = "Mã sách không được để trống";
if (empty($ngay_muon)) $errors[] = "Ngày mượn không được để trống";
if ($so_ngay_muon < 1 || $so_ngay_muon > 30) $errors[] = "Số ngày mượn không hợp lệ";

// Kiểm tra mã thành viên (email - cột thứ 2, index 1)
$members_file = '../bail/data/members.csv';
$member_exists = false;
if (file_exists($members_file)) {
    $fp = fopen($members_file, 'r');
    if ($fp) {
        fgetcsv($fp); // Bỏ header
        while (($row = fgetcsv($fp)) !== FALSE) {
            if (!empty($row) && isset($row[1]) && trim($row[1]) === $ma_thanh_vien) {
                $member_exists = true;
                break;
            }
        }
        fclose($fp);
    }
}
if (!$member_exists) {
    $errors[] = "Mã thành viên không tồn tại";
}

// Kiểm tra mã sách và số lượng
$books_file = '../bail/data/books.json';
$book_exists = false;
$book_index = -1;
if (file_exists($books_file)) {
    $books = json_decode(file_get_contents($books_file), true) ?? [];
    foreach ($books as $index => $book) {
        if ($book['ma_sach'] === $ma_sach) {
            $book_exists = true;
            $book_index = $index;
            if ((int)($book['so_luong'] ?? 0) <= 0) {
                $errors[] = "Số lượng sách không đủ";
            }
            break;
        }
    }
}
if (!$book_exists) {
    $errors[] = "Mã sách không tồn tại";
}

if (!empty($errors)) {
    header('Location: borrow_form.php');
    exit;
}

// Tạo thư mục data nếu chưa có
if (!file_exists('../bail/data')) {
    mkdir('../bail/data', 0777, true);
}

// Đọc dữ liệu phiếu mượn hiện có
$borrows_file = '../bail/data/borrows.json';
$borrows = [];
if (file_exists($borrows_file)) {
    $borrows = json_decode(file_get_contents($borrows_file), true) ?? [];
}

// Tạo mã phiếu mượn (tự động tăng)
$ma_phieu = 'PH' . str_pad(count($borrows) + 1, 6, '0', STR_PAD_LEFT);

// Tính hạn trả
$ngay_muon_obj = new DateTime($ngay_muon);
$ngay_muon_obj->modify('+' . $so_ngay_muon . ' days');
$han_tra = $ngay_muon_obj->format('Y-m-d');

// Thêm phiếu mượn mới
$new_borrow = [
    'ma_phieu' => $ma_phieu,
    'ma_tv' => $ma_thanh_vien,
    'ma_sach' => $ma_sach,
    'ngay_muon' => $ngay_muon,
    'han_tra' => $han_tra,
    'trang_thai' => 'Đang mượn'
];

$borrows[] = $new_borrow;

// Lưu vào file JSON
file_put_contents($borrows_file, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Giảm số lượng sách trong kho
$books[$book_index]['so_luong'] = (int)$books[$book_index]['so_luong'] - 1;
file_put_contents($books_file, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Chuyển hướng đến trang kết quả
header('Location: borrow_result.php?ma_phieu=' . urlencode($ma_phieu));
exit;
