
<?php
$name = "Trịnh Thị Tuyết Nga";
$major = "Công nghệ thông tin";

$projects = [
    "Website bán sách trực tuyến SÁCH HAY",
    "Website lập trình bằng PHP và MySQL",
    "Ứng dụng quản lý nhân sự HRM"
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu bản thân</title>
</head>
<body>

    <h1>GIỚI THIỆU BẢN THÂN</h1>

    <h2>Thông tin cá nhân</h2>
    <p>Họ và tên: <?php echo $name; ?></p>
    <p>Ngành học: <?php echo $major; ?></p>

    <h2>Giới thiệu</h2>
    <p>
        Tôi là sinh viên đang học tập và tìm hiểu
        về lập trình web. Tôi yêu thích công nghệ,
        thiết kế website và phát triển phần mềm.
    </p>

    <h2>Các dự án đã thực hiện</h2>
    <ul>
        <?php foreach ($projects as $project) { ?>
            <li><?php echo $project; ?></li>
        <?php } ?>
    </ul>

    <h2>Mục tiêu học tập</h2>
    <p>
        Nâng cao kỹ năng HTML, CSS, JavaScript,
        PHP và MySQL để xây dựng các website
        hoàn chỉnh.
    </p>

</body>
</html>

