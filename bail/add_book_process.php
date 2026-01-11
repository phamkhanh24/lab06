<?php
session_start();

// Kiểm tra xem có dữ liệu từ form không (từ session)
if (!isset($_SESSION['book_data'])) {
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
                background: #f5576c;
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
            <p>Vui lòng điền form thêm sách trước.</p>
            <a href="add_book.php">Quay lại form thêm sách</a>
        </div>
    </body>
    </html>
    ');
}

// Lấy dữ liệu từ session
$book_data = $_SESSION['book_data'];
$ma_sach = trim($book_data['ma_sach'] ?? '');
$ten_sach = trim($book_data['ten_sach'] ?? '');
$tac_gia = trim($book_data['tac_gia'] ?? '');
$nam_xuat_ban = $book_data['nam_xuat_ban'] ?? '';
$the_loai = $book_data['the_loai'] ?? '';
$so_luong = (int)($book_data['so_luong'] ?? 0);

// Xóa session sau khi lấy dữ liệu
unset($_SESSION['book_data']);

// Validation lại
$errors = [];
if (empty($ma_sach)) $errors[] = "Mã sách không được để trống";
if (empty($ten_sach)) $errors[] = "Tên sách không được để trống";
if (empty($tac_gia)) $errors[] = "Tác giả không được để trống";
if (empty($nam_xuat_ban)) {
    $errors[] = "Năm xuất bản không được để trống";
} else {
    $current_year = (int)date('Y');
    $year = (int)$nam_xuat_ban;
    if ($year < 1900 || $year > $current_year) {
        $errors[] = "Năm xuất bản không hợp lệ";
    }
}
if (empty($the_loai)) $errors[] = "Thể loại không được để trống";
if ($so_luong < 0) $errors[] = "Số lượng không hợp lệ";

// Kiểm tra trùng mã sách
$books_file = 'data/books.json';
if (file_exists($books_file)) {
    $books = json_decode(file_get_contents($books_file), true) ?? [];
    foreach ($books as $book) {
        if ($book['ma_sach'] === $ma_sach) {
            $errors[] = "Mã sách đã tồn tại";
            break;
        }
    }
}

if (!empty($errors)) {
    header('Location: add_book.php');
    exit;
}

// Tạo thư mục data nếu chưa có
if (!file_exists('data')) {
    mkdir('data', 0777, true);
}

// Đọc dữ liệu sách hiện có
$books = [];
if (file_exists($books_file)) {
    $books = json_decode(file_get_contents($books_file), true) ?? [];
}

// Thêm sách mới
$new_book = [
    'ma_sach' => $ma_sach,
    'ten_sach' => $ten_sach,
    'tac_gia' => $tac_gia,
    'nam_xuat_ban' => (int)$nam_xuat_ban,
    'the_loai' => $the_loai,
    'so_luong' => $so_luong
];

$books[] = $new_book;

// Lưu vào file JSON
file_put_contents($books_file, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Chuyển hướng đến trang danh sách
header('Location: list_books.php?success=1');
exit;
