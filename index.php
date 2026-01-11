<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý thư viện - Trang chủ</title>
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
            padding: 40px 20px;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .exercise-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .exercise-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            border-left: 4px solid #667eea;
            transition: all 0.3s;
        }
        
        .exercise-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .exercise-card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .exercise-card ul {
            list-style: none;
            padding-left: 0;
        }
        
        .exercise-card li {
            margin-bottom: 10px;
        }
        
        .exercise-card a {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .exercise-card a:hover {
            background: #667eea;
            color: white;
        }
        
        .exercise-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Hệ thống Quản lý Thư viện</h1>
            <p>Lab06 - Bài tập PHP cơ bản</p>
        </div>
        
        <div class="content">
            <div class="exercise-grid">
                <div class="exercise-card">
                    <span class="exercise-badge">Bài 1 & 2 - Cơ bản</span>
                    <h2>📋 Đăng ký thành viên & Quản lý sách</h2>
                    <ul>
                        <li><a href="bail/register_member.php">Đăng ký thẻ thư viện</a></li>
                        <li><a href="bail/add_book.php">Thêm sách vào kho</a></li>
                        <li><a href="bail/list_books.php">Danh sách sách</a></li>
                    </ul>
                </div>
                
                <div class="exercise-card">
                    <span class="exercise-badge">Bài 3</span>
                    <h2>📖 Phiếu mượn/trả sách</h2>
                    <ul>
                        <li><a href="bai3/borrow_form.php">Tạo phiếu mượn sách</a></li>
                        <li><a href="bai3/return_form.php">Trả sách</a></li>
                    </ul>
                </div>
                
                <div class="exercise-card">
                    <span class="exercise-badge">Bài 4</span>
                    <h2>🧾 Hóa đơn bán hàng</h2>
                    <ul>
                        <li><a href="bai4/invoice_form.php">Tạo hóa đơn bán hàng</a></li>
                    </ul>
                </div>
                
                <div class="exercise-card">
                    <span class="exercise-badge">Bài 5</span>
                    <h2>🔍 Tìm kiếm & Lọc dữ liệu</h2>
                    <ul>
                        <li><a href="bai5/search.php">Tìm kiếm sách</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
