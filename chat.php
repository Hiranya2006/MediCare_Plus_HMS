<?php
session_start();
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['patient','doctor'])){
    header("Location: login.php");
    exit;
}

include 'includes/db.php';

$user_id = intval($_SESSION['user_id']);
$user_role = $_SESSION['role'];
$opposite_role = ($user_role === 'patient') ? 'doctor' : 'patient';

// Selected chat partner
$partner_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Prevent selecting user of the same role
if($partner_id > 0){
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id=?");
    $stmt->execute([$partner_id]);
    $role_check = $stmt->fetchColumn();
    if($role_check !== $opposite_role){
        $partner_id = 0; // reset if wrong role
    }
}

// Handle sending new message
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message']) && $partner_id > 0){
    $msg = trim($_POST['message']);
    if($msg !== ''){
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $partner_id, $msg]);
        header("Location: chat.php?user_id=$partner_id");
        exit;
    }
}

// Fetch selected partner info
$partner = null;
if($partner_id > 0){
    $stmt = $pdo->prepare("SELECT id, fullname FROM users WHERE id=? AND role=?");
    $stmt->execute([$partner_id, $opposite_role]);
    $partner = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch list of opposite-role users (with search)
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
if($search){
    $stmt = $pdo->prepare("SELECT id, fullname FROM users WHERE role=? AND fullname LIKE ? LIMIT 50");
    $stmt->execute([$opposite_role, "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT id, fullname FROM users WHERE role=? LIMIT 50");
    $stmt->execute([$opposite_role]);
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch conversation
$messages = [];
if($partner){
    $stmt = $pdo->prepare("
        SELECT m.*, u.fullname AS sender_name
        FROM messages m
        JOIN users u ON u.id = m.sender_id
        WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)
        ORDER BY sent_at ASC
    ");
    $stmt->execute([$user_id, $partner_id, $partner_id, $user_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Chat - Medicare Plus</title>
<style>
body{margin:0;font-family:Arial;background:#f4f4f4;}
.container{display:flex;height:90vh;max-width:1000px;margin:30px auto;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
.sidebar{width:250px;background:#f8f8f8;border-right:1px solid #ccc;overflow-y:auto;}
.chat-area{flex:1;display:flex;flex-direction:column;padding:20px;position:relative;}
input[type=text]{width:100%;padding:8px;margin:10px 0;border-radius:6px;border:1px solid #ccc;}
ul{list-style:none;padding:0;margin:0;}
li{padding:10px;border-bottom:1px solid #ccc;}
li a{text-decoration:none;color:#e60000;font-weight:bold;}
li a:hover{text-decoration:underline;}
.message-box{flex:1;overflow-y:auto;border:1px solid #ccc;padding:10px;margin-bottom:10px;}
.message{padding:10px;margin:5px 0;border-radius:8px;max-width:70%;}
.me{background:#e60000;color:white;margin-left:auto;}
.other{background:#ddd;color:black;margin-right:auto;}
textarea{width:100%;height:60px;padding:10px;border-radius:8px;border:1px solid #999;resize:none;}
button{padding:10px 20px;margin-top:5px;background:#e60000;color:white;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#b30000;}
.logout-btn{position:absolute;top:0;right:0;padding:8px 15px;background:#444;color:white;border-radius:6px;text-decoration:none;font-weight:bold;}
.logout-btn:hover{background:black;}
h3{margin-top:0;}
</style>
</head>
<body>

<div class="container">
    <!-- Sidebar: opposite-role users -->
    <div class="sidebar">
        <h3 style="text-align:center;margin-top:10px;"><?= ucfirst($opposite_role) ?>s</h3>
        <form method="GET">
            <input type="text" name="q" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
        </form>
        <ul>
        <?php foreach($users as $u): ?>
            <li>
                <a href="chat.php?user_id=<?= $u['id'] ?>"><?= htmlspecialchars($u['fullname']) ?></a>
            </li>
        <?php endforeach; ?>
        </ul>
    </div>

    <!-- Chat area -->
    <div class="chat-area">
        <a href="logout.php" class="logout-btn">Logout</a>

        <?php if($partner): ?>
            <h3>Chat with <?= ($user_role==='patient'?'Dr. ':'') . htmlspecialchars($partner['fullname']) ?></h3>
            <div class="message-box" id="messages">
                <?php foreach($messages as $msg): ?>
                    <div class="message <?= ($msg['sender_id']==$user_id)?'me':'other' ?>">
                        <strong><?= htmlspecialchars($msg['sender_name']) ?>:</strong><br>
                        <?= nl2br(htmlspecialchars($msg['message'])) ?><br>
                        <small><?= $msg['sent_at'] ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
            <form method="POST">
                <textarea name="message" placeholder="Type your message..." required></textarea>
                <button type="submit">Send</button>
            </form>
        <?php else: ?>
            <p style="text-align:center;color:#777;margin-top:50px;">Select a <?= $opposite_role ?> to start chatting.</p>
        <?php endif; ?>
    </div>
</div>

<script>
var msgBox = document.getElementById("messages");
if(msgBox) msgBox.scrollTop = msgBox.scrollHeight;
</script>

</body>
</html>
        <h3>Medical Records</h3>
        <p>Access and manage your medical records.</p>
        <a href="medical_records.php">Open</a>
    </div>