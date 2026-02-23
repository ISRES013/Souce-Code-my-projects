<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ช่องการติดต่อเรา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background-color: #f8fafc;
        }

        .bg-primary {
            background-color: #064e3b;
        }

        .text-primary {
            color: #064e3b;
        }

        .border-primary {
            border-color: #064e3b;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px -5px rgba(6, 78, 59, 0.2);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    <nav class="p-4 md:p-6">
        <div class="max-w-6xl mx-auto">
            <a href="index.php" class="inline-flex items-center gap-2 text-primary font-medium hover:opacity-80 transition-all group">
                <div class="w-10 h-10 rounded-full bg-white shadow-md flex items-center justify-center group-hover:-translate-x-1 transition-transform">
                    <i class="fa-solid fa-arrow-left"></i>
                </div>
                <span>ย้อนกลับไปหน้าหลัก</span>
            </a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4 md:p-8">
        <div class="max-w-6xl w-full bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

            <div class="md:w-5/12 bg-primary p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
                <div class="relative z-10">
                    <h1 class="text-4xl font-bold mb-4">ติดต่อเรา</h1>
                    <p class="text-green-100 text-lg opacity-90 leading-relaxed">
                        หากคุณมีคำถามหรือต้องการคำปรึกษาเพิ่มเติม สามารถติดต่อเราได้ตามช่องทางต่างๆ เราพร้อมให้บริการคุณเสมอ
                    </p>
                </div>

                <div class="my-12 flex justify-center z-10">
                    <div class="w-48 h-48 rounded-full border-4 border-green-700/30 flex items-center justify-center bg-green-800/20">
                        <i class="fa-solid fa-paper-plane text-6xl text-green-200 animate-bounce"></i>
                    </div>
                </div>

                <div class="z-10">
                    <p class="text-sm text-green-300">เวลาทำการ:</p>
                    <p class="text-md">จันทร์ - ศุกร์ | 09:00 - 17:00 น.</p>
                </div>

                <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-green-700 rounded-full opacity-20"></div>
            </div>

            <div class="md:w-7/12 p-8 md:p-12 lg:p-16">
                <h2 class="text-2xl font-semibold text-gray-800 mb-8">ช่องทางการติดต่อ</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <div class="contact-card p-6 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-green-100 text-primary rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-solid fa-phone text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-700">โทรศัพท์</h3>
                        <p class="text-gray-500 mt-1">036-511-232</p>
                    </div>

                    <div class="contact-card p-6 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-green-100 text-primary rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-solid fa-envelope text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-700">อีเมล</h3>
                        <p class="text-gray-500 mt-1 text-sm break-all">ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษา วิทยาลัยเทคนิคสิงห์บุรี</p>
                    </div>


                    <a href="#" class="contact-card p-6 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col items-center text-center hover:bg-white transition-colors">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-brands fa-facebook-f text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-700">Facebook</h3>
                        <p class="text-gray-500 mt-1">ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษา วิทยาลัยเทคนิคสิงห์บุรี</p>
                    </a>


                    <a href="#" class="contact-card p-6 bg-gray-50 rounded-2xl border border-gray-100 flex flex-col items-center text-center hover:bg-white transition-colors">
                        <div class="w-12 h-12 bg-gray-900 text-white rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-brands fa-tiktok text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-700">TikTok</h3>
                        <p class="text-gray-500 mt-1">ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษา วิทยาลัยเทคนิคสิงห์บุรี</p>
                    </a>

                </div>


                <div class="mt-8 p-6 bg-primary/5 rounded-2xl border-l-4 border-primary">
                    <div class="flex items-start gap-4">
                        <div class="text-primary mt-1">
                            <i class="fa-solid fa-location-dot text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">ที่อยู่สำนักงาน</h3>
                            <p class="text-gray-600 mt-1 text-sm leading-relaxed">
                                เลขที่ 4 ถนนวิไลจิตต์ ตำบลบางพุทรา อำเภอเมือง จังหวัดสิงห์บุรี 16000
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <footer class="w-full">
        <?php include 'footer.php'; ?>
    </footer>

    <script>
        function copyToClipboard(text) {
            const tempInput = document.createElement("input");
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);

            const toast = document.getElementById('toast');
            toast.style.opacity = '1';
            setTimeout(() => {
                toast.style.opacity = '0';
            }, 2000);
        }
    </script>
</body>

</html>