<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษา วิทยาลัยเทคนิคสิงห์บุรี</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Sarabun', 'sans-serif']
                    },
                    colors: {
                        primary: '#064e3b',
                        'primary-dark': '#043629',
                        'primary-light': '#f0fdf4'
                    }
                }
            }
        }
    </script>
</head>

<body class="flex flex-col min-h-screen">

    <header class="banner">
        <img src="./baner/Banner.png" alt="Banner">
    </header>

    <nav class="navbar shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-1">
                <div class="md:hidden flex items-center">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center mr-2">
                        <i class="ri-admin-line text-white"></i>
                    </div>
                    <span class="font-bold text-primary">ศูนย์บ่มเพาะฯ</span>
                </div>

                <button id="mobile-btn" class="md:hidden text-2xl text-primary p-2 focus:outline-none">
                    <i class="ri-menu-3-line" id="menu-icon"></i>
                </button>

                <ul id="nav-menu" class="md:flex md:items-center md:justify-center w-full">
                    <li>
                        <a href="index-admin.php" class="nav-link-item flex items-center px-4 py-4 text-gray-700 hover:text-primary font-medium">
                            <i class="ri-home-4-line mr-2"></i> ข่าวสาร/กิจกรรม
                        </a>
                    </li>
                    <li class="relative dropdown">
                        <button class="nav-link-item w-full flex items-center justify-between px-4 py-4 text-gray-700 hover:text-primary font-medium transition-colors">
                            <span><i class="ri-dashboard-line mr-2"></i> จัดการกิจกรรมหลัก</span>
                            <i class="ri-arrow-down-s-line ml-1"></i>
                        </button>
                        <ul class="dropdown-menu hidden md:absolute left-0 w-64 bg-white shadow-xl rounded-xl border border-gray-100 py-2 mt-0">
                            <li><a href="bp-training-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">การอบรมเขียนแผนธุรกิจ</a></li>
                            <li><a href="evaluate-plan-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">การประเมินแผนธุรกิจ</a></li>
                            <li><a href="site-visit-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">การศึกษาดูงาน</a></li>
                            <li><a href="business-supervision-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">การนิเทศติดตามธุรกิจ</a></li>
                            <li><a href="incubator-learning-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">แหล่งเรียนรู้ศูนย์บ่มเพาะ</a></li>
                        </ul>
                    </li>
                    <li class="relative dropdown">
                        <button class="nav-link-item w-full flex items-center justify-between px-4 py-4 text-gray-700 hover:text-primary font-medium transition-colors">
                            <span><i class="ri-hotel-line mr-2"></i> การประเมินศูนย์บ่มเพาะ</span>
                            <i class="ri-arrow-down-s-line ml-1"></i>
                        </button>
                        <ul class="dropdown-menu hidden md:absolute left-0 w-56 bg-white shadow-xl rounded-xl border border-gray-100 py-2 mt-0">
                            <li><a href="incubator-eval-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">ระดับจังหวัด</a></li>
                            <li><a href="incu-eval-region-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">ระดับภาค</a></li>
                            <li><a href="incu-eval-nation-admin.php" class="block px-4 py-2.5 hover:bg-primary hover:text-white transition-colors">ระดับประเทศ</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="personnel-admin.php" class="nav-link-item flex items-center px-4 py-4 text-gray-700 hover:text-primary font-medium">
                            <i class="ri-team-line mr-2"></i> เพิ่มบุคลากร
                        </a>
                    </li>
                    <li>
                        <a href="messenger-admin.php" class="nav-link-item flex items-center px-4 py-4 text-gray-700 hover:text-primary font-medium">
                            <i class="ri-chat-3-line mr-2"></i> ตอบกลับข้อความ
                        </a>
                    </li>
                    <li class="px-4 py-2 md:py-0">
                        <a href="logout.php" class="flex items-center justify-center px-6 py-2 bg-red-600 text-white rounded-full hover:bg-red-700 transition-all shadow-md font-medium">
                            <i class="ri-logout-box-r-line mr-2"></i> ออกจากระบบ
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-8 md:py-12">
        <div class="bg-white/80 backdrop-blur-md p-8 md:p-12 rounded-[2.5rem] shadow-2xl border border-white">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary">ยินดีต้อนรับ แอดมิน 👋</h2>
                    <p class="text-gray-600 mt-2 text-lg">กรุณาเลือกเมนูเพื่อจัดการข้อมูลระบบ</p>
                </div>
                <div class="flex gap-3">
                    <div class="bg-primary/10 text-primary px-5 py-3 rounded-2xl border border-primary/20 font-bold">
                        <i class="ri-user-settings-line mr-1"></i>ศูนย์บ่มเพาะผู้ประกอบการอาขีวศึกษา วิทยาลัยเทคนิคสิงห์บุรี
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer-admin.php'; ?>

    <script>
        const mobileBtn = document.getElementById('mobile-btn');
        const navMenu = document.getElementById('nav-menu');
        const menuIcon = document.getElementById('menu-icon');

        mobileBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            if (navMenu.classList.contains('active')) {
                menuIcon.classList.replace('ri-menu-3-line', 'ri-close-line');
            } else {
                menuIcon.classList.replace('ri-close-line', 'ri-menu-3-line');
            }
        });

        const dropdownButtons = document.querySelectorAll('.dropdown > button');
        dropdownButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                if (window.innerWidth < 768) {
                    const subMenu = btn.nextElementSibling;
                    subMenu.classList.toggle('hidden');
                }
            });
        });
    </script>
</body>

</html>