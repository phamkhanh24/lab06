<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sách</title>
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
            max-width: 1200px;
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
        
        .content {
            padding: 40px;
        }
        
        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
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
        
        .action-buttons {
            text-align: center;
            margin-top: 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin: 0 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        }
        
        .btn-secondary {
            background: #3498db;
        }
        
        .btn-secondary:hover {
            background: #2980b9;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Danh sách sách trong kho</h1>
            <p>Quản lý kho sách thư viện</p>
        </div>
        
        <div class="content">
            <?php
            if (isset($_GET['success']) && $_GET['success'] == '1') {
                echo '<div class="success-message">✅ Thêm sách thành công!</div>';
            }
            
            $books_file = 'data/books.json';
            $books = [];
            
            if (file_exists($books_file)) {
                $books = json_decode(file_get_contents($books_file), true) ?? [];
            }
            
            if (empty($books)) {
                echo '<div class="empty-message">';
                echo '<div class="empty-message-icon">📖</div>';
                echo '<h2>Chưa có sách nào trong kho</h2>';
                echo '<p>Vui lòng thêm sách vào hệ thống</p>';
                echo '</div>';
            } else {
                echo '<table class="books-table">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Mã sách</th>';
                echo '<th>Tên sách</th>';
                echo '<th>Tác giả</th>';
                echo '<th>Năm xuất bản</th>';
                echo '<th>Thể loại</th>';
                echo '<th>Số lượng</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($books as $book) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($book['ma_sach'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . htmlspecialchars($book['ten_sach'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . htmlspecialchars($book['tac_gia'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . htmlspecialchars($book['nam_xuat_ban'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . htmlspecialchars($book['the_loai'] ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
                    $so_luong = (int)($book['so_luong'] ?? 0);
                    $badge_class = $so_luong > 0 ? 'badge-ok' : 'badge-low';
                    echo '<td><span class="badge ' . $badge_class . '">' . $so_luong . '</span></td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
            }
            ?>
            
            <div class="action-buttons">
                <a href="add_book.php" class="btn">➕ Thêm sách mới</a>
                <a href="register_member.php" class="btn btn-secondary">👤 Đăng ký thành viên</a>
            </div>
        </div>
    </div>
</body>
</html>
