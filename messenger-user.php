<?php
session_start();
date_default_timezone_set('Asia/Bangkok');
$dataFile = 'messenger-user-admin_db.json';
define('DEFAULT_PROFILE_IMG', 'https://via.placeholder.com/50/CCCCCC/808080?text=U');

if (isset($_COOKIE['chat_user_id'])) {
    $userId = $_COOKIE['chat_user_id'];
    $_SESSION['user_id'] = $userId;
} elseif (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
} else {
    $userId = uniqid('user_');
    $_SESSION['user_id'] = $userId;
    setcookie('chat_user_id', $userId, time() + (86400 * 365), "/");
}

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

if (!isset($data['profiles'][$userId])) {
    $data['profiles'][$userId] = [
        'name' => 'ผู้ใช้ ' . substr($userId, -4),
        'profile_img' => DEFAULT_PROFILE_IMG
    ];
    saveData($dataFile, $data);
}
$userProfile = $data['profiles'][$userId];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $response = ['success' => false];

    switch ($_POST['action']) {
        case 'send':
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
                    'sender' => 'user',
                    'text' => $text,
                    'images' => $images,
                    'time' => date('Y-m-d H:i:s'),
                    'status' => 'sent',
                    'edited' => false
                ];
                $data['chats'][$userId][] = $newMessage;
                saveData($dataFile, $data);
                $response['success'] = true;
            }
            break;

        case 'edit':
            $msgId = $_POST['msg_id'] ?? '';
            $newText = trim($_POST['text'] ?? '');
            if ($msgId && isset($data['chats'][$userId])) {
                foreach ($data['chats'][$userId] as &$msg) {
                    if ($msg['id'] === $msgId && $msg['sender'] === 'user') {
                        $msg['text'] = $newText;
                        $msg['edited'] = true;
                        saveData($dataFile, $data);
                        $response['success'] = true;
                        break;
                    }
                }
            }
            break;

        case 'delete':
            $msgId = $_POST['msg_id'] ?? '';
            if ($msgId && isset($data['chats'][$userId])) {
                foreach ($data['chats'][$userId] as &$msg) {

                    if ($msg['id'] === $msgId && $msg['sender'] === 'user') {
                        $msg['hidden_for_user'] = true;
                        saveData($dataFile, $data);
                        $response['success'] = true;
                        break;
                    }
                }
            }
            break;

        case 'delete_all':
            if (isset($data['chats'][$userId])) {
                foreach ($data['chats'][$userId] as &$msg) {

                    $msg['hidden_for_user'] = true;
                }
                saveData($dataFile, $data);
                $response['success'] = true;
            }
            break;

        case 'cancel':
            $msgId = $_POST['msg_id'] ?? '';
            foreach ($data['chats'][$userId] as &$msg) {
                if ($msg['id'] === $msgId && $msg['sender'] === 'user') {
                    $msg['status'] = 'cancelled';
                    saveData($dataFile, $data);
                    $response['success'] = true;
                    break;
                }
            }
            break;

        case 'update_profile':
            $newName = trim($_POST['name'] ?? $userProfile['name']);
            $newImgBase64 = $userProfile['profile_img'];
            if (!empty($_FILES['profile_img']['tmp_name'])) {
                $tmpName = $_FILES['profile_img']['tmp_name'];
                $imgData = file_get_contents($tmpName);
                $mimeType = @mime_content_type($tmpName) ?: 'image/jpeg';
                $newImgBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($imgData);
            }
            $data['profiles'][$userId]['name'] = $newName;
            $data['profiles'][$userId]['profile_img'] = $newImgBase64;
            saveData($dataFile, $data);
            $response['success'] = true;
            $response['profile'] = $data['profiles'][$userId];
            break;
    }
    echo json_encode($response);
    exit;
}


if (isset($_GET['action']) && $_GET['action'] === 'load') {
    header('Content-Type: application/json');
    $allMessages = $data['chats'][$userId] ?? [];
    $filteredMessages = array_values(array_filter($allMessages, function ($msg) {
        return !isset($msg['hidden_for_user']) || $msg['hidden_for_user'] !== true;
    }));
    echo json_encode(['messages' => $filteredMessages, 'profile' => $userProfile]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>พูดคุยกับแอดมิน</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href=".//css/messenger-user.css">
    <style>
        .btn-index {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-index:hover {
            background-color: #5a6268;
            color: #fff;
        }

        .header-actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .profile-instruction {
            color: #555;
            font-size: 0.95rem;
            margin-top: 5px;
            margin-bottom: 20px;
            line-height: 1.5;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }

        .modal-content h3 {
            margin-bottom: 5px;
            color: #333;
        }

        .admin-tag {
            font-size: 10px;
            color: #999;
            margin-top: 4px;
            display: block;
        }
    </style>
</head>

<body>

    <div class="admin-header-v1">
        <div class="status-badge">
            <span class="pulse-dot"></span>
            Online Support
        </div>
        <h2>พูดคุยสอบถามกับแอดมิน</h2>
        <div class="underline"></div>
    </div>

    <div class="chat-container">
        <div class="chat-header">
            <div class="user-profile-info">
                <img id="current-profile-img" src="<?php echo $userProfile['profile_img']; ?>" class="avatar">
                <div class="user-details">
                    <div id="current-profile-name" class="user-name"><?php echo htmlspecialchars($userProfile['name']); ?></div>
                    <div class="chat-status">แชทกับแอดมิน</div>
                </div>
            </div>
            <div class="header-actions">
                <a href="index.php" class="btn-index">กลับหน้าหลัก</a>
                <button class="btn-profile" onclick="document.getElementById('profile-modal').style.display='block'">โปรไฟล์</button>
                <button class="btn-clear" onclick="clearAllChat()">ล้างแชท</button>
            </div>
        </div>

        <div id="chatBox" class="chat-box"></div>
        <div id="preview" class="image-preview-container"></div>

        <form id="chatForm" class="chat-input-form">
            <button type="button" class="btn-upload" onclick="document.getElementById('images').click()">📷</button>
            <input type="file" id="images" multiple accept="image/*" class="hidden-input">
            <input type="text" id="chatInputText" placeholder="พิมพ์ข้อความ..." class="input-text">
            <button type="submit" class="btn-send">ส่ง</button>
        </form>
    </div>

    <div id="profile-modal" class="modal">
        <div class="modal-content">
            <h3>ตั้งค่าโปรไฟล์</h3>
            <div class="profile-instruction">
                คุณสามารถตั้งชื่อและเปลี่ยนรูปโปรไฟล์เป็นของตัวเองได้ เพื่อให้แอดมินจดจำคุณได้ง่ายขึ้นครับ
            </div>
            <form id="profileForm">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">ชื่อที่แสดง:</label>
                <input type="text" name="name" id="edit-name" value="<?php echo htmlspecialchars($userProfile['name']); ?>" class="input-field" placeholder="ระบุชื่อของคุณ...">
                <label style="display:block; margin-top:15px; margin-bottom:5px; font-weight:bold;">รูปโปรไฟล์:</label>
                <input type="file" name="profile_img" accept="image/*" class="input-file">
                <div class="modal-btns">
                    <button type="submit" class="btn-save">บันทึกข้อมูล</button>
                    <button type="button" class="btn-close" onclick="document.getElementById('profile-modal').style.display='none'">ปิด</button>
                </div>
            </form>
        </div>
    </div>

    <div id="edit-modal" class="modal">
        <div class="modal-content">
            <h4>แก้ไขข้อความ</h4>
            <input type="hidden" id="edit-msg-id">
            <textarea id="edit-msg-text" class="textarea-edit"></textarea>
            <div class="modal-btns">
                <button onclick="submitEdit()" class="btn-save">ตกลง</button>
                <button onclick="document.getElementById('edit-modal').style.display='none'" class="btn-close">ยกเลิก</button>
            </div>
        </div>
    </div>

    <script>
        let selectedFiles = [];
        const chatBox = document.getElementById('chatBox');
        const preview = document.getElementById('preview');
        const imagesInput = document.getElementById('images');

        imagesInput.onchange = (e) => {
            const files = Array.from(e.target.files);
            files.forEach(file => selectedFiles.push(file));
            renderPreview();
            imagesInput.value = "";
        };

        function renderPreview() {
            preview.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const wrap = document.createElement('div');
                wrap.className = 'preview-item';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                const del = document.createElement('div');
                del.innerHTML = '×';
                del.className = 'btn-remove-image';
                del.onclick = () => {
                    selectedFiles.splice(index, 1);
                    renderPreview();
                };
                wrap.appendChild(img);
                wrap.appendChild(del);
                preview.appendChild(wrap);
            });
        }

        function loadChat() {
            fetch('?action=load')
                .then(res => res.json())
                .then(data => {
                    const isBottom = chatBox.scrollTop + chatBox.clientHeight >= chatBox.scrollHeight - 60;
                    chatBox.innerHTML = '';

                    data.messages.forEach(msg => {
                        const isSent = msg.sender === 'user';
                        const isCancelled = msg.status === 'cancelled';
                        const wrapper = document.createElement('div');
                        wrapper.className = isSent ? 'msg-wrapper sent' : 'msg-wrapper received';
                        const msgDiv = document.createElement('div');
                        msgDiv.className = 'msg-bubble';

                        if (isCancelled) {
                            msgDiv.innerHTML = '<span class="cancelled-text">ยกเลิกข้อความแล้ว</span>';
                        } else {
                            let content = '';
                            if (msg.text) content += `<div class="msg-text">${msg.text}</div>`;
                            if (msg.images) msg.images.forEach(img => content += `<img src="${img}" class="msg-image">`);
                            if (msg.edited) content += `<div class="edited-tag">แก้ไขแล้ว</div>`;

                            content += `<div class="msg-controls">`;
                            if (isSent) {
                                if (msg.text) {
                                    content += `<span class="ctrl-btn edit" onclick="openEdit('${msg.id}', \`${msg.text.replace(/`/g, '\\`')}\`)">แก้ไข</span>`;
                                }
                                content += `<span class="ctrl-btn cancel" onclick="cancelMsg('${msg.id}')">ยกเลิก</span>`;
                                content += `<span class="ctrl-btn delete" onclick="deleteMsg('${msg.id}')">ลบออก</span>`;
                            } else {

                                content += `<span class="admin-tag">แอดมิน</span>`;
                            }
                            content += `</div>`;
                            msgDiv.innerHTML = content;
                        }

                        const timeDiv = document.createElement('div');
                        timeDiv.className = 'msg-time';
                        timeDiv.textContent = msg.time;

                        wrapper.appendChild(msgDiv);
                        wrapper.appendChild(timeDiv);
                        chatBox.appendChild(wrapper);
                    });

                    if (isBottom) chatBox.scrollTop = chatBox.scrollHeight;
                    document.getElementById('current-profile-img').src = data.profile.profile_img;
                    document.getElementById('current-profile-name').textContent = data.profile.name;
                });
        }

        document.getElementById('chatForm').onsubmit = (e) => {
            e.preventDefault();
            const text = document.getElementById('chatInputText').value.trim();
            if (!text && selectedFiles.length === 0) return;
            const fd = new FormData();
            fd.append('action', 'send');
            fd.append('text', text);
            selectedFiles.forEach(file => fd.append('images[]', file));
            fetch('', {
                method: 'POST',
                body: fd
            }).then(res => res.json()).then(data => {
                if (data.success) {
                    document.getElementById('chatInputText').value = '';
                    selectedFiles = [];
                    renderPreview();
                    loadChat();
                }
            });
        };

        function openEdit(id, text) {
            document.getElementById('edit-msg-id').value = id;
            document.getElementById('edit-msg-text').value = text;
            document.getElementById('edit-modal').style.display = 'block';
        }

        function submitEdit() {
            const id = document.getElementById('edit-msg-id').value;
            const text = document.getElementById('edit-msg-text').value.trim();
            if (!text) return;
            const fd = new FormData();
            fd.append('action', 'edit');
            fd.append('msg_id', id);
            fd.append('text', text);
            fetch('', {
                method: 'POST',
                body: fd
            }).then(() => {
                document.getElementById('edit-modal').style.display = 'none';
                loadChat();
            });
        }

        function cancelMsg(id) {
            if (confirm('ยกเลิกข้อความนี้สำหรับทุกคน?')) {
                const fd = new FormData();
                fd.append('action', 'cancel');
                fd.append('msg_id', id);
                fetch('', {
                    method: 'POST',
                    body: fd
                }).then(loadChat);
            }
        }

        function deleteMsg(id) {
            if (confirm('ลบข้อความนี้เฉพาะหน้าจอของคุณ?')) {
                const fd = new FormData();
                fd.append('action', 'delete');
                fd.append('msg_id', id);
                fetch('', {
                    method: 'POST',
                    body: fd
                }).then(loadChat);
            }
        }

        function clearAllChat() {
            if (confirm('ต้องการล้างหน้าจอแชททั้งหมดใช่ไหม? (ข้อความทั้งหมดจะหายไปจากหน้าจอของคุณ)')) {
                const fd = new FormData();
                fd.append('action', 'delete_all');
                fetch('', {
                    method: 'POST',
                    body: fd
                }).then(loadChat);
            }
        }

        document.getElementById('profileForm').onsubmit = (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'update_profile');
            fetch('', {
                method: 'POST',
                body: fd
            }).then(() => {
                document.getElementById('profile-modal').style.display = 'none';
                loadChat();
            });
        };

        setInterval(loadChat, 3000);
        loadChat();
    </script>
</body>

</html>