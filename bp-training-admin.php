<?php
$json_file = 'bp-training-db.json';
$upload_dir = 'uploads/';
$files_dir = 'files/';

if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
if (!file_exists($files_dir)) mkdir($files_dir, 0777, true);

$data = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];
if (!$data) $data = [];

if (isset($_POST['save_post'])) {
    $id = $_POST['id'] ?: time();
    $year = $_POST['year'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $final_images = [];
    if (isset($_POST['existing_images'])) {
        foreach ($_POST['existing_images'] as $img_data) {
            if (strpos($img_data, $upload_dir) !== false) {
                $final_images[] = $img_data;
            } else if (strpos($img_data, 'data:image') !== false) {
                list($type, $data_img) = explode(';', $img_data);
                list(, $data_img)      = explode(',', $data_img);
                $new_filename = $upload_dir . time() . '_' . uniqid() . '.png';
                file_put_contents($new_filename, base64_decode($data_img));
                $final_images[] = $new_filename;
            }
        }
    }

    $final_attachments = [];
    if (isset($_POST['old_files_path'])) {
        foreach ($_POST['old_files_path'] as $index => $path) {
            $final_attachments[] = [
                "name" => $_POST['old_files_name'][$index],
                "path" => $path
            ];
        }
    }

    if (!empty($_FILES['attachments']['name'][0])) {
        foreach ($_FILES['attachments']['name'] as $key => $name) {
            if ($_FILES['attachments']['error'][$key] == 0) {
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $new_path = $files_dir . time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['attachments']['tmp_name'][$key], $new_path)) {
                    $final_attachments[] = ["name" => $name, "path" => $new_path];
                }
            }
        }
    }

    $new_entry = [
        "id" => (int)$id,
        "year" => $year,
        "title" => $title,
        "content" => $content,
        "images" => $final_images,
        "attachments" => $final_attachments
    ];

    if (!empty($_POST['id'])) {
        foreach ($data as $key => $item) {
            if ($item['id'] == $id) {
                $data[$key] = $new_entry;
                break;
            }
        }
    } else {
        $data[] = $new_entry;
    }

    file_put_contents($json_file, json_encode(array_values($data), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: bp-training-admin.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $data = array_values(array_filter($data, fn($item) => $item['id'] != $_GET['delete_id']));
    file_put_contents($json_file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: bp-training-admin.php");
    exit();
}

$filter_year = $_GET['filter_year'] ?? '';
$display_data = $filter_year ? array_filter($data, fn($item) => $item['year'] == $filter_year) : $data;
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Admin - Manage BP Training</title>
    <link rel="stylesheet" href="./css/bp-training-admin.css">
    <style>
        .file-item {
            background: #f8f9fa;
            padding: 5px 10px;
            margin: 5px 0;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
        }

        .preview-area {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .img-item {
            position: relative;
            width: 80px;
            height: 80px;
        }

        .img-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
        }

        .btn-remove-img {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            width: 20px;
            height: 20px;
            z-index: 10;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header-actions">
            <a href="dashboard.php" class="btn btn-gray">← กลับหน้า Dashboard</a>
            <h2>จัดการการอบรมเขียนแผนธุรกิจ</h2>
        </div>

        <form action="" method="POST" id="main-form" enctype="multipart/form-data">
            <input type="hidden" name="id" id="post-id">
            <div class="form-group">
                <label>ปี (พ.ศ.):</label>
                <input type="number" name="year" id="post-year" required>
            </div>
            <div class="form-group">
                <label>หัวข้อ:</label>
                <input type="text" name="title" id="post-title" required>
            </div>
            <div class="form-group">
                <label>รายละเอียด:</label>
                <textarea name="content" id="post-content" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>รูปภาพกิจกรรม (เลือกหลายรูปพร้อมกันได้ ลำดับจะเรียงตามที่เลือก):</label>
                <input type="file" id="file-selector" multiple accept="image/*">
                <div id="preview-container" class="preview-area"></div>
            </div>

            <div class="form-group" style="border: 1px dashed #007bff; padding: 15px; border-radius: 8px;">
                <label><b>แนบไฟล์เอกสาร (PDF, Word, Excel, อื่นๆ):</b></label>
                <input type="file" name="attachments[]" multiple style="margin-bottom: 10px;">
                <div id="old-files-container"></div>
            </div>

            <button type="submit" name="save_post" class="btn btn-blue">บันทึกข้อมูล</button>
            <button type="button" onclick="resetForm()" class="btn btn-gray">ล้างค่า</button>
        </form>

        <hr>

        <table>
            <thead>
                <tr>
                    <th>ปี</th>
                    <th>หัวข้อ</th>
                    <th>รูป/ไฟล์</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($display_data as $item): ?>
                    <tr>
                        <td><?= $item['year'] ?></td>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td>
                            🖼️ <?= count($item['images']) ?> | 📄 <?= count($item['attachments'] ?? []) ?>
                        </td>
                        <td>
                            <button class="btn btn-blue" onclick='editPost(<?= json_encode($item) ?>)'>แก้ไข</button>
                            <a href="?delete_id=<?= $item['id'] ?>" class="btn btn-red" onclick="return confirm('ลบหรือไม่?')">ลบ</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        const fileSelector = document.getElementById('file-selector');
        const previewContainer = document.getElementById('preview-container');
        const oldFilesContainer = document.getElementById('old-files-container');

        function createPreviewItem(src) {
            const div = document.createElement('div');
            div.className = 'img-item';
            div.innerHTML = `
        <img src="${src}">
        <button type="button" class="btn-remove-img" onclick="this.parentElement.remove()">×</button>
        <input type="hidden" name="existing_images[]" value="${src}">
    `;
            previewContainer.appendChild(div);
        }

        fileSelector.addEventListener('change', async function(e) {
            const files = Array.from(e.target.files);

            const readFileAsDataURL = (file) => {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onload = (event) => resolve(event.target.result);
                    reader.onerror = (err) => reject(err);
                    reader.readAsDataURL(file);
                });
            };

            try {
                const results = await Promise.all(files.map(file => readFileAsDataURL(file)));

                results.forEach(src => createPreviewItem(src));
            } catch (error) {
                console.error("เกิดข้อผิดพลาดในการอ่านไฟล์:", error);
            }

            fileSelector.value = '';
        });

        function editPost(item) {
            resetForm();
            document.getElementById('post-id').value = item.id;
            document.getElementById('post-year').value = item.year;
            document.getElementById('post-title').value = item.title;
            document.getElementById('post-content').value = item.content;

            if (item.images) {
                item.images.forEach(img => createPreviewItem(img));
            }

            if (item.attachments) {
                item.attachments.forEach(file => {
                    const div = document.createElement('div');
                    div.className = 'file-item';
                    div.innerHTML = `<span>📄 ${file.name}</span>
                             <button type="button" onclick="this.parentElement.remove()" style="color:red; border:none; background:none; cursor:pointer;">ลบ</button>
                             <input type="hidden" name="old_files_name[]" value="${file.name}">
                             <input type="hidden" name="old_files_path[]" value="${file.path}">`;
                    oldFilesContainer.appendChild(div);
                });
            }
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function resetForm() {
            document.getElementById('main-form').reset();
            document.getElementById('post-id').value = '';
            previewContainer.innerHTML = '';
            oldFilesContainer.innerHTML = '';
        }
    </script>
</body>

</html>