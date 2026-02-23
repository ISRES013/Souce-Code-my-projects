<?php
$db_file = 'business-supervision_db.json';
$data = file_exists($db_file) ? json_decode(file_get_contents($db_file), true) : [];
if (!is_array($data)) $data = [];

if (!empty($data)) {
    usort($data, function ($a, $b) {
        return $a['year'] <=> $b['year'];
    });
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษาวิทยาลัยเทคนิคสิงห์บุรี</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <link rel="stylesheet" href="./css/bp-training.css">

    <style>
        .btn-view-gallery {
            background-color: #064e3b;
            color: white;
            border-radius: 50px;
            padding: 5px 15px;
            font-size: 0.85rem;
            transition: all 0.3s;
            border: none;
        }

        .btn-view-gallery:hover {
            background-color: #0a6b4f;
            transform: scale(1.05);
            color: white;
        }

        .btn-back-home {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: white;
            color: #333;
            border-radius: 50px;
            padding: 10px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: bold;
        }

        .btn-back-home:hover {
            background: #1e90ff;
            color: white;
            transform: translateX(5px);
        }

        .fancybox__container {
            z-index: 2000 !important;
        }

        .modal-hidden-temporarily {
            opacity: 0 !important;
            pointer-events: none !important;
        }

        .modal-content {
            transition: opacity 0.3s ease;
        }
    </style>
</head>

<body>

    <a href="index.php" class="btn-back-home">
        <i class="fa-solid fa-house"></i> กลับหน้าหลัก
    </a>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark mb-2">การนิเทศติดตามธุรกิจ</h1>
            <p class="text-muted mb-4">รวบรวมกิจกรรมการนิเทศติดตามธุรกิจรายปี</p>

            <div class="d-flex justify-content-center">
                <select class="form-select w-auto shadow-sm px-4 py-2" id="yearFilter" onchange="filterData()" style="border-radius: 50px;">
                    <option value="all">📅 แสดงทุกปีการศึกษา</option>
                    <?php
                    if (!empty($data)) {
                        $years = array_unique(array_column($data, 'year'));
                        sort($years);
                        foreach ($years as $y) echo "<option value='$y'>ปีการศึกษา $y</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row" id="display-area">
            <?php if (!empty($data)): ?>
                <?php foreach ($data as $item): ?>
                    <div class="col-md-6 col-lg-4 mb-4 item-card" data-year="<?= $item['year'] ?>">
                        <div class="card h-100 training-card shadow-sm" onclick='showFullDetail(<?= json_encode($item, JSON_UNESCAPED_UNICODE) ?>)'>
                            <span class="year-badge">ปีการศึกษา <?= $item['year'] ?></span>

                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">
                                    <?php
                                    if (!empty($item['images'])):
                                        $preview_images = array_slice($item['images'], 0, 5);
                                        foreach ($preview_images as $img):
                                    ?>
                                            <div class="swiper-slide">
                                                <img src="<?= htmlspecialchars($img) ?>" loading="lazy" alt="Activity Image" style="width:100%; height:260px; object-fit:cover;">
                                            </div>
                                        <?php endforeach;
                                    else: ?>
                                        <div class="swiper-slide">
                                            <img src="https://via.placeholder.com/400x260?text=No+Image" alt="No Image">
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>

                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($item['title']) ?></h5>
                                <div class="card-content-preview text-muted">
                                    <?= htmlspecialchars(mb_substr($item['content'], 0, 100)) ?>...
                                </div>
                                <span class="btn-readmore text-primary d-block mt-2" style="font-weight:bold;">
                                    อ่านรายละเอียดและดูรูปทั้งหมด (<?= count($item['images'] ?? []) ?> รูป)...
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-3 opacity-50">
                    <p class="text-muted">ไม่พบข้อมูลการนิเทศติดตามธุรกิจในขณะนี้</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" id="detailModalContent" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-white mb-0" id="m-title"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2" id="m-year" style="font-size: 0.9rem; border-radius: 50px;"></span>
                        <div id="m-gallery-btn-container"></div>
                    </div>

                    <div id="m-content" class="full-content text-dark mb-4" style="line-height: 1.8; font-size: 1.1rem; white-space: pre-line;"></div>

                    <div id="m-hidden-gallery" style="display:none;"></div>

                    <div id="m-files-section" class="file-download-section"></div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" style="border-radius: 50px;">ปิดหน้าต่าง</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

    <script>
        const initSwiper = () => {
            new Swiper(".mySwiper", {
                loop: true,
                grabCursor: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true
                },
            });
        };
        initSwiper();

        function filterData() {
            const selectedYear = document.getElementById('yearFilter').value;
            const cards = document.querySelectorAll('.item-card');
            cards.forEach(card => {
                card.style.display = (selectedYear === 'all' || card.getAttribute('data-year') === selectedYear) ? 'block' : 'none';
            });
        }

        function showFullDetail(item) {
            document.getElementById('m-title').innerText = item.title;
            document.getElementById('m-year').innerText = 'ปีการศึกษา ' + item.year;
            document.getElementById('m-content').innerText = item.content;

            const galleryBtnContainer = document.getElementById('m-gallery-btn-container');
            const hiddenGallery = document.getElementById('m-hidden-gallery');
            galleryBtnContainer.innerHTML = '';
            hiddenGallery.innerHTML = '';

            if (item.images && item.images.length > 0) {
                galleryBtnContainer.innerHTML = `
                    <button class="btn btn-view-gallery shadow-sm" onclick="openFancybox()">
                        <i class="fa-solid fa-images me-2"></i>ดูรูปภาพทั้งหมด (${item.images.length})
                    </button>
                `;

                // ตรงนี้สำคัญ: Loop สร้าง Link รูปภาพให้ครบทุกรูป (แม้หน้าแรกจะโชว์แค่ 5)
                // เพื่อให้เวลาเปิด Gallery แล้วดูได้ครบ 30 รูป
                item.images.forEach((img, index) => {
                    const link = document.createElement('a');
                    link.href = img;
                    link.setAttribute('data-fancybox', 'gallery-' + item.id); // ใช้ item.id เพื่อแยก Group
                    link.setAttribute('data-caption', item.title + ' - รูปที่ ' + (index + 1));
                    hiddenGallery.appendChild(link);
                });
            }

            // จัดการไฟล์แนบ
            const fileSection = document.getElementById('m-files-section');
            fileSection.innerHTML = '';
            if (item.attachments && item.attachments.length > 0) {
                let html = '<h6 class="fw-bold mb-3"><i class="fa-solid fa-file-arrow-down me-2 text-primary"></i> ไฟล์เอกสารแนบ:</h6>';
                if (item.attachments.length === 1) {
                    const file = item.attachments[0];
                    html += `
                        <a href="${file.path}" download="${file.name}" class="btn btn-primary w-100 py-3 shadow-sm d-flex justify-content-center align-items-center gap-2" style="border-radius: 12px;">
                            <i class="fa-solid fa-download"></i>
                            <div class="text-start">
                                <div class="fw-bold">ดาวน์โหลดเอกสาร</div>
                                <div style="font-size: 0.7rem; opacity: 0.8;">${file.name}</div>
                            </div>
                        </a>`;
                } else {
                    html += `
                        <div class="dropdown">
                            <button class="btn btn-success w-100 py-3 dropdown-toggle d-flex justify-content-center align-items-center gap-2" type="button" data-bs-toggle="dropdown" style="border-radius: 12px;">
                                <i class="fa-solid fa-copy"></i> ดาวน์โหลดไฟล์ (${item.attachments.length} รายการ)
                            </button>
                            <ul class="dropdown-menu w-100 shadow border-0">
                                ${item.attachments.map(file => `
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center gap-2 border-bottom" href="${file.path}" download="${file.name}">
                                            <i class="fa-solid fa-file-lines text-secondary"></i>
                                            <span>${file.name}</span>
                                        </a>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>`;
                }
                fileSection.innerHTML = html;
                fileSection.style.display = 'block';
            } else {
                fileSection.style.display = 'none';
            }

            var myModal = new bootstrap.Modal(document.getElementById('detailModal'));
            myModal.show();
        }

        function openFancybox() {
            const firstLink = document.querySelector('#m-hidden-gallery a');
            if (firstLink) firstLink.click();
        }

        Fancybox.bind("[data-fancybox]", {
            Infinite: false,
            Carousel: {
                transition: "slide"
            },
            Images: {
                zoom: true
            },
            on: {
                init: () => {
                    const modalContent = document.getElementById('detailModalContent');
                    if (modalContent) modalContent.classList.add('modal-hidden-temporarily');
                },
                destroy: () => {
                    const modalContent = document.getElementById('detailModalContent');
                    if (modalContent) modalContent.classList.remove('modal-hidden-temporarily');
                }
            }
        });
    </script>
</body>
</html>