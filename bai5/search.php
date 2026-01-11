<?php
// Xử lý GET request
$kw = trim($_GET['kw'] ?? '');
$category = $_GET['category'] ?? 'all';
$year_from = $_GET['year_from'] ?? '';
$year_to = $_GET['year_to'] ?? '';
$price_from = $_GET['price_from'] ?? '';
$price_to = $_GET['price_to'] ?? '';

// Đọc dữ liệu sách
$books_file = '../bail/data/books.json';
$all_books = [];
if (file_exists($books_file)) {
    $all_books = json_decode(file_get_contents($books_file), true) ?? [];
}

// Lọc dữ liệu
$filtered_books = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && (isset($_GET['kw']) || isset($_GET['category']) || isset($_GET['year_from']) || isset($_GET['year_to']) || isset($_GET['price_from']) || isset($_GET['price_to']))) {
    foreach ($all_books as $book) {
        $match = true;
        
        // Lọc theo từ khóa
        if (!empty($kw)) {
            $kw_lower = mb_strtolower($kw, 'UTF-8');
            $ten_sach = mb_strtolower($book['ten_sach'] ?? '', 'UTF-8');
            $tac_gia = mb_strtolower($book['tac_gia'] ?? '', 'UTF-8');
            $ma_sach = mb_strtolower($book['ma_sach'] ?? '', 'UTF-8');
            
            if (strpos($ten_sach, $kw_lower) === false && 
                strpos($tac_gia, $kw_lower) === false && 
                strpos($ma_sach, $kw_lower) === false) {
                $match = false;
            }
        }
        
        // Lọc theo thể loại
        if ($category !== 'all' && ($book['the_loai'] ?? '') !== $category) {
            $match = false;
        }
        
        // Lọc theo năm xuất bản
        if (!empty($year_from)) {
            $year = (int)($book['nam_xuat_ban'] ?? 0);
            if ($year < (int)$year_from) {
                $match = false;
            }
        }
        
        if (!empty($year_to)) {
            $year = (int)($book['nam_xuat_ban'] ?? 0);
            if ($year > (int)$year_to) {
                $match = false;
            }
        }
        
        // Lọc theo giá (nếu có trường giá trong dữ liệu)
        // Giả sử không có trường giá, bỏ qua phần này
        // Nếu cần có thể thêm vào sau
        
        if ($match) {
            $filtered_books[] = $book;
        }
    }
} else {
    // Nếu không có điều kiện tìm kiếm, hiển thị tất cả
    $filtered_books = $all_books;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm sách</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 40px;
        }
        
        .search-form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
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
            border-color: #a8edea;
            box-shadow: 0 0 0 3px rgba(168, 237, 234, 0.1);
        }
        
        .year-range {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .btn-search {
            padding: 14px 35px;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(168, 237, 234, 0.4);
        }
        
        .results-section {
            margin-top: 30px;
        }
        
        .results-header {
            margin-bottom: 20px;
            color: #333;
            font-size: 20px;
            font-weight: 600;
        }
        
        .empty-message {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-message-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        
        .books-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .books-table thead {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #333;
        }
        
        .books-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        .books-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .books-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .books-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-low {
            background: #fee;
            color: #c0392b;
        }
        
        .badge-ok {
            background: #efe;
            color: #27ae60;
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
            <h1>🔍 Tìm kiếm và lọc sách</h1>
            <p>Tìm kiếm sách trong kho thư viện</p>
        </div>
        
        <div class="content">
            <form method="GET" action="" class="search-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="kw">Từ khóa</label>
                        <input type="text" 
                               id="kw" 
                               name="kw" 
                               value="<?php echo htmlspecialchars($kw, ENT_QUOTES, 'UTF-8'); ?>" 
                               placeholder="Tên sách, tác giả, mã sách...">
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Thể loại</label>
                        <select id="category" name="category">
                            <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                            <option value="Giáo trình" <?php echo $category === 'Giáo trình' ? 'selected' : ''; ?>>Giáo trình</option>
                            <option value="Kỹ năng" <?php echo $category === 'Kỹ năng' ? 'selected' : ''; ?>>Kỹ năng</option>
                            <option value="Văn học" <?php echo $category === 'Văn học' ? 'selected' : ''; ?>>Văn học</option>
                            <option value="Khoa học" <?php echo $category === 'Khoa học' ? 'selected' : ''; ?>>Khoa học</option>
                            <option value="Khác" <?php echo $category === 'Khác' ? 'selected' : ''; ?>>Khác</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Năm xuất bản</label>
                        <div class="year-range">
                            <input type="number" 
                                   name="year_from" 
                                   value="<?php echo htmlspecialchars($year_from, ENT_QUOTES, 'UTF-8'); ?>" 
                                   placeholder="Từ năm"
                                   min="1900"
                                   max="<?php echo date('Y'); ?>">
                            <input type="number" 
                                   name="year_to" 
                                   value="<?php echo htmlspecialchars($year_to, ENT_QUOTES, 'UTF-8'); ?>" 
                                   placeholder="Đến năm"
                                   min="1900"
                                   max="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-search">🔍 Tìm kiếm</button>
            </form>
            
            <div class="results-section">
                <?php if (isset($_GET['kw']) || isset($_GET['category']) || isset($_GET['year_from']) || isset($_GET['year_to'])): ?>
                    <div class="results-header">
                        Kết quả tìm kiếm: <?php echo count($filtered_books); ?> sách
                    </div>
                    
                    <?php if (empty($filtered_books)): ?>
                        <div class="empty-message">
                            <div class="empty-message-icon">📚</div>
                            <h2>Không tìm thấy kết quả</h2>
                            <p>Vui lòng thử lại với từ khóa hoặc bộ lọc khác</p>
                        </div>
                    <?php else: ?>
                        <table class="books-table">
                            <thead>
                                <tr>
                                    <th>Mã sách</th>
                                    <th>Tên sách</th>
                                    <th>Tác giả</th>
                                    <th>Năm xuất bản</th>
                                    <th>Thể loại</th>
                                    <th>Số lượng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filtered_books as $book): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($book['ma_sach'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($book['ten_sach'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($book['tac_gia'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($book['nam_xuat_ban'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($book['the_loai'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <?php
                                    $so_luong = (int)($book['so_luong'] ?? 0);
                                    $badge_class = $so_luong > 0 ? 'badge-ok' : 'badge-low';
                                    ?>
                                    <td><span class="badge <?php echo $badge_class; ?>"><?php echo $so_luong; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-message">
                        <div class="empty-message-icon">🔍</div>
                        <h2>Nhập thông tin tìm kiếm</h2>
                        <p>Vui lòng điền form phía trên để tìm kiếm sách</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="../bail/list_books.php" class="btn-link">📚 Xem tất cả sách</a>
                <a href="../bail/add_book.php" class="btn-link">➕ Thêm sách</a>
            </div>
        </div>
    </div>
</body>
</html>
