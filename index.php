<?php
$jsonFile = 'data/news.json';
$news = file_exists($jsonFile)
    ? json_decode(file_get_contents($jsonFile), true)
    : [];

if (!is_array($news)) $news = [];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษา วิทยาลัยเทคนิคสิงห์บุรี</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/index.css">

    <style>
        @media screen and (max-width: 768px) {
            .dropdown-menu {
                display: none;
                background-color: #f9f9f9;
                padding-left: 20px;
                position: static; 
                box-shadow: none;
                opacity: 1;
                visibility: visible;
                transform: none;
            }

            .dropdown.active .dropdown-menu {
                display: block;
            }

            .dropdown.active .arrow {
                transform: rotate(180deg);
            }
            
            .dropdown.active > a {
                background-color: #f0f0f0;
                color: #44c933;
            }
        }
    </style>
</head>
<body> 

    <header class="banner">
        <img src=".//baner/Banner.png" alt="Banner ศูนย์บ่มเพาะ">
    </header>

    <nav class="navbar">

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="menu" id="nav-list">

            <li>
                <a href="bp-training.php">
                    <i class="fa-solid fa-pen-to-square"></i>
                    การอบรมเขียนแผนธุรกิจ
                </a>
            </li>

            <li>
                <a href="evaluate-plan.php">
                    <i class="fa-solid fa-clipboard-check"></i>
                    การประเมินแผนธุรกิจ
                </a>
            </li>

            <li>
                <a href="site-visit.php">
                    <i class="fa-solid fa-bus"></i>
                    การศึกษาดูงานศูนย์บ่มเพาะ
                </a>
            </li>

            <li>
                <a href="business-supervision.php">
                    <i class="fa-solid fa-chart-line"></i>
                    การนิเทศติดตามธุรกิจ
                </a>
            </li>

            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="fa-solid fa-building-circle-check"></i>
                    การประเมินศูนย์บ่มเพาะ
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="incubator-eval.php"><i class="fa-solid fa-map"></i> ระดับจังหวัด</a></li>
                    <li><a href="incu-eval-region.php"><i class="fa-solid fa-map-location-dot"></i> ระดับภาค</a></li>
                    <li><a href="incu-eval-nation.php"><i class="fa-solid fa-flag"></i> ระดับประเทศ</a></li>
                </ul>
            </li>

            <li>
                <a href="incubator-learning.php">
                    <i class="fa-solid fa-book-open-reader"></i>
                    แหล่งเรียนรู้ศูนย์บ่มเพาะ
                </a>
            </li>

            <li>
                <a href="personnel.php">
                    <i class="fa-solid fa-sitemap"></i>
                    โครงสร้างบุคลากรศูนย์บ่มเพาะ
                </a>
            </li>

            <li class="dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="fa-solid fa-headset"></i>
                    ติดต่อสอบถาม
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="messenger-user.php"><i class="fa-solid fa-comments"></i> พูดคุยสอบถามแอดมิน</a></li>
                    <li><a href="contact.php"><i class="fa-solid fa-phone"></i> ช่องทางการติดต่อเรา</a></li>
                    <li><a href="login.php"><i class="fa-solid fa-code"></i> ผู้ดูแลระบบ</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <?php include 'new.php'; ?>

    <?php include 'footer.php'; ?>
    
<script>
    const menuToggle = document.getElementById('mobile-menu');
    const navList = document.getElementById('nav-list');

    if (menuToggle && navList) {
        menuToggle.addEventListener('click', () => {
            navList.classList.toggle('active');
            menuToggle.classList.toggle('is-active');
        });
    }

    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function (e) {

            if (window.innerWidth <= 768) {
                e.preventDefault();

                const currentDropdown = this.parentElement;

                document.querySelectorAll('.dropdown').forEach(dropdown => {
                    if (dropdown !== currentDropdown) {
                        dropdown.classList.remove('active');
                    }
                });

                currentDropdown.classList.toggle('active');
            }
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            document.querySelectorAll('.dropdown').forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        }
    });
</script>


</body>
</html>