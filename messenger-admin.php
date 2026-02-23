<?php
session_start();
date_default_timezone_set('Asia/Bangkok');
$dataFile = 'messenger-user-admin_db.json';

function loadData($dataFile)
{
    if (file_exists($dataFile)) {
        $data = file_get_contents($dataFile);
        return json_decode($data, true) ?: ['profiles' => [], 'chats' => []];
    }
    return ['profiles' => [], 'chats' => []];
}

function saveData($dataFile, $data)
{
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
}

$data = loadData($dataFile);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $response = ['success' => false];
    $selectedUserId = $_POST['user_id'] ?? '';

    if ($_POST['action'] === 'delete_user_chat') {
        if (isset($data['chats'][$selectedUserId])) {
            foreach ($data['chats'][$selectedUserId] as &$m) {
                $m['deleted_by_admin'] = true;
            }
            saveData($dataFile, $data);
            $response['success'] = true;
        }
        echo json_encode($response);
        exit;
    }

    if (isset($data['chats'][$selectedUserId]) || ($_POST['action'] === 'send_reply' && $selectedUserId)) {
        if ($_POST['action'] === 'send_reply') {
            $text = trim($_POST['text'] ?? '');
            $images = [];
            if (!empty($_FILES['images']['tmp_name'][0])) {
                foreach ($_FILES['images']['tmp_name'] as $tmpName) {
                    $imgData = file_get_contents($tmpName);
                    if (strlen($imgData) < 2000000) {
                        $mimeType = @mime_content_type($tmpName) ?: 'image/jpeg';
                        $images[] = 'data:' . $mimeType . ';base64,' . base64_encode($imgData);
                    }
                }
            }
            if ($text || !empty($images)) {
                $newMessage = [
                    'id' => uniqid('msg_'),
                    'sender' => 'admin',
                    'text' => $text,
                    'images' => $images,
                    'time' => date('Y-m-d H:i:s'),
                    'status' => 'sent',
                    'is_read' => true
                ];
                $data['chats'][$selectedUserId][] = $newMessage;
                saveData($dataFile, $data);
                $response['success'] = true;
            }
        } elseif ($_POST['action'] === 'delete') {
            $msgId = $_POST['msg_id'] ?? '';
            foreach ($data['chats'][$selectedUserId] as &$msg) {
                if ($msg['id'] === $msgId) {
                    $msg['deleted_by_admin'] = true;
                    break;
                }
            }
            saveData($dataFile, $data);
            $response['success'] = true;
        } elseif ($_POST['action'] === 'cancel') {
            $msgId = $_POST['msg_id'] ?? '';
            foreach ($data['chats'][$selectedUserId] as &$msg) {
                if ($msg['id'] === $msgId) {
                    $msg['status'] = 'cancelled';
                    break;
                }
            }
            saveData($dataFile, $data);
            $response['success'] = true;
        }
    }
    echo json_encode($response);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'load') {
    header('Content-Type: application/json');
    $selectedUserId = $_GET['user_id'] ?? '';
    $allMessages = $data['chats'][$selectedUserId] ?? [];


    $messages = array_values(array_filter($allMessages, function ($m) {
        return !isset($m['deleted_by_admin']) || $m['deleted_by_admin'] !== true;
    }));

    if (isset($data['chats'][$selectedUserId])) {
        foreach ($data['chats'][$selectedUserId] as &$m) {
            if ($m['sender'] === 'user') $m['is_read'] = true;
        }
        saveData($dataFile, $data);
    }

    $profile = $data['profiles'][$selectedUserId] ?? ['name' => $selectedUserId, 'profile_img' => ''];
    echo json_encode(['messages' => $messages, 'profile' => $profile]);
    exit;
}

$usersWithChat = [];
foreach ($data['chats'] as $userId => $messages) {
    $visibleMessages = array_filter($messages, fn($m) => !isset($m['deleted_by_admin']) || !$m['deleted_by_admin']);
    if (!empty($visibleMessages)) {
        $lastMsg = end($visibleMessages);
        $hasUnread = false;
        foreach ($visibleMessages as $m) {
            if ($m['sender'] === 'user' && (!isset($m['is_read']) || !$m['is_read'])) {
                $hasUnread = true;
                break;
            }
        }
        $usersWithChat[$userId] = [
            'last_time' => strtotime($lastMsg['time']),
            'is_unread' => $hasUnread,
            'name' => $data['profiles'][$userId]['name'] ?? $userId,
            'profile_img' => $data['profiles'][$userId]['profile_img'] ?? 'https://via.placeholder.com/50'
        ];
    }
}
uasort($usersWithChat, fn($a, $b) => $b['last_time'] <=> $a['last_time']);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตอบกลับข้อความ (แอดมิน)</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/message-admin.css">
</head>

<body>

    <div class="userList">
        <h3>กล่องข้อความ</h3>
        <div id="userListContainer">
            <?php foreach ($usersWithChat as $uId => $uInfo): ?>
                <div data-user-id="<?= $uId ?>" onclick="selectUser('<?= $uId ?>')" class="user-item">
                    <img src="<?= htmlspecialchars($uInfo['profile_img']) ?>" class="profile-img">
                    <div class="user-info">
                        <strong><?= htmlspecialchars($uInfo['name']) ?></strong>
                        <span class="user-time-label"><?= date('H:i', $uInfo['last_time']) ?></span>
                    </div>
                    <span class="status-dot <?= $uInfo['is_unread'] ? 'dot-green' : 'dot-gray' ?>"></span>
                    <button class="delete-user-btn" onclick="deleteUser(event, '<?= $uId ?>')">🗑️</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="chatContainer">
        <div id="chatHeader">
            <button type="button" id="mobileBackBtn" onclick="backToUserList()">❮</button>
            <span id="chatTitle">กรุณาเลือกผู้สนทนา</span>
        </div>

        <div id="chatBox"></div>

        <div id="admin_preview"></div>

        <form id="replyForm" style="display:none;">
            <input type="hidden" name="action" value="send_reply">
            <input type="hidden" name="user_id" id="reply_user_id">
            <button type="button" class="icon-btn" onclick="document.getElementById('img_input').click()">📷</button>
            <input type="file" id="img_input" multiple hidden accept="image/*">
            <input type="text" name="text" id="replyText" placeholder="พิมพ์ข้อความ..." autocomplete="off">
            <button type="submit" class="send-btn">ส่ง</button>
        </form>
    </div>

    <a href="dashboard.php" class="back-to-dashboard">
        <span>🏠</span> กลับหน้าหลัก
    </a>

    <script>
        let currentUserId = null;
        let refreshTimer = null;
        let selectedFiles = [];

        const chatBox = document.getElementById('chatBox');
        const adminPreview = document.getElementById('admin_preview');
        const imgInput = document.getElementById('img_input');

        imgInput.onchange = (e) => {
            const files = Array.from(e.target.files);
            selectedFiles = selectedFiles.concat(files);
            renderPreview();
            imgInput.value = "";
        };

        function renderPreview() {
            adminPreview.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const container = document.createElement('div');
                container.style = "position: relative; display: inline-block; margin-right: 5px;";
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style = "width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;";
                const btn = document.createElement('div');
                btn.innerHTML = '×';
                btn.style = "position: absolute; top: -5px; right: -5px; background: #ff4d4d; color: white; width: 18px; height: 18px; border-radius: 50%; text-align: center; line-height: 16px; cursor: pointer; font-size: 14px; font-weight: bold; border: 1px solid white;";
                btn.onclick = () => {
                    selectedFiles.splice(index, 1);
                    renderPreview();
                };
                container.appendChild(img);
                container.appendChild(btn);
                adminPreview.appendChild(container);
            });
        }

        function selectUser(userId) {
            currentUserId = userId;
            document.getElementById('reply_user_id').value = userId;
            document.getElementById('replyForm').style.display = 'flex';

            document.querySelectorAll('.user-item').forEach(el => el.classList.remove('active'));
            const activeItem = document.querySelector(`[data-user-id="${userId}"]`);
            activeItem.classList.add('active');


            const userName = activeItem.querySelector('strong').textContent;
            document.getElementById('chatTitle').textContent = "แชทกับ: " + userName;


            if (window.innerWidth <= 768) {
                document.querySelector('.userList').classList.add('hide-on-mobile');
                document.querySelector('.chatContainer').classList.add('show-on-mobile');
                document.body.classList.add('in-chat-mode');
            }

            loadChat();
            if (refreshTimer) clearInterval(refreshTimer);
            refreshTimer = setInterval(loadChat, 3000);
        }


        function backToUserList() {
            document.querySelector('.userList').classList.remove('hide-on-mobile');
            document.querySelector('.chatContainer').classList.remove('show-on-mobile');
            document.body.classList.remove('in-chat-mode');

            if (refreshTimer) clearInterval(refreshTimer);
            currentUserId = null;
        }

        function loadChat() {
            if (!currentUserId) return;
            fetch(`?action=load&user_id=${currentUserId}`)
                .then(res => res.json())
                .then(data => {
                    const isAtBottom = chatBox.scrollTop + chatBox.clientHeight >= chatBox.scrollHeight - 100;
                    chatBox.innerHTML = '';
                    data.messages.forEach(msg => {
                        const isSent = msg.sender === 'admin';
                        const isCancelled = msg.status === 'cancelled';
                        const div = document.createElement('div');
                        div.className = `message ${isSent ? 'sent' : 'received'}`;

                        let html = '';
                        if (isCancelled) {
                            html = '<span style="font-style:italic; opacity:0.7;">ยกเลิกข้อความแล้ว</span>';
                        } else {
                            if (msg.text) html += `<div>${msg.text}</div>`;
                            if (msg.images) msg.images.forEach(img => html += `<img src="${img}" class="message-image" onclick="window.open(this.src)">`);
                            if (isSent) {
                                html += `<div class="message-actions">
                                <button onclick="deleteMsg('${msg.id}')">ลบ</button>
                                <button onclick="cancelMsg('${msg.id}')">ยกเลิก</button>
                            </div>`;
                            }
                        }
                        div.innerHTML = html + `<div style="font-size:9px; margin-top:4px; opacity:0.6; text-align:right;">${msg.time.split(' ')[1].slice(0,5)}</div>`;
                        chatBox.appendChild(div);
                    });
                    if (isAtBottom || chatBox.scrollTop === 0) chatBox.scrollTop = chatBox.scrollHeight;
                });
        }

        document.getElementById('replyForm').onsubmit = e => {
            e.preventDefault();
            const text = document.getElementById('replyText').value.trim();
            if (!text && selectedFiles.length === 0) return;

            const fd = new FormData(e.target);
            selectedFiles.forEach(file => fd.append('images[]', file));

            const btn = e.target.querySelector('.send-btn');
            const oldText = btn.textContent;
            btn.disabled = true;
            btn.textContent = '...';

            fetch('', {
                    method: 'POST',
                    body: fd
                })
                .then(res => res.json())
                .then(data => {
                    btn.disabled = false;
                    btn.textContent = oldText;
                    if (data.success) {
                        document.getElementById('replyText').value = '';
                        selectedFiles = [];
                        renderPreview();
                        loadChat();

                        if (window.innerWidth > 768) document.getElementById('replyText').focus();
                    }
                });
        };

        function deleteMsg(msgId) {
            if (confirm('ลบข้อความเฉพาะฝั่งคุณ?')) {
                const fd = new FormData();
                fd.append('action', 'delete');
                fd.append('user_id', currentUserId);
                fd.append('msg_id', msgId);
                fetch('', {
                    method: 'POST',
                    body: fd
                }).then(loadChat);
            }
        }

        function cancelMsg(msgId) {
            if (confirm('ยกเลิกข้อความทั้งสองฝั่ง?')) {
                const fd = new FormData();
                fd.append('action', 'cancel');
                fd.append('user_id', currentUserId);
                fd.append('msg_id', msgId);
                fetch('', {
                    method: 'POST',
                    body: fd
                }).then(loadChat);
            }
        }

        function deleteUser(e, userId) {
            e.stopPropagation();
            if (confirm('ซ่อนการสนทนานี้?')) {
                const fd = new FormData();
                fd.append('action', 'delete_user_chat');
                fd.append('user_id', userId);
                fetch('', {
                    method: 'POST',
                    body: fd
                }).then(() => location.reload());
            }
        }
    </script>
</body>

</html>