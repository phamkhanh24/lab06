<?php
session_start();

// Kiểm tra xem có dữ liệu từ form không (từ session)
if (!isset($_SESSION['return_data'])) {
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
                background: #fa709a;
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
            <p>Vui lòng điền form trả sách trước.</p>
            <a href="return_form.php">Quay lại form trả sách</a>
        </div>
    </body>
    </html>
    ');
}

// Lấy dữ liệu từ session
$return_data = $_SESSION['return_data'];
$ma_phieu = trim($return_data['ma_phieu'] ?? '');
$ma_thanh_vien = trim($return_data['ma_thanh_vien'] ?? '');
$ma_sach = trim($return_data['ma_sach'] ?? '');
$ngay_tra = $return_data['ngay_tra'] ?? '';

// Xóa session sau khi lấy dữ liệu
unset($_SESSION['return_data']);

// Validation đã được làm ở form, nhưng vẫn kiểm tra lại
$errors = [];
$use_slip_id = !empty($ma_phieu);
$use_member_book = !empty($ma_thanh_vien) && !empty($ma_sach);

if (!$use_slip_id && !$use_member_book) {
    $errors[] = "Thiếu thông tin tìm kiếm";
}

if (empty($ngay_tra)) {
    $errors[] = "Ngày trả không được để trống";
}

// Tìm phiếu mượn
$borrows_file = '../bail/data/borrows.json';
$borrow_found = false;
$borrow_index = -1;
$borrow_info = null;

if (file_exists($borrows_file) && empty($errors)) {
    $borrows = json_decode(file_get_contents($borrows_file), true) ?? [];
    foreach ($borrows as $index => $borrow) {
        $match = false;
        if ($use_slip_id && $borrow['ma_phieu'] === $ma_phieu) {
            $match = true;
        } elseif ($use_member_book && 
                 $borrow['ma_tv'] === $ma_thanh_vien && 
                 $borrow['ma_sach'] === $ma_sach) {
            $match = true;
        }
        
        if ($match) {
            if ($borrow['trang_thai'] !== 'Đang mượn') {
                $errors[] = "Phiếu mượn đã được trả";
            } else {
                $borrow_found = true;
                $borrow_index = $index;
                $borrow_info = $borrow;
            }
            break;
        }
    }
}

if (!$borrow_found && empty($errors)) {
    $errors[] = "Không tìm thấy phiếu mượn";
}

if (!empty($errors)) {
    header('Location: return_form.php');
    exit;
}

// Cập nhật trạng thái phiếu mượn
$borrows[$borrow_index]['trang_thai'] = 'Đã trả';
file_put_contents($borrows_file, json_encode($borrows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Tăng số lượng sách trong kho
$books_file = '../bail/data/books.json';
if (file_exists($books_file)) {
    $books = json_decode(file_get_contents($books_file), true) ?? [];
    foreach ($books as $index => $book) {
        if ($book['ma_sach'] === $borrow_info['ma_sach']) {
            $books[$index]['so_luong'] = (int)$books[$index]['so_luong'] + 1;
            break;
        }
    }
    file_put_contents($books_file, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Chuyển hướng đến trang kết quả
header('Location: return_result.php?ma_phieu=' . urlencode($borrow_info['ma_phieu']) . '&ngay_tra=' . urlencode($ngay_tra));
exit;
