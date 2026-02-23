<?php
$msg = "";

// กำหนดรหัสยืนยันสำหรับตั้งรหัสใหม่ (เปลี่ยนได้ที่โค้ด)
$verify_code = "sbtc-ovec1234";

if(isset($_POST['reset'])) {

    $input_code = $_POST['verify'];
    $new_pass = $_POST['new'];

    if($input_code === $verify_code) {
        // อ่านไฟล์ JSON
        $data = json_decode(file_get_contents('password.json'), true);
        // อัปเดตรหัสผ่านใหม่
        $data['password'] = password_hash($new_pass, PASSWORD_DEFAULT);
        file_put_contents('password.json', json_encode($data, JSON_PRETTY_PRINT));
        $msg = "✔ ตั้งรหัสผ่านใหม่เรียบร้อย!";
    } else {
        $msg = "❌ รหัสยืนยันไม่ถูกต้อง!";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตั้งรหัสผ่านใหม่</title>
    <link rel="stylesheet" href="css/forgot.css">
</head>
<body>

<div class="reset-container">
    <h2>ตั้งรหัสผ่านใหม่</h2>

    <form method="post">
        <input type="text" name="verify" placeholder="กรอกรหัสยืนยัน" required>
        <input type="password" name="new" placeholder="รหัสผ่านใหม่" required>
        <button name="reset">ตั้งรหัสผ่านใหม่</button>
    </form>

    <?php 
    if($msg) {
        $class = strpos($msg, '✔') !== false ? 'success' : 'error';
        echo "<p class='message $class'>$msg</p>"; 
    }
    ?>
</div>

<a href="login.php">⬅ กลับสู่หน้าเข้าสู่ระบบ</a>

</body>
</html>