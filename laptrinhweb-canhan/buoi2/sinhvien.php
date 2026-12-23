<?php
function tinhDiemTongKet($a11, $a12, $a2) {
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

function phanLoaiSinhVien($diemTongKet) {
    if ($diemTongKet >= 8) {
        return "Giỏi";
    } elseif ($diemTongKet >= 6.5) {
        return "Khá";
    } elseif ($diemTongKet >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

$sinhViens = [
    ["name" => "Nguyễn Văn An",  "class" => "CNTT1", "a11" => 8.5, "a12" => 8.0, "a2" => 9.0],
    ["name" => "Trần Thị Bình",  "class" => "CNTT1", "a11" => 7.0, "a12" => 6.5, "a2" => 7.5],
    ["name" => "Lê Hoàng Cường", "class" => "CNTT2", "a11" => 5.5, "a12" => 5.0, "a2" => 6.0],
    ["name" => "Phạm Minh Dung", "class" => "CNTT2", "a11" => 4.0, "a12" => 4.5, "a2" => 4.0],
    ["name" => "Hoàng Gia Huy",  "class" => "CNTT3", "a11" => 9.0, "a12" => 8.5, "a2" => 8.0],
];

$errors = [];
$ketQuaForm = null;

$name  = "";
$class = "";
$a11   = "";
$a12   = "";
$a2    = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $a11   = trim($_POST["a11"] ?? "");
    $a12   = trim($_POST["a12"] ?? "");
    $a2    = trim($_POST["a2"] ?? "");

    if ($name === "") {
        $errors["name"] = "Vui lòng nhập tên sinh viên.";
    }
    if ($class === "") {
        $errors["class"] = "Vui lòng nhập lớp.";
    }

    $kiemTraDiem = function ($giaTri, $field, $nhan) use (&$errors) {
        if ($giaTri === "") {
            $errors[$field] = "Vui lòng nhập điểm $nhan.";
        } elseif (!is_numeric($giaTri) || $giaTri < 0 || $giaTri > 10) {
            $errors[$field] = "Điểm $nhan phải là số trong khoảng từ 0 đến 10.";
        }
    };

    $kiemTraDiem($a11, "a11", "A11");
    $kiemTraDiem($a12, "a12", "A12");
    $kiemTraDiem($a2,  "a2",  "A2");

    if (empty($errors)) {
        $diemTK = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $ketQuaForm = [
            "name"    => $name,
            "diemTK"  => $diemTK,
            "xepLoai" => phanLoaiSinhVien($diemTK),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên - Buổi 2</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        h2 { color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: center; }
        th { background-color: #f4f6f8; }
        td.left { text-align: left; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"] { width: 100%; max-width: 400px; padding: 8px; box-sizing: border-box; }
        .error { color: #d93025; font-size: 13px; margin-top: 4px; }
        button { padding: 9px 18px; background-color: #1a73e8; color: #fff; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background-color: #1558b0; }
        .result { margin-top: 20px; padding: 15px; background-color: #e8f5e9; border: 1px solid #81c784; max-width: 400px; }
    </style>
</head>
<body>

    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Họ và tên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sinhViens as $index => $sv): ?>
                <?php
                    $diemTK  = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]);
                    $xepLoai = phanLoaiSinhVien($diemTK);
                ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td class="left"><?= htmlspecialchars($sv["name"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($sv["class"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= $sv["a11"] ?></td>
                    <td><?= $sv["a12"] ?></td>
                    <td><?= $sv["a2"] ?></td>
                    <td><strong><?= $diemTK ?></strong></td>
                    <td><?= $xepLoai ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Tên sinh viên:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>">
            <?php if (isset($errors["name"])): ?>
                <div class="error"><?= $errors["name"] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="class">Lớp:</label>
            <input type="text" id="class" name="class" value="<?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>">
            <?php if (isset($errors["class"])): ?>
                <div class="error"><?= $errors["class"] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="a11">Điểm A11 (30%):</label>
            <input type="text" id="a11" name="a11" value="<?= htmlspecialchars($a11, ENT_QUOTES, "UTF-8") ?>">
            <?php if (isset($errors["a11"])): ?>
                <div class="error"><?= $errors["a11"] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="a12">Điểm A12 (30%):</label>
            <input type="text" id="a12" name="a12" value="<?= htmlspecialchars($a12, ENT_QUOTES, "UTF-8") ?>">
            <?php if (isset($errors["a12"])): ?>
                <div class="error"><?= $errors["a12"] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="a2">Điểm A2 (40%):</label>
            <input type="text" id="a2" name="a2" value="<?= htmlspecialchars($a2, ENT_QUOTES, "UTF-8") ?>">
            <?php if (isset($errors["a2"])): ?>
                <div class="error"><?= $errors["a2"] ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Tính kết quả</button>
    </form>

    <?php if ($ketQuaForm !== null): ?>
        <div class="result">
            <h3>Kết quả sinh viên vừa nhập</h3>
            <p><strong>Tên sinh viên:</strong> <?= htmlspecialchars($ketQuaForm["name"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Điểm tổng kết:</strong> <?= $ketQuaForm["diemTK"] ?></p>
            <p><strong>Phân loại:</strong> <?= $ketQuaForm["xepLoai"] ?></p>
        </div>
    <?php endif; ?>

</body>
</html>