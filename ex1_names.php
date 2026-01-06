<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 1 - Danh sách tên</title>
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
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        h1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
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
        .result-container {
            padding: 25px;
        }
        .info {
            margin: 15px 0;
            padding: 15px;
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            border-radius: 4px;
        }
        .info strong {
            color: #667eea;
            display: block;
            margin-bottom: 5px;
        }
        ol {
            background: white;
            padding: 20px 40px;
            border-radius: 6px;
            margin-top: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        ol li {
            margin: 8px 0;
            padding: 5px 0;
            color: #333;
        }
        .empty {
            color: #d32f2f;
            font-weight: bold;
            padding: 15px;
            background: #ffebee;
            border-left: 4px solid #d32f2f;
            border-radius: 4px;
        }
        .success {
            color: #2e7d32;
            padding: 15px;
            background: #e8f5e9;
            border-left: 4px solid #4caf50;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 1: Chuỗi → Danh sách tên (GET)</h1>
        
        <div class="form-container">
            <form method="GET">
                <div class="form-group">
                    <label for="names">Nhập danh sách tên (phân cách bằng dấu phẩy):</label>
                    <input type="text" name="names" id="names" 
                           value="<?php echo isset($_GET['names']) && !empty($_GET['names']) ? htmlspecialchars($_GET['names']) : ''; ?>" 
                           placeholder="Ví dụ: An, Binh, Chi,, Dung">
                </div>
                <button type="submit">Xử lý</button>
                <div class="example">
                    💡 Ví dụ: An, Binh, Chi,, Dung
                </div>
            </form>
        </div>
        
        <div class="result-container">
            <?php
            // Nhận input GET
            $rawNames = isset($_GET['names']) ? trim($_GET['names']) : '';
            
            if (empty($rawNames)) {
                echo '<div class="empty">⚠️ Chưa có dữ liệu. Vui lòng nhập danh sách tên vào form trên.</div>';
            } else {
                // Hiển thị chuỗi gốc
                echo '<div class="success">✓ Đã nhận dữ liệu thành công!</div>';
                echo '<div class="info">';
                echo '<strong>Chuỗi gốc:</strong>';
                echo '<span style="color: #333;">' . htmlspecialchars($rawNames) . '</span>';
                echo '</div>';
                
                // Tách bằng dấu phẩy
                $parts = explode(',', $rawNames);
                
                // Trim từng phần tử
                $trimmed = array_map('trim', $parts);
                
                // Loại phần tử rỗng
                $validNames = array_filter($trimmed, function($name) {
                    return !empty($name);
                });
                
                // Đếm số lượng tên hợp lệ
                $count = count($validNames);
                
                echo '<div class="info">';
                echo '<strong>Số lượng tên hợp lệ:</strong> <span style="color: #667eea; font-size: 18px; font-weight: bold;">' . $count . '</span>';
                echo '</div>';
                
                if ($count > 0) {
                    echo '<div class="info">';
                    echo '<strong>Danh sách tên:</strong>';
                    echo '<ol>';
                    foreach ($validNames as $name) {
                        echo '<li>' . htmlspecialchars($name) . '</li>';
                    }
                    echo '</ol>';
                    echo '</div>';
                } else {
                    echo '<div class="empty">⚠️ Không có tên hợp lệ nào trong chuỗi đã nhập.</div>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
