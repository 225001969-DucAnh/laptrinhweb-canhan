<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Đặng Đức Anh</title>
</head>
<body>
    <?php
        $ten = "Đặng Đức Anh";
        $msv = "225001969";
        $lop = "CNTT D2025B";
        $gioiThieu = "Mình là sinh viên đang học môn Lập trình Web bằng PHP và MySQL.";
        $duAn1 = "Dự án học phần Lập trình Web (HTML, PHP, MySQL)";
        $duAn2 = "Trang web bài tập thực hành 9 buổi trên GitHub";

        echo ("<h1>Giới thiệu bản thân</h1>");
        echo ("<p>Xin chào, mình tên là " . $ten . ".</p>");
        echo ("<p>Mã sinh viên: " . $msv . " - Lớp: " . $lop . "</p>");
        echo ("<p>" . $gioiThieu . "</p>");

        echo ("<h2>Các dự án đã làm</h2>");
        echo ("<p>1. " . $duAn1 . "</p>");
        echo ("<p>2. " . $duAn2 . "</p>");
    ?>
</body>
</html>