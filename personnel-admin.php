<?php
$file = "personnel-data.json";
$data = json_decode(file_get_contents($file), true);


if (isset($_POST['add'])) {
    $imageName = "";

    if (!empty($_FILES['photo']['name'])) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $imageName = time() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $imageName);
    }

    $data[] = [
        "name" => $_POST['name'],
        "position" => $_POST['position'],
        "photo" => $imageName
    ];

    file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: personnel-admin.php");
    exit;
}


if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $currentImage = $data[$id]['photo'];
    $newImage = $currentImage;


    if (isset($_POST['delete_photo_flag']) && $_POST['delete_photo_flag'] == '1') {
        if ($currentImage) {
            @unlink("uploads/" . $currentImage);
        }
        $newImage = "";
    }

    if (!empty($_FILES['photo']['name'])) {
        if ($newImage && file_exists("uploads/" . $newImage)) {
            @unlink("uploads/" . $newImage);
        }

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $generatedName = time() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $generatedName);
        $newImage = $generatedName;
    }

    $data[$id]['name'] = $_POST['name'];
    $data[$id]['position'] = $_POST['position'];
    $data[$id]['photo'] = $newImage;

    file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: personnel-admin.php");
    exit;
}

if (isset($_GET['delete'])) {
    if (!empty($data[$_GET['delete']]['photo'])) {
        @unlink("uploads/" . $data[$_GET['delete']]['photo']);
    }
    unset($data[$_GET['delete']]);
    $data = array_values($data);
    file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    header("Location: personnel-admin.php");
    exit;
}

$editData = null;
if (isset($_GET['edit'])) {
    $editData = $data[$_GET['edit']];
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มข้อมูลบุคคลากร</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href=".//css/personnel-admin.css">
    <style>
        .img-preview-container {
            text-align: center;
            margin-bottom: 20px;
            position: relative;
        }

        .preview-img {
            max-width: 150px;
            max-height: 150px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            display: none;
            margin: 0 auto;
        }

        .btn-remove-photo {
            background-color: #fee2e2;
            color: #ef4444;
            border: 1px solid #fecaca;
            padding: 5px 12px;
            font-size: 0.8rem;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            display: none;
            transition: all 0.2s;
        }

        .btn-remove-photo:hover {
            background-color: #ef4444;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2><?= $editData ? "แก้ไขบุคลากร" : "เพิ่มบุคลากรศูนย์บ่มเพาะ วิทยาลัยเทคนิคสิงห์บุรี" ?></h2>

        <form method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="ชื่อ - นามสกุล" required
                value="<?= $editData['name'] ?? '' ?>">
            <input type="text" name="position" placeholder="ตำแหน่ง" required
                value="<?= $editData['position'] ?? '' ?>">

            <div class="img-preview-container">
                <img id="previewImage" class="preview-img"
                    src="<?= ($editData && !empty($editData['photo'])) ? 'uploads/' . $editData['photo'] : '' ?>"
                    style="<?= ($editData && !empty($editData['photo'])) ? 'display:block;' : '' ?>">

                <button type="button" id="removePhotoBtn" class="btn-remove-photo"
                    style="<?= ($editData && !empty($editData['photo'])) ? 'display:inline-block;' : '' ?>">
                    <i class="fa-solid fa-trash"></i> เอารูปออก
                </button>
            </div>

            <input type="file" name="photo" id="photoInput" accept="image/*">

            <input type="hidden" name="delete_photo_flag" id="deletePhotoFlag" value="0">

            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $_GET['edit'] ?>">
                <div style="display:flex; gap:10px;">
                    <button type="submit" name="update" class="update">บันทึกการแก้ไข</button>
                    <a href="personnel-admin.php" class="cancel">ยกเลิก</a>
                </div>
            <?php else: ?>
                <button type="submit" name="add" class="add">เพิ่มข้อมูล</button>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>รูป</th>
                    <th>ชื่อ</th>
                    <th>ตำแหน่ง</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $i => $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['photo'])): ?>
                                <img src="uploads/<?= $p['photo'] ?>">
                            <?php else: ?>
                                <div style="width:48px; height:48px; background:#e2e8f0; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#94a3b8;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['position']) ?></td>
                        <td class="action">
                            <a class="edit" href="?edit=<?= $i ?>">แก้ไข</a>
                            <a class="delete" href="?delete=<?= $i ?>" onclick="return confirm('ลบข้อมูล?')">ลบ</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="back-btn-container" style="margin-top:30px; text-align:center;">
            <a href="dashboard.php" class="back-btn" style="text-decoration: none; color: #555;">
                ← ย้อนกลับไปหน้า Dashboard
            </a>
        </div>

    </div>

    <script>
        const photoInput = document.getElementById('photoInput');
        const previewImage = document.getElementById('previewImage');
        const removePhotoBtn = document.getElementById('removePhotoBtn');
        const deletePhotoFlag = document.getElementById('deletePhotoFlag');

        photoInput.addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {

                    previewImage.src = e.target.result;
                    previewImage.style.display = 'block';

                    removePhotoBtn.style.display = 'inline-block';

                    deletePhotoFlag.value = '0';
                }

                reader.readAsDataURL(file);
            }
        });


        removePhotoBtn.addEventListener('click', function() {

            previewImage.style.display = 'none';
            previewImage.src = '';


            photoInput.value = '';


            removePhotoBtn.style.display = 'none';

            deletePhotoFlag.value = '1';
        });
    </script>

</body>

</html>