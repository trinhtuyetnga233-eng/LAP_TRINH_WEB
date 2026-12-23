<?php
session_start();

// Mã hóa dữ liệu khi hiển thị ra HTML để tránh XSS.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Chỉ nhận văn bản, không chấp nhận dữ liệu gửi dưới dạng mảng.
function readValue(array $source, string $field, array &$errors): string
{
    $input = $source[$field] ?? '';
    if (!is_string($input)) {
        $errors[$field] = 'Dữ liệu không hợp lệ.';
        return '';
    }

    $value = trim($input);
    if (preg_match('//u', $value) !== 1 || strpos($value, "\0") !== false) {
        $errors[$field] = 'Dữ liệu chứa ký tự không hợp lệ.';
    }

    return $value;
}

// Đếm ký tự Unicode, bao gồm tiếng Việt.
function characterCount(string $value): int
{
    $count = preg_match_all('/./us', $value);
    return $count === false ? -1 : $count;
}

function oldValue(array $values, string $field): string
{
    return e(substr($values[$field], 0, 8000));
}

function fieldError(array $errors, string $field): void
{
    if (isset($errors[$field])) {
        echo '<small class="field-error" role="alert">' . e($errors[$field]) . '</small>';
    }
}

// Mã phải chứa cả chữ không dấu và số, không ký tự đặc biệt.
function validateCode(string $code, string $field, array &$errors): void
{
    if (isset($errors[$field])) {
        return;
    }

    if ($code === '') {
        $errors[$field] = 'Vui lòng nhập mã.';
    } elseif (!preg_match('/\A(?=[A-Z0-9]*[A-Z])(?=[A-Z0-9]*[0-9])[A-Z0-9]{2,20}\z/', $code)) {
        $errors[$field] = 'Mã phải gồm cả chữ và số, từ 2–20 ký tự, không chứa ký tự đặc biệt.';
    }
}

// Không chấp nhận ngày tự chuyển đổi (ví dụ 30/02).
function parseDate(string $value): ?DateTimeImmutable
{
    if (!preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $value)
        || (int) substr($value, 0, 4) < 1000) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if ($date === false || $date->format('Y-m-d') !== $value) {
        return null;
    }

    return $date;
}

function validateDate(string $value, string $field, array &$errors): ?DateTimeImmutable
{
    if (isset($errors[$field])) {
        return null;
    }

    if ($value === '') {
        $errors[$field] = 'Vui lòng chọn ngày.';
        return null;
    }

    $date = parseDate($value);
    if ($date === null) {
        $errors[$field] = 'Ngày không hợp lệ.';
    }

    return $date;
}

$values = ['reader' => '', 'copy' => '', 'borrowDate' => '', 'dueDate' => ''];
$errors = [];
$success = false;

if (!isset($_SESSION['csrf_borrow'])) {
    $_SESSION['csrf_borrow'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Kiểm tra CSRF và đọc dữ liệu từ POST.
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_borrow'], $token)) {
        $errors['form'] = 'Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    }

    // Hạn trả do server tự tính, không tin giá trị dueDate người dùng gửi.
    foreach (['reader', 'copy', 'borrowDate'] as $field) {
        $values[$field] = readValue($_POST, $field, $errors);
    }

    foreach (['reader', 'copy'] as $field) {
        $values[$field] = strtoupper($values[$field]);
        validateCode($values[$field], $field, $errors);
    }

    $borrowDate = validateDate($values['borrowDate'], 'borrowDate', $errors);
    if ($borrowDate !== null) {
        $dueDate = $borrowDate->modify('+14 days');
        if (strlen($dueDate->format('Y-m-d')) !== 10) {
            $errors['borrowDate'] = 'Ngày mượn quá lớn để tính hạn trả.';
        } else {
            $values['dueDate'] = $dueDate->format('Y-m-d');
        }
    }

    // Chưa xác minh mã tồn tại, quyền, trạng thái bản sao hay hạn mức.
    $success = count($errors) === 0;
}
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mượn sách | Mini Library</title>
        <link rel="stylesheet" href="public/css/library.css">
        <style>
            .field-error { display: block; color: #a32c29; margin-top: 6px; font-size: 12px; }
            input.invalid, select.invalid, textarea.invalid { border-color: #b6534f; background: #fffafa; }
            .success-box { padding: 12px; margin-top: 16px; background: #e7f2e8; color: #286440; border: 1px solid #b5d1bb; border-radius: 6px; }
        </style>
    </head>
    <body>
        <!-- Thanh điều hướng dùng chung -->
        <aside class="sidebar">
            <a class="brand" href="dashboard.php">
                <span class="brand-icon">▤</span>
                <div><strong>Mini Library</strong><small>ĐẠI HỌC THỦ ĐÔ HÀ NỘI</small></div>
            </a>
            <div class="nav-label">QUẢN LÝ THƯ VIỆN</div>
            <nav>
                <a href="dashboard.php" class=""><span class="nav-icon">⌂</span>Tổng quan</a>
                <a href="book-form.php" class=""><span class="nav-icon">▤</span>Quản lý sách</a>
                <a href="search.php" class=""><span class="nav-icon">⌕</span>Tra cứu sách</a>
                <a href="borrow.php" class="active"><span class="nav-icon">↗</span>Mượn sách</a>
                <a href="return.php" class=""><span class="nav-icon">↙</span>Trả sách</a>
                <a href="about.php"><span class="nav-icon">◎</span>Giới thiệu nhóm</a>
                <a href="login.php"><span class="nav-icon">↪</span>Về đăng nhập</a>
            </nav>
            <div class="side-bottom">Nhóm 3 · CNTT D2025A<br>Phiên bản thiết kế học phần</div>
        </aside>
        <div class="main">
            <!-- Thanh thông tin phía trên -->
            <header class="topbar">
                <div class="crumb">Thư viện / <b>Mượn sách</b></div>
                <div class="user">
                    <div class="avatar">TL</div>
                    <div><b>Thủ thư</b><small>Tài khoản minh họa</small></div>
                </div>
            </header>
            <!-- Nội dung chính của trang -->
            <main class="content">
                <div class="heading">
                    <div>
                        <h1>Mượn sách</h1>
                        <p class="muted">Ghi nhận lượt mượn bản sao sách cho độc giả.</p>
                    </div>
                    <span class="tag">Validation PHP · Buổi 3</span>
                </div>
                <div class="form-layout">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Phiếu mượn sách</h2>
                        </div>
                        <div class="panel-body">
                            <!-- Biểu mẫu gửi POST; mọi kiểm tra quan trọng diễn ra ở PHP. -->
                            <form id="form" method="post" novalidate>
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_borrow']) ?>">
                                <?php fieldError($errors, 'form'); ?>
                                <div class="fields">
                                    <div class="field">
                                        <label for="reader">Mã độc giả <span class="required">*</span></label>
                                        <input id="reader" name="reader" type="text" placeholder="VD: DG001"
                                               value="<?= oldValue($values, 'reader') ?>"
                                               class="<?= isset($errors['reader']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['reader']) ? 'true' : 'false' ?>"
                                               >
                                        <?php fieldError($errors, 'reader'); ?>
                                        
                                    </div>
                                    <div class="field">
                                        <label for="copy">Mã bản sao <span class="required">*</span></label>
                                        <input id="copy" name="copy" type="text" placeholder="VD: BS001"
                                               value="<?= oldValue($values, 'copy') ?>"
                                               class="<?= isset($errors['copy']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['copy']) ? 'true' : 'false' ?>"
                                               >
                                        <?php fieldError($errors, 'copy'); ?>
                                        
                                    </div>
                                    <div class="field">
                                        <label for="borrowDate">Ngày mượn <span class="required">*</span></label>
                                        <input id="borrowDate" name="borrowDate" type="date" placeholder=""
                                               value="<?= oldValue($values, 'borrowDate') ?>"
                                               class="<?= isset($errors['borrowDate']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['borrowDate']) ? 'true' : 'false' ?>"
                                               >
                                        <?php fieldError($errors, 'borrowDate'); ?>
                                        
                                    </div>
                                    <div class="field">
                                        <label for="dueDate">Hạn trả <span class="required">*</span></label>
                                        <input id="dueDate" name="dueDate" type="date" placeholder=""
                                               value="<?= oldValue($values, 'dueDate') ?>"
                                               class="<?= isset($errors['dueDate']) ? 'invalid' : '' ?>"
                                               aria-invalid="<?= isset($errors['dueDate']) ? 'true' : 'false' ?>"
                                               readonly>
                                        <?php fieldError($errors, 'dueDate'); ?>
                                        <small class="help">Tự tính 14 ngày sau ngày mượn (PHP kiểm tra lại khi gửi).</small>
                                    </div>
                                </div>
                                <div class="actions">
                                    <button class="btn" type="submit">Kiểm tra phiếu mượn</button>
                                    <a class="btn secondary" href="borrow.php">Nhập lại</a>
                                </div>
                                <?php if ($success): ?>
                                    <div class="success-box" role="status">
                                        <strong>Dữ liệu hợp lệ!</strong>
                                        <p>Độc giả <?= e($values["reader"]) ?> – bản sao <?= e($values["copy"]) ?> – hạn trả <?= e($values["dueDate"]) ?>.</p>
                                        <p>Đã qua validation PHP; chưa lưu dữ liệu hoặc cập nhật bản sao trong MySQL.</p>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Lưu ý nghiệp vụ</h2>
                        </div>
                        <div class="panel-body">
                            <p class="note">Các trường có dấu * là bắt buộc.</p>
                            <ul class="rules">
                                <li>Khi có CSDL: bản sao phải đang rảnh.</li>
                                <li>Khi có CSDL: kiểm tra tài khoản bị khóa.</li>
                                <li>Khi có CSDL: kiểm tra hạn mức mượn.</li>
                                <li>Hạn trả 14 ngày là cấu hình minh họa.</li>
                            </ul>
                        </div>
                    </section>
                </div>
            </main>
            <!-- Thông tin cuối trang -->
            <footer class="footer">© 2026 Mini Library · Nhóm 3 · CNTT D2025A</footer>
        </div>
        <script>
            // JavaScript xem trước hạn trả; PHP vẫn tự tính lại khi nhận POST.
            const borrowDate = document.getElementById('borrowDate');
            const dueDate = document.getElementById('dueDate');

            borrowDate.addEventListener('change', function () {
                dueDate.value = '';
                if (!borrowDate.value) return;
                const date = new Date(borrowDate.value + 'T00:00:00Z');
                if (Number.isNaN(date.getTime())) return;
                date.setUTCDate(date.getUTCDate() + 14);
                const result = date.toISOString().slice(0, 10);
                if (/^\d{4}-\d{2}-\d{2}$/.test(result)) dueDate.value = result;
            });
        </script>
    </body>
</html>
