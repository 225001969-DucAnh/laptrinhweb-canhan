<?php
$errors = [];
$success = false;
$uploadedPath = '';
$newFileName = '';
$submitted = [];
$subjects = ['Hỗ trợ kỹ thuật', 'Góp ý', 'Hợp tác', 'Khác'];
$data = [
    'name' => '',
    'email' => '',
    'subject' => 'Hỗ trợ kỹ thuật',
    'message' => ''
];

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name'] = trim($_POST['name'] ?? '');
    $data['email'] = trim($_POST['email'] ?? '');
    $data['subject'] = trim($_POST['subject'] ?? '');
    $data['message'] = trim($_POST['message'] ?? '');

    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    }

    if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không hợp lệ.';
    }

    if (!in_array($data['subject'], $subjects, true)) {
        $data['subject'] = $subjects[0];
        $errors['subject'] = 'Chủ đề không hợp lệ.';
    }

    $msgLen = function_exists('mb_strlen') ? mb_strlen($data['message'], 'UTF-8') : strlen($data['message']);
    if ($data['message'] === '') {
        $errors['message'] = 'Vui lòng nhập nội dung.';
    } elseif ($msgLen < 10 || $msgLen > 500) {
        $errors['message'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['avatar'] = 'Vui lòng chọn ảnh đại diện.';
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $errors['avatar'] = 'Upload ảnh thất bại (mã lỗi ' . $_FILES['avatar']['error'] . ').';
    } else {
        $file = $_FILES['avatar'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = '';
        if (class_exists('finfo')) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
        } elseif (function_exists('mime_content_type')) {
            $mime = mime_content_type($file['tmp_name']);
        }

        if ($file['size'] <= 0 || $file['size'] > $maxSize) {
            $errors['avatar'] = 'Kích thước ảnh tối đa là 2MB.';
        } elseif (!in_array($ext, $allowedExt, true) || !array_key_exists($mime, $allowedMime)) {
            $errors['avatar'] = 'Chỉ cho phép ảnh JPG, JPEG, PNG, GIF hoặc WEBP.';
        }
    }

    if (!$errors) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $safeExt = $allowedMime[$mime];
        $newFileName = 'avatar_' . bin2hex(random_bytes(8)) . '.' . $safeExt;
        $targetPath = $uploadDir . '/' . $newFileName;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
            $uploadedPath = 'uploads/' . $newFileName;
            $submitted = $data;
            $data = [
                'name' => '',
                'email' => '',
                'subject' => 'Hỗ trợ kỹ thuật',
                'message' => ''
            ];
            $success = true;
        } else {
            $errors['avatar'] = 'Không thể lưu ảnh vào thư mục uploads.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            padding: 32px 16px;
        }
        .card {
            max-width: 480px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        h1 {
            text-align: center;
            color: #0b4f6c;
            font-size: 26px;
            margin-bottom: 6px;
        }
        .subtitle {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 22px;
        }
        .field {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
            color: #1f2937;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            background: #f9fafb;
        }
        input[type="file"] {
            padding: 8px 10px;
        }
        textarea {
            min-height: 110px;
            resize: vertical;
        }
        .invalid {
            border-color: #dc2626 !important;
            background: #fef2f2 !important;
        }
        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }
        .hint {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #0b6ea8;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        button:hover {
            background: #095a8a;
        }
        .success-box {
            background: #ecfdf5;
            border: 1px solid #10b981;
            color: #065f46;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }
        .success-box h2 {
            font-size: 16px;
            margin-bottom: 8px;
        }
        .avatar-preview {
            display: block;
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #10b981;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Liên hệ</h1>
        <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

        <?php if ($success): ?>
            <div class="success-box">
                <h2>Gửi liên hệ thành công!</h2>
                <p><strong>Họ tên:</strong> <?= e($submitted['name']) ?></p>
                <p><strong>Email:</strong> <?= e($submitted['email']) ?></p>
                <p><strong>Chủ đề:</strong> <?= e($submitted['subject']) ?></p>
                <p><strong>Nội dung:</strong> <?= nl2br(e($submitted['message'])) ?></p>
                <p><strong>Tên file mới:</strong> <?= e($newFileName) ?></p>
                <?php if ($uploadedPath !== ''): ?>
                    <img class="avatar-preview" src="<?= e($uploadedPath) ?>" alt="Ảnh đại diện">
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" novalidate>
            <div class="field">
                <label for="name">Họ tên</label>
                <input type="text" id="name" name="name" placeholder="Lê Văn Hào" value="<?= e($data['name']) ?>" class="<?= isset($errors['name']) ? 'invalid' : '' ?>">
                <?php if (isset($errors['name'])): ?>
                    <p class="error"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="haovanle@edu.vn" value="<?= e($data['email']) ?>" class="<?= isset($errors['email']) ? 'invalid' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                    <p class="error"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="subject">Chủ đề</label>
                <select id="subject" name="subject" class="<?= isset($errors['subject']) ? 'invalid' : '' ?>">
                    <?php foreach ($subjects as $item): ?>
                        <option value="<?= e($item) ?>" <?= $data['subject'] === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['subject'])): ?>
                    <p class="error"><?= e($errors['subject']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="message">Nội dung</label>
                <textarea id="message" name="message" placeholder="Nhập nội dung liên hệ..." class="<?= isset($errors['message']) ? 'invalid' : '' ?>"><?= e($data['message']) ?></textarea>
                <?php if (isset($errors['message'])): ?>
                    <p class="error"><?= e($errors['message']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="avatar">Ảnh đại diện</label>
                <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.gif,.webp" class="<?= isset($errors['avatar']) ? 'invalid' : '' ?>">
                <p class="hint">JPG, JPEG, PNG, GIF, WEBP — tối đa 2MB.</p>
                <?php if (isset($errors['avatar'])): ?>
                    <p class="error"><?= e($errors['avatar']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Gửi liên hệ</button>
        </form>
    </div>
</body>
</html>