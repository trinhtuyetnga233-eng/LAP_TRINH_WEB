<?php
$name = 'Trịnh Thị Tuyết Nga';
$birthday = '23/03/2007';
$hometown = 'Thanh Hóa';
$phone = '0336427550';
$class = 'CNTT D2025A';
$school = 'Trường Đại học Thủ đô Hà Nội';
$skills = ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Git và GitHub'];
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Giới thiệu - <?= e($name) ?></title>
<style>
* { box-sizing: border-box; }
body { margin: 0; background: #f4f4f4; color: #292929; font-family: Arial, sans-serif; line-height: 1.7; }
main { max-width: 900px; margin: 40px auto; background: #fff; padding: 36px; border: 1px solid #ddd; }
header { display: flex; gap: 30px; align-items: center; padding-bottom: 28px; border-bottom: 1px solid #ddd; }
.avatar { width: 180px; height: 210px; object-fit: cover; object-position: center 43%; border-radius: 6px; }
h1 { font-size: 30px; margin: 0 0 6px; line-height: 1.3; }
.subtitle { color: #666; margin: 0; }
h2 { font-size: 21px; margin: 0 0 12px; }
section { padding: 24px 0; border-bottom: 1px solid #ddd; }
p { margin: 7px 0; }
a { color: #333; text-underline-offset: 3px; overflow-wrap: anywhere; }
.info { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 20px; }
.project { padding: 16px 20px; background: #f7f7f7; border-left: 3px solid #777; }
h3 { margin: 0 0 8px; font-size: 18px; }
footer { padding-top: 20px; color: #777; font-size: 13px; }
@media (max-width: 600px) { main { margin: 0; padding: 22px; } header { flex-direction: column; align-items: flex-start; } .info { grid-template-columns: 1fr; } }
</style>
</head>
<body>
<main>
<header>
    <div>
        <h1><?= e($name) ?></h1>
        <p class="subtitle">Sinh viên năm 2 – Công nghệ thông tin</p>
        <p><?= e($school) ?></p>
    </div>
</header>
<section>
    <h2>Giới thiệu bản thân</h2>
    <p>Mình là Trịnh Thị Tuyết Nga, hiện đang là sinh viên năm 2 lớp CNTT D2025A tại Trường Đại học Thủ đô Hà Nội. Mình đang học lập trình web và mong muốn nâng cao kỹ năng thông qua các bài tập thực hành và dự án của học phần.</p>
</section>
<section>
    <h2>Thông tin cá nhân</h2>
    <div class="info">
        <p><strong>Họ và tên:</strong> <?= e($name) ?></p>
        <p><strong>Ngày sinh:</strong> <?= e($birthday) ?></p>
        <p><strong>Quê quán:</strong> <?= e($hometown) ?></p>
        <p><strong>Lớp:</strong> <?= e($class) ?></p>
    </div>
    <p><strong>Trường:</strong> <?= e($school) ?></p>
</section>
<section>
    <h2>Kỹ năng đang học</h2>
    <p><?= e(implode(' · ', $skills)) ?></p>
</section>
<section>
    <h2>Dự án</h2>
    <div class="project">
        <h3>Hệ thống quản lý thư viện mini</h3>
        <p>Bài tập lớn môn Lập trình Web – đang thực hiện.</p>
        <p>Ứng dụng hỗ trợ quản lý sách, độc giả và quy trình mượn – trả sách.</p>
        <ol>
        </ol>
        <p><strong>Công nghệ dự kiến:</strong> PHP, MySQL, PDO, MVC.</p>
    </div>
</section>
<section>
    <h2>Liên hệ</h2>
    <p><strong>Số điện thoại:</strong> <a href="tel:<?= e($phone) ?>"><?= e($phone) ?></a></p>
    <p><strong>GitHub:</strong> <a href="https://github.com/trinhtuyetnga233-eng">trinhtuyetnga233-egg</a></p>
    <p><strong>Repository học phần:</strong> <a href="https://github.com/trinhtuyetnga233-eng/LAP_TRINH_WEB">LAP_TRINH_WEB</a></p>
</section>
<footer>© <?= date('Y') ?> Trịnh Thị Tuyết Nga – Bài tập thực hành Lập trình Web.</footer>
</main>
</body>
</html>
