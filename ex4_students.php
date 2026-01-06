<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 4 - Quản lý sinh viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #9C27B0 0%, #E91E63 100%);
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
            background: linear-gradient(135deg, #9C27B0 0%, #E91E63 100%);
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
            border-color: #9C27B0;
        }
        button {
            background: linear-gradient(135deg, #9C27B0 0%, #E91E63 100%);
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
            box-shadow: 0 5px 15px rgba(156, 39, 176, 0.4);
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
            background: linear-gradient(135deg, #9C27B0 0%, #E91E63 100%);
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
            color: #9C27B0;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .stat {
            display: inline-block;
            margin: 10px 20px 10px 0;
            padding: 12px 18px;
            background: linear-gradient(135deg, #e1bee7 0%, #f8bbd0 100%);
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat strong {
            color: #9C27B0;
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
        <h1>Bài 4: OOP Student + Render + Thống kê xếp loại</h1>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="students">Nhập sinh viên (mỗi dòng: ID|Name|GPA):</label>
                    <textarea name="students" id="students" rows="6" placeholder="SV001|Nguyễn Văn An|3.5&#10;SV002|Trần Thị Bình|2.8&#10;SV003|Lê Văn Chi|3.2"><?php 
                        if (isset($_POST['students']) && !empty(trim($_POST['students']))) {
                            echo htmlspecialchars($_POST['students']);
                        }
                    ?></textarea>
                </div>
                <button type="submit">Xử lý</button>
                <div class="example">
                    💡 Ví dụ: SV001|Nguyễn Văn An|3.5 (mỗi sinh viên một dòng)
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
            
            // Nhận input từ form
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['students']) && !empty(trim($_POST['students']))) {
                $studentsInput = trim($_POST['students']);
                $lines = explode("\n", $studentsInput);
                $students = [];
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (empty($line)) continue;
                    $parts = explode('|', $line);
                    if (count($parts) === 3) {
                        $id = trim($parts[0]);
                        $name = trim($parts[1]);
                        $gpa = floatval(trim($parts[2]));
                        if (!empty($id) && !empty($name) && is_numeric(trim($parts[2])) && $gpa >= 0 && $gpa <= 4) {
                            $students[] = new Student($id, $name, $gpa);
                        }
                    }
                }
            } else {
                $students = [];
            }
            
            if (empty($students)) {
                echo '<div class="error">⚠️ Vui lòng nhập dữ liệu sinh viên hợp lệ!</div>';
            } else {
                // Render bảng HTML
                echo '<div class="section">';
                echo '<h2>👥 Danh sách sinh viên:</h2>';
                echo '<table>';
                echo '<thead>';
                echo '<tr>';
                echo '<th>STT</th>';
                echo '<th>ID</th>';
                echo '<th>Name</th>';
                echo '<th>GPA</th>';
                echo '<th>Rank</th>';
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
                
                // Tính điểm trung bình lớp
                $gpas = array_map(function($student) {
                    return $student->getGpa();
                }, $students);
                
                $averageGpa = array_sum($gpas) / count($gpas);
                
                echo '<div class="section">';
                echo '<h2>📊 Thống kê:</h2>';
                echo '<div class="stat">';
                echo '<strong>Điểm trung bình lớp:</strong> ' . number_format($averageGpa, 2);
                echo '</div>';
                echo '</div>';
                
                // Đếm số lượng theo từng xếp loại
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
                echo '<h2>🏆 Số lượng sinh viên theo xếp loại:</h2>';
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
            ?>
        </div>
    </div>
</body>
</html>
