<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function doDaiChuoi(string $str): int {
    return function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
}

function chuanHoaChuoi(string $str): string {
    $str = trim($str);
    return preg_replace('/\s+/u', ' ', $str) ?? $str;
}

function chuanHoaLop(string $str): string {
    return strtoupper(chuanHoaChuoi($str));
}

function chuanHoaEmail(string $str): string {
    return strtolower(trim($str));
}

function chuanHoaDiem(string $str): string {
    return str_replace(',', '.', trim($str));
}

function tinhDiemTongKet(float $a11, float $a12, float $a2): float {
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

function phanLoaiSinhVien(float $diemTongKet): string {
    if ($diemTongKet >= 8) {
        return 'Giỏi';
    } elseif ($diemTongKet >= 6.5) {
        return 'Khá';
    } elseif ($diemTongKet >= 5) {
        return 'Trung bình';
    } else {
        return 'Yếu';
    }
}

function validateSinhVien(array $clean): array {
    $errors = [];

    if ($clean['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ và tên sinh viên.';
    } elseif (doDaiChuoi($clean['name']) < 2 || doDaiChuoi($clean['name']) > 60) {
        $errors['name'] = 'Họ và tên phải có độ dài từ 2 đến 60 ký tự.';
    }

    if ($clean['class'] === '') {
        $errors['class'] = 'Vui lòng nhập tên lớp.';
    } elseif (doDaiChuoi($clean['class']) < 2 || doDaiChuoi($clean['class']) > 20) {
        $errors['class'] = 'Tên lớp phải từ 2 đến 20 ký tự.';
    } elseif (!preg_match('/^[A-Z0-9_-]+$/', $clean['class'])) {
        $errors['class'] = 'Tên lớp chỉ được chứa chữ cái không dấu, số, dấu "-" hoặc "_".';
    }

    if ($clean['email'] === '') {
        $errors['email'] = 'Vui lòng nhập email liên hệ.';
    } elseif (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    $danhSachDiem = [
        'a11' => 'A11',
        'a12' => 'A12',
        'a2'  => 'A2',
    ];

    foreach ($danhSachDiem as $key => $nhan) {
        if ($clean[$key] === '') {
            $errors[$key] = "Vui lòng nhập điểm $nhan.";
        } elseif (!preg_match('/^-?\d+(\.\d+)?$/', $clean[$key])) {
            $errors[$key] = "Điểm $nhan phải là một số hợp lệ.";
        } else {
            $giaTri = (float)$clean[$key];
            if ($giaTri < 0 || $giaTri > 10) {
                $errors[$key] = "Điểm $nhan phải nằm trong khoảng từ 0 đến 10.";
            }
        }
    }

    if ($clean['note'] !== '' && doDaiChuoi($clean['note']) > 255) {
        $errors['note'] = 'Ghi chú không được vượt quá 255 ký tự.';
    }

    return $errors;
}

$sinhViens = [
    ['name' => 'Nguyễn Văn An',  'class' => 'CNTT1', 'a11' => 8.5, 'a12' => 8.0, 'a2' => 9.0],
    ['name' => 'Trần Thị Bình',  'class' => 'CNTT1', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.5],
    ['name' => 'Lê Hoàng Cường', 'class' => 'CNTT2', 'a11' => 5.5, 'a12' => 5.0, 'a2' => 6.0],
    ['name' => 'Phạm Minh Dung', 'class' => 'CNTT2', 'a11' => 4.0, 'a12' => 4.5, 'a2' => 4.0],
    ['name' => 'Hoàng Gia Huy',  'class' => 'CNTT3', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 8.0],
];

$old = [
    'name'  => '',
    'class' => '',
    'email' => '',
    'a11'   => '',
    'a12'   => '',
    'a2'    => '',
    'note'  => '',
];
$errors = [];
$ketQua = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clean = [
        'name'  => chuanHoaChuoi($_POST['name'] ?? ''),
        'class' => chuanHoaLop($_POST['class'] ?? ''),
        'email' => chuanHoaEmail($_POST['email'] ?? ''),
        'a11'   => chuanHoaDiem($_POST['a11'] ?? ''),
        'a12'   => chuanHoaDiem($_POST['a12'] ?? ''),
        'a2'    => chuanHoaDiem($_POST['a2'] ?? ''),
        'note'  => chuanHoaChuoi($_POST['note'] ?? ''),
    ];

    $errors = validateSinhVien($clean);

    if (!empty($errors)) {
        foreach ($old as $field => $val) {
            if (!isset($errors[$field])) {
                $old[$field] = $clean[$field];
            }
        }
    } else {
        $diemTK = tinhDiemTongKet(
            (float)$clean['a11'],
            (float)$clean['a12'],
            (float)$clean['a2']
        );
        $ketQua = [
            'name'    => $clean['name'],
            'class'   => $clean['class'],
            'email'   => $clean['email'],
            'diemTK'  => $diemTK,
            'xepLoai' => phanLoaiSinhVien($diemTK),
            'note'    => $clean['note'],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buổi 2 &amp; 3.9 - Quản lý điểm &amp; Form an toàn</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 960px; margin: 30px auto; padding: 0 16px; color: #222; }
        h1 { font-size: 24px; color: #1a3c6e; }
        h2 { font-size: 19px; color: #2c3e50; margin-top: 32px; border-bottom: 2px solid #e0e6ed; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cfd8dc; padding: 9px 10px; text-align: center; }
        th { background-color: #f1f5f9; }
        td.left { text-align: left; }
        form { background: #f9fbfd; border: 1px solid #dce4ec; padding: 20px; border-radius: 6px; max-width: 560px; margin-top: 12px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .req { color: #d93025; }
        input[type="text"], textarea {
            width: 100%; padding: 9px 10px; border: 1px solid #b0bec5;
            border-radius: 4px; box-sizing: border-box; font-size: 14px;
        }
        input.is-invalid, textarea.is-invalid { border-color: #d93025; background-color: #fff5f5; }
        .error { color: #d93025; font-size: 13px; margin-top: 4px; }
        .row-scores { display: flex; gap: 12px; }
        .row-scores .form-group { flex: 1; }
        button {
            padding: 10px 20px; background-color: #1a73e8; color: #fff;
            border: none; border-radius: 4px; font-size: 14px; cursor: pointer;
        }
        button:hover { background-color: #1558b0; }
        .alert-error {
            background: #fdecea; border: 1px solid #f5c2c0; color: #a51d1d;
            padding: 12px; border-radius: 4px; margin-bottom: 16px; max-width: 576px;
        }
        .result-box {
            margin-top: 20px; padding: 18px; background-color: #edf7ed;
            border: 1px solid #81c784; border-radius: 6px; max-width: 560px;
        }
        .result-box h3 { margin-top: 0; color: #1b5e20; }
        .result-box p { margin: 6px 0; }
    </style>
</head>
<body>

    <h1>Bài tập PHP: Quản lý điểm sinh viên &amp; Form an toàn</h1>

    <h2>Phần 1 (Buổi 2): Danh sách 5 sinh viên</h2>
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
                    $diemTK  = tinhDiemTongKet($sv['a11'], $sv['a12'], $sv['a2']);
                    $xepLoai = phanLoaiSinhVien($diemTK);
                ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td class="left"><?= e($sv['name']) ?></td>
                    <td><?= e($sv['class']) ?></td>
                    <td><?= e($sv['a11']) ?></td>
                    <td><?= e($sv['a12']) ?></td>
                    <td><?= e($sv['a2']) ?></td>
                    <td><strong><?= e($diemTK) ?></strong></td>
                    <td><?= e($xepLoai) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Phần 2 (Buổi 2 + Bài 3.9): Form nhập &amp; kiểm tra dữ liệu an toàn</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            Dữ liệu chưa hợp lệ. Các trường hợp lệ đã được giữ lại, vui lòng sửa các trường báo đỏ bên dưới.
        </div>
    <?php endif; ?>

    <form method="POST" action="" novalidate>
        <div class="form-group">
            <label for="name">Họ và tên sinh viên <span class="req">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="VD: Nguyễn Minh Anh"
                value="<?= e($old['name']) ?>"
                class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
            >
            <?php if (isset($errors['name'])): ?>
                <div class="error"><?= e($errors['name']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="class">Lớp <span class="req">*</span></label>
            <input
                type="text"
                id="class"
                name="class"
                placeholder="VD: CNTT1 hoặc K65-CNTT"
                value="<?= e($old['class']) ?>"
                class="<?= isset($errors['class']) ? 'is-invalid' : '' ?>"
            >
            <?php if (isset($errors['class'])): ?>
                <div class="error"><?= e($errors['class']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email liên hệ <span class="req">*</span></label>
            <input
                type="text"
                id="email"
                name="email"
                placeholder="VD: anhnm@gmail.com"
                value="<?= e($old['email']) ?>"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
            >
            <?php if (isset($errors['email'])): ?>
                <div class="error"><?= e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <div class="row-scores">
            <div class="form-group">
                <label for="a11">Điểm A11 (30%) <span class="req">*</span></label>
                <input
                    type="text"
                    id="a11"
                    name="a11"
                    placeholder="0 - 10"
                    value="<?= e($old['a11']) ?>"
                    class="<?= isset($errors['a11']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['a11'])): ?>
                    <div class="error"><?= e($errors['a11']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a12">Điểm A12 (30%) <span class="req">*</span></label>
                <input
                    type="text"
                    id="a12"
                    name="a12"
                    placeholder="0 - 10"
                    value="<?= e($old['a12']) ?>"
                    class="<?= isset($errors['a12']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['a12'])): ?>
                    <div class="error"><?= e($errors['a12']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="a2">Điểm A2 (40%) <span class="req">*</span></label>
                <input
                    type="text"
                    id="a2"
                    name="a2"
                    placeholder="0 - 10"
                    value="<?= e($old['a2']) ?>"
                    class="<?= isset($errors['a2']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['a2'])): ?>
                    <div class="error"><?= e($errors['a2']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="note">Ghi chú / Nội dung liên hệ (không bắt buộc, tối đa 255 ký tự)</label>
            <textarea
                id="note"
                name="note"
                rows="3"
                placeholder="Nhập ghi chú nếu có..."
                class="<?= isset($errors['note']) ? 'is-invalid' : '' ?>"
            ><?= e($old['note']) ?></textarea>
            <?php if (isset($errors['note'])): ?>
                <div class="error"><?= e($errors['note']) ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Tính điểm &amp; Gửi thông tin</button>
    </form>

    <?php if ($ketQua !== null): ?>
        <div class="result-box">
            <h3>Kết quả sinh viên vừa nhập</h3>
            <p><strong>Họ và tên:</strong> <?= e($ketQua['name']) ?></p>
            <p><strong>Lớp:</strong> <?= e($ketQua['class']) ?></p>
            <p><strong>Email liên hệ:</strong> <?= e($ketQua['email']) ?></p>
            <p><strong>Điểm tổng kết:</strong> <?= e($ketQua['diemTK']) ?></p>
            <p><strong>Phân loại:</strong> <?= e($ketQua['xepLoai']) ?></p>
            <?php if ($ketQua['note'] !== ''): ?>
                <p><strong>Ghi chú:</strong> <?= e($ketQua['note']) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</body>
</html>