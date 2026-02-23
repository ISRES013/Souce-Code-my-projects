<?php
$jsonPath = 'data/news.json';
$newsData = file_exists($jsonPath) ? json_decode(file_get_contents($jsonPath), true) : [];

if (!empty($newsData)) {
    usort($newsData, function ($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
<link rel="stylesheet" href="css/new.css">

<header class="news-header">
    <div class="header-inner">
        <span class="header-badge">NEWS & UPDATE</span>
        <h1 class="header-title">ข่าวสารและกิจกรรม</h1>
        <p class="header-subtitle">ติดตามความเคลื่อนไหวและเรื่องราวดีๆ ได้ที่นี่</p>
    </div>
</header>

<div class="news-grid">
    <?php foreach ($newsData as $index => $news): ?>
        <div class="card" onmouseenter="stopAuto(<?php echo $index; ?>)" onmouseleave="startAuto(<?php echo $index; ?>)">

            <?php if (!empty($news['images'])): ?>
                <div class="slider-container">
                    <div class="slider-wrapper" id="slider-<?php echo $index; ?>">
                        <?php foreach ($news['images'] as $img): ?>
                            <img src="<?php echo $img; ?>" loading="lazy" alt="news image">
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($news['images']) > 1): ?>
                        <button class="nav-btn prev-btn" onclick="slideManual(<?php echo $index; ?>, -1)"><i class="fas fa-chevron-left"></i></button>
                        <button class="nav-btn next-btn" onclick="slideManual(<?php echo $index; ?>, 1)"><i class="fas fa-chevron-right"></i></button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="card-body">
                <h3 class="news-card-title"><?php echo htmlspecialchars($news['title'] ?? 'ข่าวประชาสัมพันธ์'); ?></h3>

                <div class="card-text">
                    <?php echo mb_strimwidth($news['content'], 0, 180, "..."); ?>
                </div>

                <button class="btn-more" onclick='openModal(<?php echo json_encode($news, JSON_UNESCAPED_UNICODE); ?>)'>
                    อ่านเพิ่มเติม <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div id="newsModal" class="modal">
    <div class="modal-content" id="newsModalContent">
        <span class="close-modal" onclick="closeModal()" style="position: absolute; top: 15px; right: 20px; font-size: 2rem; cursor: pointer; z-index: 100;">&times;</span>
        <div class="modal-body-scroll" style="overflow-y: auto; margin-top: 20px;">
            <h2 id="modalTitle" style="color: #064e3b; margin-top: 0;"></h2>
            <div class="modal-header-custom" style="display: flex; justify-content: flex-end; margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 10px;">
                <div id="modalGalleryContainer"></div>
            </div>
            <div class="full-text" id="modalText" style="line-height: 1.8; color: #444; white-space: pre-wrap;"></div>
            <div id="modalHiddenGallery" style="display:none;"></div>
            <div id="modalAttachments" class="modal-attachments" style="display: none; margin-top: 20px;">
                <div class="attachment-title" style="font-weight: bold; color: #064e3b; margin-bottom: 10px;">
                    <i class="fas fa-paperclip"></i> เอกสารแนบ
                </div>
                <div id="fileGrid" class="file-grid" style="display: grid; gap: 10px; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    function slideManual(index, direction) {
        const el = document.getElementById('slider-' + index);
        if (!el) return;
        const cardWidth = el.clientWidth;
        const currentScroll = el.scrollLeft;
        let targetScroll = currentScroll + (direction * cardWidth);
        const maxScroll = el.scrollWidth - el.clientWidth;

        if (targetScroll < -10) {
            targetScroll = maxScroll;
        } else if (targetScroll > maxScroll + 10) {
            targetScroll = 0;
        }

        el.scrollTo({
            left: targetScroll,
            behavior: 'smooth'
        });
    }

    let sliderTimers = {};

    function startAuto(idx) {
        const el = document.getElementById('slider-' + idx);
        if (!el) return;
        const count = el.querySelectorAll('img').length;
        if (count <= 1) return;
        if (sliderTimers[idx]) clearInterval(sliderTimers[idx]);
        sliderTimers[idx] = setInterval(() => {
            const card = el.closest('.card');
            if (!card.matches(':hover')) {
                slideManual(idx, 1);
            }
        }, 5000);
    }

    function stopAuto(idx) {
        if (sliderTimers[idx]) clearInterval(sliderTimers[idx]);
    }

    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll('.slider-wrapper').forEach((sw) => {
            const id = sw.getAttribute('id');
            if (id) startAuto(id.split('-')[1]);
        });
    });

    function openModal(data) {
        const modal = document.getElementById('newsModal');
        const modalContent = document.getElementById('newsModalContent');
        const modalTitle = document.getElementById('modalTitle');
        const modalText = document.getElementById('modalText');
        const modalGalleryContainer = document.getElementById('modalGalleryContainer');
        const modalHiddenGallery = document.getElementById('modalHiddenGallery');
        const modalAttachments = document.getElementById('modalAttachments');
        const fileGrid = document.getElementById('fileGrid');

        const bodyScroll = modalContent.querySelector('.modal-body-scroll');
        if (bodyScroll) bodyScroll.scrollTop = 0;

        modalTitle.innerText = data.title || 'ข่าวประชาสัมพันธ์';
        modalText.innerText = data.content;

        modalGalleryContainer.innerHTML = '';
        modalHiddenGallery.innerHTML = '';

        if (data.images && data.images.length > 0) {
            modalGalleryContainer.innerHTML = `
                <button class="btn-view-gallery-news" onclick="openFancybox()" style="background:#064e3b; color:white; border:none; padding:8px 15px; border-radius:20px; cursor:pointer;">
                    <i class="fas fa-images"></i> ดูรูปภาพ (${data.images.length})
                </button>
            `;
            data.images.forEach((img, idx) => {
                const a = document.createElement('a');
                a.href = img;
                a.setAttribute('data-fancybox', 'gallery-news-active');
                a.setAttribute('data-caption', (data.title || '') + ' (' + (idx + 1) + '/' + data.images.length + ')');
                modalHiddenGallery.appendChild(a);
            });
        }

        fileGrid.innerHTML = '';
        if (data.files && data.files.length > 0) {
            data.files.forEach(file => {
                const a = document.createElement('a');
                a.href = file.path;
                a.className = 'file-download-link';
                a.download = file.name;
                a.style.cssText = "display:flex; align-items:center; gap:10px; padding:10px; background:#f0fdf4; border-radius:8px; text-decoration:none; color:#064e3b; border:1px solid #d1fae5;";

                let iconClass = 'far fa-file-alt';
                const ext = file.name.split('.').pop().toLowerCase();
                if (ext === 'pdf') iconClass = 'far fa-file-pdf';
                else if (['doc', 'docx'].includes(ext)) iconClass = 'far fa-file-word';
                else if (['xls', 'xlsx'].includes(ext)) iconClass = 'far fa-file-excel';

                a.innerHTML = `<i class="${iconClass}"></i> <span style="font-size:0.9rem;">${file.name}</span>`;
                fileGrid.appendChild(a);
            });
            modalAttachments.style.display = 'block';
        } else {
            modalAttachments.style.display = 'none';
        }

        modal.style.display = "flex";
        modal.style.opacity = "1";
        modal.style.pointerEvents = "auto";
        document.body.style.overflow = "hidden";
    }

    function closeModal() {
        document.getElementById('newsModal').style.display = "none";
        document.body.style.overflow = "auto";
    }

    function openFancybox() {
        const firstLink = document.querySelector('#modalHiddenGallery a');
        if (firstLink) firstLink.click();
    }

    Fancybox.bind("[data-fancybox]", {
        Carousel: {
            transition: "slide"
        },
        Images: {
            zoom: true
        },
        on: {
            reveal: () => {
                const modal = document.getElementById('newsModal');
                if (modal) {
                    modal.style.transition = "opacity 0.3s ease";
                    modal.style.opacity = "0";
                    modal.style.pointerEvents = "none";
                }
            },

            destroy: () => {
                const modal = document.getElementById('newsModal');
                if (modal) {
                    modal.style.opacity = "1";
                    modal.style.pointerEvents = "auto";
                }
            }
        }
    });

    window.onclick = function(event) {
        if (event.target === document.getElementById('newsModal')) closeModal();
    };
</script>