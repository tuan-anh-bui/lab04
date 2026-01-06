<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6A - Quản lý thư viện</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        h1 {
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            color: white;
            padding: 25px;
            margin: 0;
            text-align: center;
            font-size: 24px;
        }
        .form-container {
            padding: 25px;
            background: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        textarea {
            width: 100%;
            min-height: 120px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            font-family: monospace;
            resize: vertical;
            transition: border-color 0.3s;
        }
        textarea:focus {
            outline: none;
            border-color: #4CAF50;
        }
        input[type="text"] {
            width: 100%;
            max-width: 400px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #4CAF50;
        }
        input[type="checkbox"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        button {
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }
        button:active {
            transform: translateY(0);
        }
        .example {
            margin-top: 10px;
            font-size: 12px;
            color: #666;
            font-style: italic;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .section {
            margin: 20px 0;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #4CAF50;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .error {
            color: #d32f2f;
            font-weight: bold;
            padding: 15px;
            background: #ffebee;
            border-left: 4px solid #d32f2f;
            border-radius: 4px;
            margin: 20px 0;
        }
        .stat {
            display: inline-block;
            margin: 10px 20px 10px 0;
            padding: 12px 18px;
            background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%);
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat strong {
            color: #2E7D32;
        }
        .available {
            color: #2e7d32;
            font-weight: bold;
        }
        .out-of-stock {
            color: #d32f2f;
            font-weight: bold;
        }
        .result-container {
            padding: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 6A: Quản lý thư viện mini</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="data">Dữ liệu sách (định dạng: Mã sách-Tên sách-Số lượng; ...):</label>
                    <textarea name="data" id="data" required placeholder="B001-Intro to PHP-2;B002-Web Programming-5;B003-Database Basics-1"><?php echo isset($_POST['data']) && !empty(trim($_POST['data'])) ? htmlspecialchars($_POST['data']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="q">Tìm kiếm theo tên sách:</label>
                    <input type="text" name="q" id="q" value="<?php echo isset($_POST['q']) ? htmlspecialchars($_POST['q']) : ''; ?>" placeholder="Nhập từ khóa tìm kiếm...">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="sort_qty" <?php echo isset($_POST['sort_qty']) ? 'checked' : ''; ?>>
                        Sắp xếp số lượng giảm dần
                    </label>
                </div>
                
                <button type="submit">Xử lý & Hiển thị</button>
                <div class="example">
                    💡 Ví dụ: B001-Intro to PHP-2;B002-Web Programming-5 (phân cách bằng dấu ;)
                </div>
            </form>
        </div>
        
        <div class="result-container">
            <?php
            require_once "Book.php";
            
            // Hàm helper để escape HTML
            function h($s) {
                return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data'])) {
                $rawData = trim($_POST['data']);
                $searchQuery = isset($_POST['q']) ? trim($_POST['q']) : '';
                $sortQty = isset($_POST['sort_qty']);
                
                // Parse chuỗi thành mảng Book
                $books = [];
                if (!empty($rawData)) {
                    $records = explode(';', $rawData);
                    
                    foreach ($records as $record) {
                        $record = trim($record);
                        if (empty($record)) continue;
                        
                        $parts = explode('-', $record);
                        if (count($parts) === 3) {
                            $bookId = trim($parts[0]);
                            $title = trim($parts[1]);
                            $qtyStr = trim($parts[2]);
                            
                            // Kiểm tra qty hợp lệ
                            if (is_numeric($qtyStr)) {
                                $qty = intval($qtyStr);
                                if ($qty >= 0) {
                                    $books[] = new Book($bookId, $title, $qty);
                                }
                            }
                        }
                    }
                }
                
                // Kiểm tra nếu danh sách rỗng
                if (empty($books)) {
                    echo '<div class="error">⚠️ Không có dữ liệu hợp lệ. Vui lòng kiểm tra lại định dạng nhập liệu.</div>';
                } else {
                    // Tìm kiếm theo Title (không phân biệt hoa thường)
                    if (!empty($searchQuery)) {
                        $books = array_filter($books, function($book) use ($searchQuery) {
                            return stripos($book->getTitle(), $searchQuery) !== false;
                        });
                        $books = array_values($books); // Re-index array
                    }
                    
                    // Sắp xếp theo Qty giảm dần nếu được chọn
                    if ($sortQty) {
                        usort($books, function($a, $b) {
                            return $b->getQty() <=> $a->getQty();
                        });
                    }
                    
                    // Render bảng
                    echo '<div class="section">';
                    echo '<h2>📚 Danh sách sách:</h2>';
                    echo '<table>';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>STT</th>';
                    echo '<th>Mã sách</th>';
                    echo '<th>Tên sách</th>';
                    echo '<th>Số lượng</th>';
                    echo '<th>Trạng thái</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    
                    foreach ($books as $index => $book) {
                        $status = $book->getStatus();
                        $statusText = $status === "Available" ? "Còn hàng" : "Hết hàng";
                        $statusClass = $status === "Available" ? "available" : "out-of-stock";
                        echo '<tr>';
                        echo '<td>' . ($index + 1) . '</td>';
                        echo '<td>' . h($book->getBookId()) . '</td>';
                        echo '<td>' . h($book->getTitle()) . '</td>';
                        echo '<td>' . $book->getQty() . '</td>';
                        echo '<td class="' . $statusClass . '">' . h($statusText) . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                    
                    // Thống kê
                    if (!empty($books)) {
                        $totalBooks = count($books);
                        $totalQuantity = array_sum(array_map(function($book) {
                            return $book->getQty();
                        }, $books));
                        
                        $maxQty = 0;
                        $maxQtyBook = null;
                        foreach ($books as $book) {
                            if ($book->getQty() > $maxQty) {
                                $maxQty = $book->getQty();
                                $maxQtyBook = $book;
                            }
                        }
                        
                        $outOfStockCount = count(array_filter($books, function($book) {
                            return $book->getQty() === 0;
                        }));
                        
                        echo '<div class="section">';
                        echo '<h2>📊 Thống kê:</h2>';
                        echo '<div class="stat">';
                        echo '<strong>Tổng đầu sách:</strong> ' . $totalBooks;
                        echo '</div>';
                        echo '<div class="stat">';
                        echo '<strong>Tổng số quyển:</strong> ' . $totalQuantity;
                        echo '</div>';
                        if ($maxQtyBook) {
                            echo '<div class="stat">';
                            echo '<strong>Sách có số lượng lớn nhất:</strong> ' . h($maxQtyBook->getTitle()) . ' (' . $maxQty . ' quyển)';
                            echo '</div>';
                        }
                        echo '<div class="stat">';
                        echo '<strong>Số sách hết hàng:</strong> ' . $outOfStockCount;
                        echo '</div>';
                        echo '</div>';
                    }
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
