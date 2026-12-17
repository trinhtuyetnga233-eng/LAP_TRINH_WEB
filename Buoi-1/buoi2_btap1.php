<?php
// Mảng Thông tin Sinh viên
$students = [
    ['name' => 'Trần Thị Liễu', 'class' => 'CNTT D2025A', 'A11' => 7.5, 'A12' => 8.0, 'A2' => 8.5],
    ['name' => 'Trần Quốc Bảo', 'class' => 'CNTT D2025A', 'A11' => 6.0, 'A12' => 6.5, 'A2' => 7.0],
    ['name' => 'Lê Thu Hà', 'class' => 'CNTT D2025B', 'A11' => 5.0, 'A12' => 5.5, 'A2' => 6.0],
    ['name' => 'Phạm Đức Long', 'class' => 'CNTT D2025B', 'A11' => 4.0, 'A12' => 5.0, 'A2' => 5.5],
    ['name' => 'Vũ Mai Phương', 'class' => 'CNTT D2025C', 'A11' => 9.0, 'A12' => 8.5, 'A2' => 9.5],
];

function finalScore(float $A11, float $A12, float $A2): float
{
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

function classifyResult(float $grade): string
{
    if ($grade >= 8) {
        return 'Giỏi';
    }
    if ($grade >= 6.5) {
        return 'Khá';
    }
    if ($grade >= 5) {
        return 'Trung bình';
    }

    return 'Không đạt';
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$formData = [
    'name' => '',
    'class' => '',
    'A11' => '',
    'A12' => '',
    'A2' => '',
];
$errors = [];
$submittedStudent = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['name', 'class'] as $field) {
        if (isset($_POST[$field]) && is_string($_POST[$field])) {
            $formData[$field] = trim($_POST[$field]);
        }

        if ($formData[$field] === '') {
            $errors[] = $field === 'name' ? 'Vui lòng nhập tên sinh viên.' : 'Vui lòng nhập lớp.';
        }
    }

    foreach (['A11', 'A12', 'A2'] as $field) {
        if (isset($_POST[$field]) && is_string($_POST[$field])) {
            $formData[$field] = trim($_POST[$field]);
        }

        if ($formData[$field] === '' || !is_numeric($formData[$field])) {
            $errors[] = 'Điểm ' . strtoupper($field) . ' phải là một số.';
            continue;
        }

        $score = (float) $formData[$field];
        if ($score < 0 || $score > 10) {
            $errors[] = 'Điểm ' . strtoupper($field) . ' phải nằm trong khoảng từ 0 đến 10.';
            continue;
        }

        $formData[$field] = $score;
    }

    if (!$errors) {
        $submittedStudent = [
            'name' => $formData['name'],
            'class' => $formData['class'],
            'A11' => $formData['A11'],
            'A12' => $formData['A12'],
            'A2' => $formData['A2'],
        ];
        $submittedStudent['finalGrade'] = finalScore($submittedStudent['A11'], $submittedStudent['A12'], $submittedStudent['A2']);
        $submittedStudent['classification'] = classifyResult($submittedStudent['finalGrade']);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bảng điểm học phần</title>
    <style>
        body {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 16px;
            color: #222;
            font-family: Arial, sans-serif;
        }

        h1, h2 {
            text-align: center;
        }

        table {
            width: 100%;
            margin-bottom: 36px;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background: #f0f0f0;
        }

        form {
            max-width: 520px;
            margin: 0 auto;
        }

        label {
            display: block;
            margin-top: 12px;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 8px;
            margin-top: 4px;
        }

        button {
            margin-top: 16px;
            padding: 10px 18px;
            cursor: pointer;
        }

        .errors {
            color: #a00000;
        }

        .result {
            max-width: 520px;
            margin: 24px auto;
            padding: 16px;
            background: #f0f7f0;
        }
    </style>
</head>
<body>
    <h1>Bảng điểm học phần</h1>
    <table>
        <thead>
            <tr>
                <th>Tên sinh viên</th>
                <th>Lớp</th>
                <th>A11 (30%)</th>
                <th>A12 (30%)</th>
                <th>A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <?php $finalGrade = finalScore($student['A11'], $student['A12'], $student['A2']); ?>
                <tr>
                    <td><?php echo e($student['name']); ?></td>
                    <td><?php echo e($student['class']); ?></td>
                    <td><?php echo number_format($student['A11'], 1); ?></td>
                    <td><?php echo number_format($student['A12'], 1); ?></td>
                    <td><?php echo number_format($student['A2'], 1); ?></td>
                    <td><?php echo number_format($finalGrade, 2); ?></td>
                    <td><?php echo e(classifyResult($finalGrade)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Nhập thông tin sinh viên</h2>
    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post">
        <label for="name">Tên sinh viên</label>
        <input id="name" name="name" type="text" value="<?php echo e($formData['name']); ?>" required>

        <label for="class">Lớp</label>
        <input id="class" name="class" type="text" value="<?php echo e($formData['class']); ?>" required>

        <label for="a11">Điểm A11 (30%)</label>
        <input id="a11" name="A11" type="number" min="0" max="10" step="any" value="<?php echo e($formData['A11']); ?>" required>

        <label for="a12">Điểm A12 (30%)</label>
        <input id="a12" name="A12" type="number" min="0" max="10" step="any" value="<?php echo e($formData['A12']); ?>" required>

        <label for="a2">Điểm A2 (40%)</label>
        <input id="a2" name="A2" type="number" min="0" max="10" step="any" value="<?php echo e($formData['A2']); ?>" required>

        <button type="submit">Tính điểm</button>
    </form>

    <?php if ($submittedStudent): ?>
        <div class="result">
            <strong>Kết quả:</strong>
            <?php echo e($submittedStudent['name']); ?> —
            Điểm tổng kết: <?php echo number_format($submittedStudent['finalGrade'], 2); ?> —
            Xếp loại: <?php echo e($submittedStudent['classification']); ?>
        </div>
    <?php endif; ?>
</body>
</html>
