<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 6B - Quản lý bán hàng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #F44336 0%, #C62828 100%);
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
            background: linear-gradient(135deg, #F44336 0%, #C62828 100%);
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
            border-color: #F44336;
        }
        input[type="number"] {
            width: 250px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: #F44336;
        }
        input[type="checkbox"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        button {
            background: linear-gradient(135deg, #F44336 0%, #C62828 100%);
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
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.4);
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
            background: linear-gradient(135deg, #F44336 0%, #C62828 100%);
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
            color: #F44336;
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
            background: linear-gradient(135deg, #ffcdd2 0%, #ef9a9a 100%);
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat strong {
            color: #C62828;
        }
        .invalid {
            color: #d32f2f;
            font-weight: bold;
        }
        .highlight {
            background: #fff9c4 !important;
        }
        .result-container {
            padding: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 6B: Quản lý bán hàng mini</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="data">Dữ liệu sản phẩm (định dạng: Mã SP-Tên-Giá-Số lượng; ...):</label>
                    <textarea name="data" id="data" required placeholder="P001-Rice Cooker-120-2;P002-Kettle-45-1;P003-Blender-80-3"><?php echo isset($_POST['data']) && !empty(trim($_POST['data'])) ? htmlspecialchars($_POST['data']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="minPrice">Lọc theo giá >= (để trống nếu không lọc):</label>
                    <input type="number" name="minPrice" id="minPrice" step="0.01" min="0" value="<?php echo isset($_POST['minPrice']) ? htmlspecialchars($_POST['minPrice']) : ''; ?>" placeholder="Ví dụ: 50">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="sort_amount" <?php echo isset($_POST['sort_amount']) ? 'checked' : ''; ?>>
                        Sắp xếp thành tiền giảm dần
                    </label>
                </div>
                
                <button type="submit">Xử lý & Hiển thị</button>
                <div class="example">
                    💡 Ví dụ: P001-Rice Cooker-120-2;P002-Kettle-45-1 (phân cách bằng dấu ;)
                </div>
            </form>
        </div>
        
        <div class="result-container">
            <?php
            require_once "Product.php";
            
            // Hàm helper để escape HTML
            function h($s) {
                return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data'])) {
                $rawData = trim($_POST['data']);
                $minPrice = isset($_POST['minPrice']) && $_POST['minPrice'] !== '' ? floatval($_POST['minPrice']) : null;
                $sortAmount = isset($_POST['sort_amount']);
                
                // Parse chuỗi thành mảng Product
                $products = [];
                if (!empty($rawData)) {
                    $records = explode(';', $rawData);
                    
                    foreach ($records as $record) {
                        $record = trim($record);
                        if (empty($record)) continue;
                        
                        $parts = explode('-', $record);
                        if (count($parts) === 4) {
                            $productId = trim($parts[0]);
                            $name = trim($parts[1]);
                            $priceStr = trim($parts[2]);
                            $qtyStr = trim($parts[3]);
                            
                            // Kiểm tra price và qty hợp lệ
                            if (is_numeric($priceStr) && is_numeric($qtyStr)) {
                                $price = floatval($priceStr);
                                $qty = intval($qtyStr);
                                if ($price >= 0 && $qty >= 0) {
                                    $products[] = new Product($productId, $name, $price, $qty);
                                }
                            }
                        }
                    }
                }
                
                // Kiểm tra nếu danh sách rỗng
                if (empty($products)) {
                    echo '<div class="error">⚠️ Không có dữ liệu hợp lệ. Vui lòng kiểm tra lại định dạng nhập liệu.</div>';
                } else {
                    // Lọc theo minPrice nếu có
                    if ($minPrice !== null) {
                        $products = array_filter($products, function($product) use ($minPrice) {
                            return $product->getPrice() >= $minPrice;
                        });
                        $products = array_values($products); // Re-index array
                    }
                    
                    // Sắp xếp theo Amount giảm dần nếu được chọn
                    if ($sortAmount) {
                        usort($products, function($a, $b) {
                            return $b->amount() <=> $a->amount();
                        });
                    }
                    
                    // Tìm sản phẩm có amount lớn nhất
                    $maxAmount = 0;
                    $maxProduct = null;
                    foreach ($products as $product) {
                        if ($product->amount() > $maxAmount) {
                            $maxAmount = $product->amount();
                            $maxProduct = $product;
                        }
                    }
                    
                    // Render bảng
                    echo '<div class="section">';
                    echo '<h2>🛒 Danh sách sản phẩm:</h2>';
                    echo '<table>';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>STT</th>';
                    echo '<th>Mã SP</th>';
                    echo '<th>Tên sản phẩm</th>';
                    echo '<th>Giá</th>';
                    echo '<th>Số lượng</th>';
                    echo '<th>Thành tiền</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    
                    foreach ($products as $index => $product) {
                        $isMax = ($product === $maxProduct);
                        $rowClass = $isMax ? 'highlight' : '';
                        $qtyClass = !$product->isValidQty() ? 'invalid' : '';
                        
                        echo '<tr class="' . $rowClass . '">';
                        echo '<td>' . ($index + 1) . '</td>';
                        echo '<td>' . h($product->getProductId()) . '</td>';
                        echo '<td>' . h($product->getName()) . '</td>';
                        echo '<td>' . number_format($product->getPrice(), 0, ',', '.') . ' đ</td>';
                        echo '<td class="' . $qtyClass . '">' . $product->getQty();
                        if (!$product->isValidQty()) {
                            echo ' <span class="invalid">(Số lượng không hợp lệ)</span>';
                        }
                        echo '</td>';
                        echo '<td>' . number_format($product->amount(), 0, ',', '.') . ' đ</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                    
                    // Thống kê
                    if (!empty($products)) {
                        $totalAmount = array_sum(array_map(function($product) {
                            return $product->amount();
                        }, $products));
                        
                        $prices = array_map(function($product) {
                            return $product->getPrice();
                        }, $products);
                        $avgPrice = array_sum($prices) / count($prices);
                        
                        echo '<div class="section">';
                        echo '<h2>📊 Thống kê:</h2>';
                        echo '<div class="stat">';
                        echo '<strong>Tổng tiền:</strong> ' . number_format($totalAmount, 0, ',', '.') . ' đ';
                        echo '</div>';
                        if ($maxProduct) {
                            echo '<div class="stat">';
                            echo '<strong>Sản phẩm có thành tiền lớn nhất:</strong> ' . h($maxProduct->getName()) . ' (' . number_format($maxProduct->amount(), 0, ',', '.') . ' đ)';
                            echo '</div>';
                        }
                        echo '<div class="stat">';
                        echo '<strong>Giá trung bình:</strong> ' . number_format($avgPrice, 2, ',', '.') . ' đ';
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
