<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3 - Giỏ hàng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        h1 {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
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
        button {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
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
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .total {
            font-weight: bold;
            font-size: 1.2em;
            color: #d32f2f;
            background: #fff3e0 !important;
        }
        .highlight {
            background: #fff9c4 !important;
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
            padding: 15px;
            background: #ffebee;
            border-left: 4px solid #d32f2f;
            border-radius: 4px;
            margin: 20px;
        }
        .result-container {
            padding: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 3: Giỏ hàng - Mảng nhiều chiều + Tổng tiền + Sort</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="products">Nhập sản phẩm (mỗi dòng: Name|Price|Qty):</label>
                    <textarea name="products" id="products" rows="6" placeholder="Laptop|15000000|2&#10;Mouse|500000|5&#10;Keyboard|800000|3"><?php 
                        if (isset($_POST['products']) && !empty(trim($_POST['products']))) {
                            echo htmlspecialchars($_POST['products']);
                        }
                    ?></textarea>
                </div>
                <button type="submit">Xử lý</button>
                <div class="example">
                    💡 Ví dụ: Laptop|15000000|2 (mỗi sản phẩm một dòng)
                </div>
            </form>
        </div>
        
        <div class="result-container">
            <?php
            // Hàm helper để escape HTML
            function h($s) {
                return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            }
            
            // Nhận input từ form
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['products']) && !empty(trim($_POST['products']))) {
                $productsInput = trim($_POST['products']);
                $lines = explode("\n", $productsInput);
                $products = [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (empty($line)) continue;
                    $parts = explode('|', $line);
                    if (count($parts) === 3) {
                        $name = trim($parts[0]);
                        $price = floatval(trim($parts[1]));
                        $qty = intval(trim($parts[2]));
                        if (!empty($name) && $price >= 0 && $qty >= 0) {
                            $products[] = ['name' => $name, 'price' => $price, 'qty' => $qty];
                        }
                    }
                }
            } else {
                $products = [];
            }
            
            if (empty($products)) {
                echo '<div class="error">⚠️ Vui lòng nhập dữ liệu sản phẩm hợp lệ!</div>';
            } else {
                // Tạo cột amount = price * qty cho từng sản phẩm
                $products = array_map(function($product) {
                    $product['amount'] = $product['price'] * $product['qty'];
                    return $product;
                }, $products);
                
                // Tính tổng tiền đơn hàng
                $total = array_reduce($products, function($carry, $product) {
                    return $carry + $product['amount'];
                }, 0);
                
                // Tìm sản phẩm có amount lớn nhất
                $maxAmount = 0;
                $maxProduct = null;
                foreach ($products as $product) {
                    if ($product['amount'] > $maxAmount) {
                        $maxAmount = $product['amount'];
                        $maxProduct = $product;
                    }
                }
                
                // Render bảng HTML
                echo '<div class="section">';
                echo '<h2>🛒 Danh sách sản phẩm:</h2>';
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>STT</th>';
                echo '<th>Name</th>';
                echo '<th>Price</th>';
                echo '<th>Qty</th>';
                echo '<th>Amount</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($products as $index => $product) {
                    $isMax = ($product === $maxProduct);
                    $rowClass = $isMax ? 'highlight' : '';
                    echo '<tr class="' . $rowClass . '">';
                    echo '<td>' . ($index + 1) . '</td>';
                    echo '<td>' . h($product['name']) . '</td>';
                    echo '<td>' . number_format($product['price'], 0, ',', '.') . ' đ</td>';
                    echo '<td>' . $product['qty'] . '</td>';
                    echo '<td>' . number_format($product['amount'], 0, ',', '.') . ' đ</td>';
                    echo '</tr>';
                }
                
                echo '<tr class="total">';
                echo '<td colspan="4" style="text-align: right;">Tổng tiền đơn hàng:</td>';
                echo '<td>' . number_format($total, 0, ',', '.') . ' đ</td>';
                echo '</tr>';
                echo '</tbody>';
                echo '</table>';
                echo '</div>';
                
                // Hiển thị sản phẩm có amount lớn nhất
                if ($maxProduct) {
                    echo '<div class="section">';
                    echo '<h2>🏆 Sản phẩm có amount lớn nhất:</h2>';
                    echo '<p><strong>Tên:</strong> ' . h($maxProduct['name']) . '</p>';
                    echo '<p><strong>Price:</strong> ' . number_format($maxProduct['price'], 0, ',', '.') . ' đ</p>';
                    echo '<p><strong>Qty:</strong> ' . $maxProduct['qty'] . '</p>';
                    echo '<p><strong>Amount:</strong> ' . number_format($maxProduct['amount'], 0, ',', '.') . ' đ</p>';
                    echo '</div>';
                }
                
                // Sắp xếp theo price giảm dần
                $sortedProducts = $products;
                usort($sortedProducts, function($a, $b) {
                    return $b['price'] <=> $a['price'];
                });
                
                echo '<div class="section">';
                echo '<h2>📊 Danh sách sau khi sắp xếp theo Price giảm dần:</h2>';
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>STT</th>';
                echo '<th>Name</th>';
                echo '<th>Price</th>';
                echo '<th>Qty</th>';
                echo '<th>Amount</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                foreach ($sortedProducts as $index => $product) {
                    echo '<tr>';
                    echo '<td>' . ($index + 1) . '</td>';
                    echo '<td>' . h($product['name']) . '</td>';
                    echo '<td>' . number_format($product['price'], 0, ',', '.') . ' đ</td>';
                    echo '<td>' . $product['qty'] . '</td>';
                    echo '<td>' . number_format($product['amount'], 0, ',', '.') . ' đ</td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
