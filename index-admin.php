<?php
$jsonFile = 'data/news.json';
$newsData = json_decode(file_get_contents($jsonFile), true) ?: [];
$fileDir = "files/";
if (!file_exists($fileDir)) mkdir($fileDir, 0777, true);


if (isset($_GET['delete_id'])) {
    $targetId = $_GET['delete_id'];
    foreach ($newsData as $key => $news) {
        if ($news['id'] == $targetId) {
            if (!empty($news['images'])) {
                foreach ($news['images'] as $img) {
                    @unlink($img);
                }
            }
            if (!empty($news['files'])) {
                foreach ($news['files'] as $f) {
                    @unlink($f['path']);
                }
            }
            unset($newsData[$key]);
            break;
        }
    }
    file_put_contents($jsonFile, json_encode(array_values($newsData), JSON_UNESCAPED_UNICODE));
    header("Location: index-admin.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_news'])) {
    $id = $_POST['id'] ?: uniqid();
    $title = $_POST['title'];
    $content = $_POST['content'];
    $uploadedImages = $_POST['existing_images'] ?? [];
    $uploadedFiles = [];

    if (isset($_POST['existing_files_path'])) {
        foreach ($_POST['existing_files_path'] as $index => $path) {
            $uploadedFiles[] = ['name' => $_POST['existing_files_name'][$index], 'path' => $path];
        }
    }

    if (!empty($_FILES['images']['name'][0])) {
        if (!file_exists("img/")) mkdir("img/", 0777, true);
        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['images']['error'][$key] == 0) {
                $fileName = time() . '_' . $_FILES['images']['name'][$key];
                move_uploaded_file($tmpName, "img/" . $fileName);
                $uploadedImages[] = "img/" . $fileName;
            }
        }
    }

    if (!empty($_FILES['attachments']['name'][0])) {
        foreach ($_FILES['attachments']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['attachments']['error'][$key] == 0) {
                $originalName = $_FILES['attachments']['name'][$key];
                $filePath = $fileDir . time() . '_' . $originalName;
                move_uploaded_file($tmpName, $filePath);
                $uploadedFiles[] = ['name' => $originalName, 'path' => $filePath];
            }
        }
    }

    $newItem = [
        'id' => $id,
        'title' => $title,
        'content' => $content,
        'images' => $uploadedImages,
        'files' => $uploadedFiles,
        'date' => date('Y-m-d H:i')
    ];

    $found = false;
    if (!empty($_POST['id'])) {
        foreach ($newsData as &$item) {
            if ($item['id'] == $id) {
                $item = $newItem;
                $found = true;
                break;
            }
        }
    }
    if (!$found) array_unshift($newsData, $newItem);

    file_put_contents($jsonFile, json_encode(array_values($newsData), JSON_UNESCAPED_UNICODE));
    header("Location: index-admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Admin - จัดการข่าวสาร</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #064e3b;
            --danger: #b91c1c;
            --gray: #6b7280;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h2 {
            color: var(--primary);
            margin: 0;
        }

        input[type="text"],
        textarea {
            width: 100%;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            box-sizing: border-box;
            font-family: inherit;
        }

        textarea {
            height: 120px;
        }


        .preview-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
            min-height: 50px;
        }

        .preview-item {
            position: relative;
            width: 100px;
            height: 100px;
            border: 2px solid #eee;
            padding: 4px;
            border-radius: 8px;
            background: #fff;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        .remove-img-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            border: 2px solid white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .new-badge {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 9px;
            text-align: center;
            border-bottom-left-radius: 6px;
            border-bottom-right-radius: 6px;
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .news-item {
            background: #fff;
            border: 1px solid #eee;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #444;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="top-nav">
            <a href="dashboard.php" class="btn"><i class="fas fa-arrow-left"></i> ย้อนกลับ</a>
            <h2>ระบบจัดการข่าวสาร</h2>
        </div>

        <form id="newsForm" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" id="newsId">

            <label>หัวข้อข่าวสาร</label>
            <input type="text" name="title" id="title" placeholder="ระบุหัวข้อข่าวสาร..." required>

            <label>รายละเอียด</label>
            <textarea name="content" id="content" placeholder="ระบุรายละเอียดข่าวสาร..." required></textarea>

            <label>รูปภาพประกอบ (เลือกได้หลายรูป)</label>
            <div id="imagePreview" class="preview-container">
            </div>
            <input type="file" name="images[]" id="imageInput" multiple accept="image/*">

            <label style="margin-top:15px;">แนบไฟล์เอกสาร</label>
            <div id="filePreview" class="file-preview-list"></div>
            <input type="file" name="attachments[]" multiple style="margin-bottom: 20px;">

            <div style="display: flex; gap: 10px;">
                <button type="submit" name="save_news" class="btn"><i class="fas fa-save"></i> บันทึกข้อมูล</button>
                <button type="button" class="btn" style="background:var(--gray);" onclick="location.href='index-admin.php'">ล้างฟอร์ม</button>
            </div>
        </form>

        <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

        <h3>รายการข่าวสารล่าสุด</h3>
        <?php foreach ($newsData as $news): ?>
            <div class="news-item">
                <div class="news-info">
                    <strong style="color:var(--primary); font-size: 1.1rem;"><?php echo htmlspecialchars($news['title'] ?? 'ไม่มีหัวข้อ'); ?></strong>
                    <p style="margin: 5px 0; font-size: 0.9rem; color: #666;"><?php echo mb_strimwidth($news['content'], 0, 100, "..."); ?></p>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btn" style="background:#eab308;" onclick='editNews(<?php echo json_encode($news); ?>)'><i class="fas fa-edit"></i></button>
                    <a href="?delete_id=<?php echo $news['id']; ?>" class="btn" style="background:var(--danger);" onclick="return confirm('ยืนยันการลบข่าวสารนี้?')"><i class="fas fa-trash"></i></a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');


        imageInput.addEventListener('change', function() {

            Array.from(this.files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'preview-item';
                        div.innerHTML = `
                        <img src="${e.target.result}">
                        <div class="new-badge">เตรียมอัปโหลด</div>
                        <span class="remove-img-btn" onclick="this.parentElement.remove()">×</span>
                    `;
                        imagePreview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });


        function editNews(data) {
            document.getElementById('newsId').value = data.id;
            document.getElementById('title').value = data.title || '';
            document.getElementById('content').value = data.content;


            imagePreview.innerHTML = '';


            if (data.images && data.images.length > 0) {
                data.images.forEach(img => {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    div.innerHTML = `
                    <img src="${img}">
                    <input type="hidden" name="existing_images[]" value="${img}">
                    <span class="remove-img-btn" onclick="this.parentElement.remove()">×</span>
                `;
                    imagePreview.appendChild(div);
                });
            }


            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>

</body>

</html>