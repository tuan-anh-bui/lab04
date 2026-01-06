<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 5 - Quản lý sinh viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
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
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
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
            border-color: #FF9800;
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
            border-color: #FF9800;
        }
        input[type="checkbox"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        button {
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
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
            box-shadow: 0 5px 15px rgba(255, 152, 0, 0.4);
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
            background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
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
            color: #FF9800;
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
        .error code {
            background: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        .error ul {
            margin-left: 20px;
        }
        .stat {
            display: inline-block;
            margin: 10px 20px 10px 0;
            padding: 12px 18px;
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat strong {
            color: #FF9800;
        }
        .result-container {
            padding: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bài 5: Quản lý sinh viên (POST)</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="data">Dữ liệu sinh viên (định dạng: SV001-An-3.2;SV002-Binh-2.6;...):</label>
                    <textarea name="data" id="data" required placeholder="SV001-An-3.2;SV002-Binh-2.6;SV003-Chi-3.5;SV004-Dung-3.8"><?php echo isset($_POST['data']) && !empty(trim($_POST['data'])) ? htmlspecialchars($_POST['data']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="threshold">Lọc theo GPA >= (để trống nếu không lọc):</label>
                    <input type="number" name="threshold" id="threshold" step="0.1" min="0" max="4" value="<?php echo isset($_POST['threshold']) ? htmlspecialchars($_POST['threshold']) : ''; ?>" placeholder="Ví dụ: 3.0">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="sort_desc" <?php echo isset($_POST['sort_desc']) ? 'checked' : ''; ?>>
                        Sắp xếp GPA giảm dần
                    </label>
                </div>
                
                <button type="submit">Xử lý & Hiển thị</button>
                <div class="example">
                    💡 Ví dụ: SV001-An-3.2;SV002-Binh-2.6 (phân cách bằng dấu ; hoặc ,)
                </div>
            </form>
        </div>
        
        <div class="result-container">
            <?php
            require_once "Student.php";
            
            // Hàm helper để escape HTML
            function h($s) {
                return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data'])) {
                $rawData = trim($_POST['data']);
                $threshold = isset($_POST['threshold']) && $_POST['threshold'] !== '' ? floatval($_POST['threshold']) : null;
                $sortDesc = isset($_POST['sort_desc']);
                
                // Parse chuỗi thành mảng Student
                $students = [];
                $errors = [];
                if (!empty($rawData)) {
                    // Hỗ trợ cả dấu chấm phẩy và dấu phẩy
                    $records = preg_split('/[;,]/', $rawData);
                    
                    foreach ($records as $index => $record) {
                        $record = trim($record);
                        if (empty($record)) continue;
                        
                        $parts = explode('-', $record);
                        if (count($parts) === 3) {
                            $id = trim($parts[0]);
                            $name = trim($parts[1]);
                            $gpaStr = trim($parts[2]);
                            
                            // Kiểm tra GPA hợp lệ
                            if (is_numeric($gpaStr)) {
                                $gpa = floatval($gpaStr);
                                if ($gpa >= 0 && $gpa <= 4) {
                                    $students[] = new Student($id, $name, $gpa);
                                } else {
                                    $errors[] = "Dòng " . ($index + 1) . ": GPA phải từ 0 đến 4 (nhận được: $gpaStr)";
                                }
                            } else {
                                $errors[] = "Dòng " . ($index + 1) . ": GPA không hợp lệ (nhận được: $gpaStr)";
                            }
                        } else {
                            $errors[] = "Dòng " . ($index + 1) . ": Định dạng sai (cần: ID-Tên-GPA, nhận được: $record)";
                        }
                    }
                }
                
                // Kiểm tra nếu danh sách rỗng
                if (empty($students)) {
                    echo '<div class="error">';
                    echo '<strong>⚠️ Không có dữ liệu hợp lệ!</strong><br>';
                    echo 'Định dạng đúng: <code>SV001-An-3.2;SV002-Binh-2.6</code> hoặc <code>SV001-An-3.2,SV002-Binh-2.6</code><br>';
                    echo 'Mỗi sinh viên: <code>ID-Tên-GPA</code> (phân cách bằng dấu <code>;</code> hoặc <code>,</code>)<br>';
                    if (!empty($errors)) {
                        echo '<br><strong>Chi tiết lỗi:</strong><ul style="margin-top: 10px;">';
                        foreach ($errors as $error) {
                            echo '<li>' . htmlspecialchars($error) . '</li>';
                        }
                        echo '</ul>';
                    }
                    echo '</div>';
                } else {
                    // Lọc theo threshold nếu có
                    if ($threshold !== null) {
                        $students = array_filter($students, function($student) use ($threshold) {
                            return $student->getGpa() >= $threshold;
                        });
                        $students = array_values($students); // Re-index array
                    }
                    
                    // Sắp xếp theo GPA giảm dần nếu được chọn
                    if ($sortDesc) {
                        usort($students, function($a, $b) {
                            return $b->getGpa() <=> $a->getGpa();
                        });
                    }
                    
                    // Render bảng
                    echo '<div class="section">';
                    echo '<h2>👥 Danh sách sinh viên:</h2>';
                    echo '<table>';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>STT</th>';
                    echo '<th>Mã SV</th>';
                    echo '<th>Họ tên</th>';
                    echo '<th>GPA</th>';
                    echo '<th>Xếp loại</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    
                    foreach ($students as $index => $student) {
                        echo '<tr>';
                        echo '<td>' . ($index + 1) . '</td>';
                        echo '<td>' . h($student->getId()) . '</td>';
                        echo '<td>' . h($student->getName()) . '</td>';
                        echo '<td>' . number_format($student->getGpa(), 2) . '</td>';
                        echo '<td>' . h($student->rank()) . '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                    
                    // Thống kê
                    if (!empty($students)) {
                        $gpas = array_map(function($student) {
                            return $student->getGpa();
                        }, $students);
                        
                        $avgGpa = array_sum($gpas) / count($gpas);
                        $maxGpa = max($gpas);
                        $minGpa = min($gpas);
                        
                        $rankCounts = [
                            'Giỏi' => 0,
                            'Khá' => 0,
                            'Trung bình' => 0
                        ];
                        
                        foreach ($students as $student) {
                            $rank = $student->rank();
                            $rankCounts[$rank]++;
                        }
                        
                        echo '<div class="section">';
                        echo '<h2>📊 Thống kê:</h2>';
                        echo '<div class="stat">';
                        echo '<strong>Điểm trung bình:</strong> ' . number_format($avgGpa, 2);
                        echo '</div>';
                        echo '<div class="stat">';
                        echo '<strong>GPA cao nhất:</strong> ' . number_format($maxGpa, 2);
                        echo '</div>';
                        echo '<div class="stat">';
                        echo '<strong>GPA thấp nhất:</strong> ' . number_format($minGpa, 2);
                        echo '</div>';
                        echo '<div class="stat">';
                        echo '<strong>Giỏi:</strong> ' . $rankCounts['Giỏi'] . ' sinh viên';
                        echo '</div>';
                        echo '<div class="stat">';
                        echo '<strong>Khá:</strong> ' . $rankCounts['Khá'] . ' sinh viên';
                        echo '</div>';
                        echo '<div class="stat">';
                        echo '<strong>Trung bình:</strong> ' . $rankCounts['Trung bình'] . ' sinh viên';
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
