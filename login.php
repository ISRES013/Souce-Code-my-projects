<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (file_exists('password.json')) {
        $json = json_decode(file_get_contents('password.json'), true);
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === $json['username'] && password_verify($password, $json['password'])) {
            $_SESSION['admin_logged'] = true;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "❌ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "❌ ไม่พบไฟล์ฐานข้อมูลผู้ใช้";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>
    <section class="container">
        <div class="login-container">
            <div class="circle circle-one"></div>
            <div class="form-container">
                <img src="https://raw.githubusercontent.com/hicodersofficial/glassmorphism-login-form/master/assets/illustration.png" alt="illustration" class="illustration" />
                <h1 class="opacity">LOGIN</h1>

                <form method="post">
                    <?php if ($error) echo "<p class='error-msg'>$error</p>"; ?>
                    <input type="text" name="username" placeholder="ชื่อผู้ใช้" required />
                    <input type="password" name="password" placeholder="รหัสผ่าน" required />
                    <button type="submit" class="opacity">เข้าสู่ระบบ</button>
                </form>

                <div class="register-forget opacity">
                    <a href="forgot.php">ลืมรหัสผ่าน ?</a>
                </div>

                <div class="back-to-index opacity">
                    <a href="index.php" class="btn-back">
                        <span class="arrow">❮</span> ย้อนกลับหน้าหลัก
                    </a>
                </div>
            </div>
            <div class="circle circle-two"></div>
        </div>

        <div class="theme-btn-container"></div>
    </section>

    <script src=".//่js/login.js"></script>
</body>

</html>