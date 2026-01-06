<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 2 - Thống kê điểm</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        h1 {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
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
            border-color: #2196F3;
        }
        button {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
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
            box-shadow: 0 5px 15px rgba(33, 150, 243, 0.4);
        }
        .example {
            margin-top: 10px;
            font-size: 12px;
            color: #666;
            font-style: italic;
        }
        .section {
            margin: 20px 0;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #2196F3;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .scores {
            display: inline-block;
            margin: 5px;
            padding: 8px 15px;
            background: #e3f2fd;
            border-radius: 6px;
            font-weight: 600;
            color: #1976D2;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
        .stat-value {
            color: #2196F3;
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 2: Mảng điểm - Thống kê + Sắp xếp</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="scores">Nhập danh sách điểm (phân cách bằng dấu phẩy):</label>
                    <input type="text" name="scores" id="scores" 
                           value="<?php echo isset($_POST['scores']) && !empty($_POST['scores']) ? htmlspecialchars($_POST['scores']) : ''; ?>" 
                           placeholder="Ví dụ: 8.5, 7.0, 9.25, 6.5, 8.0, 5.75">
                </div>
                <button type="submit">Xử lý</button>
                <div class="example">
                    💡 Ví dụ: 8.5, 7.0, 9.25, 6.5, 8.0, 5.75
                </div>
            </form>
        </div>
        
        <div class="result-container">
            <?php
            // Nhận input từ form
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['scores']) && !empty(trim($_POST['scores']))) {
                $scoresInput = trim($_POST['scores']);
                $scoresArray = explode(',', $scoresInput);
                $scores = array_map(function($score) {
                    return floatval(trim($score));
                }, array_filter($scoresArray, function($score) {
                    return is_numeric(trim($score));
                }));
            } else {
                $scores = [];
            }
            
            if (empty($scores)) {
                echo '<div class="error">⚠️ Vui lòng nhập dữ liệu điểm hợp lệ!</div>';
            } else {
                // Sao chép mảng để giữ dữ liệu gốc
                $originalScores = $scores;
                
                // Hiển thị mảng gốc
                echo '<div class="section">';
                echo '<h2>📊 Mảng điểm gốc:</h2>';
                echo '<div>';
                foreach ($scores as $score) {
                    echo '<span class="scores">' . $score . '</span>';
                }
                echo '</div>';
                echo '</div>';
                
                // Tính điểm trung bình
                $sum = array_sum($scores);
                $count = count($scores);
                $average = $sum / $count;
                
                echo '<div class="section">';
                echo '<h2>📈 Thống kê:</h2>';
                echo '<p><strong>Điểm trung bình:</strong> <span class="stat-value">' . number_format($average, 2) . '</span></p>';
                echo '</div>';
                
                // Đếm số lượng điểm >= 8.0
                $highScores = array_filter($scores, function($score) {
                    return $score >= 8.0;
                });
                $highCount = count($highScores);
                
                echo '<div class="section">';
                echo '<h2>⭐ Điểm >= 8.0:</h2>';
                echo '<p><strong>Số lượng:</strong> <span class="stat-value">' . $highCount . '</span></p>';
                if ($highCount > 0) {
                    echo '<p><strong>Danh sách:</strong> ';
                    echo '<span class="scores">' . implode('</span> <span class="scores">', $highScores) . '</span>';
                    echo '</p>';
                }
                echo '</div>';
                
                // Tìm max, min
                $maxScore = max($scores);
                $minScore = min($scores);
                
                echo '<div class="section">';
                echo '<h2>🔝 Giá trị lớn nhất và nhỏ nhất:</h2>';
                echo '<p><strong>Điểm cao nhất:</strong> <span class="stat-value">' . $maxScore . '</span></p>';
                echo '<p><strong>Điểm thấp nhất:</strong> <span class="stat-value">' . $minScore . '</span></p>';
                echo '</div>';
                
                // Sắp xếp tăng dần
                $ascending = $scores;
                sort($ascending);
                
                echo '<div class="section">';
                echo '<h2>⬆️ Sắp xếp tăng dần:</h2>';
                echo '<div>';
                foreach ($ascending as $score) {
                    echo '<span class="scores">' . $score . '</span>';
                }
                echo '</div>';
                echo '</div>';
                
                // Sắp xếp giảm dần
                $descending = $scores;
                rsort($descending);
                
                echo '<div class="section">';
                echo '<h2>⬇️ Sắp xếp giảm dần:</h2>';
                echo '<div>';
                foreach ($descending as $score) {
                    echo '<span class="scores">' . $score . '</span>';
                }
                echo '</div>';
                echo '</div>';
                
                // Xác nhận mảng gốc không bị thay đổi
                echo '<div class="section">';
                echo '<h2>💾 Mảng gốc (không thay đổi):</h2>';
                echo '<div>';
                foreach ($originalScores as $score) {
                    echo '<span class="scores">' . $score . '</span>';
                }
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
