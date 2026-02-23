<?php
$json_content = file_get_contents("personnel-data.json");
$data = json_decode($json_content, true);

if (!$data) { $data = []; } 
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บุคลากรศูนย์บ่มเพาะ วิทยาลัยเทคนิคสิงห์บุรี</title>
    <link rel="stylesheet" href="css/personnel.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="page-header">
        <div class="header-content">
            <h1>โครงสร้างบุคลากรศูนย์บ่มเพาะ</h1>
            <p class="college-name-top">วิทยาลัยเทคนิคสิงห์บุรี</p>
        </div>
    </header>

    <main class="content-wrapper">
        <div class="grid-container">
            <?php if (!empty($data)): ?>
                <?php foreach($data as $index => $p): ?>
                
                <div class="card person-rank-<?= $index + 1 ?>">
                    <div class="card-img-container">
                        <?php 
                            $img_path = (!empty($p['photo']) && file_exists("uploads/".$p['photo'])) 
                                        ? "uploads/".$p['photo'] 
                                        : "images/default-avatar.png"; 
                        ?>
                        <img src="<?= $img_path ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                    </div>
                    <div class="text-content">
                        <h3><?= htmlspecialchars($p['name']) ?></h3>
                        <p class="position-tag"><?= htmlspecialchars($p['position']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-users-slash"></i>
                    <p>ยังไม่มีข้อมูลบุคลากรในขณะนี้</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="container-nav">
            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span class="text">กลับหน้าหลัก</span>
            </a>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    
</body>
</html>