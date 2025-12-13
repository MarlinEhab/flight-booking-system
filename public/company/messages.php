<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/company_only.php';
require_once __DIR__ . '/../../core/helpers.php';

$company_id = $_SESSION['user_id'];

$stmtContacts = $pdo->prepare("
    SELECT DISTINCT u.id, u.name, u.email
    FROM messages m
    JOIN users u ON (u.id = m.sender_id OR u.id = m.receiver_id)
    WHERE (m.sender_id = :cid OR m.receiver_id = :cid)
      AND u.id != :cid
");
$stmtContacts->execute(['cid' => $company_id]);
$contacts = $stmtContacts->fetchAll(PDO::FETCH_ASSOC);

$selected_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_user_id = (int)($_POST['user_id'] ?? 0);
    $flight_id = !empty($_POST['flight_id']) ? (int)$_POST['flight_id'] : null;
    $content = trim($_POST['content'] ?? '');

    if ($selected_user_id > 0 && $content !== '') {
        $stmtSend = $pdo->prepare("
            INSERT INTO messages (sender_id, receiver_id, flight_id, content)
            VALUES (?, ?, ?, ?)
        ");
        $stmtSend->execute([$company_id, $selected_user_id, $flight_id, $content]);
    }
    header("Location: messages.php?user_id=" . $selected_user_id);
    exit;
}

$messages = [];
$selected_user = null;

if ($selected_user_id > 0) {
    $stmtUser = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
    $stmtUser->execute([$selected_user_id]);
    $selected_user = $stmtUser->fetch(PDO::FETCH_ASSOC);

    if ($selected_user) {
        $stmtMsgs = $pdo->prepare("
            SELECT 
                m.*, 
                s.name AS sender_name,
                r.name AS receiver_name
            FROM messages m
            JOIN users s ON m.sender_id = s.id
            JOIN users r ON m.receiver_id = r.id
            WHERE (m.sender_id = :cid AND m.receiver_id = :uid)
               OR (m.sender_id = :uid AND m.receiver_id = :cid)
            ORDER BY m.timestamp ASC
        ");
        $stmtMsgs->execute([
            'cid' => $company_id,
            'uid' => $selected_user_id
        ]);
        $messages = $stmtMsgs->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Messages</title>
<style>
    body { margin:0; padding:0; font-family:Arial,sans-serif; background:#eef3f7; }
    .header { background:#003366; color:white; padding:20px; display:flex; justify-content:space-between; }
    .header a { color:white; text-decoration:none; margin-left:15px; font-weight:bold; }
    .container { width:95%; max-width:1100px; margin:30px auto; display:grid; grid-template-columns:250px 1fr; gap:20px; }
    .card {
        background:white; padding:15px; border-radius:12px;
        box-shadow:0 4px 18px rgba(0,0,0,0.08);
    }
    .contact { padding:8px; border-radius:8px; cursor:pointer; margin-bottom:5px; }
    .contact a { text-decoration:none; color:inherit; display:block; }
    .contact.active { background:#e3edf9; }
    .contact:hover { background:#f0f4ff; }
    .contact-name { font-weight:bold; color:#003366; }
    .contact-email { font-size:0.85em; color:#555; }
    .messages-box { max-height:400px; overflow-y:auto; padding-right:5px; }
    .msg {
        margin-bottom:10px; padding:8px 10px; border-radius:8px; max-width:70%;
        font-size:0.95em;
    }
    .msg.me { background:#d9e9ff; margin-left:auto; }
    .msg.them { background:#f0f0f0; margin-right:auto; }
    .msg-meta { font-size:0.75em; color:#666; margin-top:3px; }
    textarea { width:100%; min-height:60px; resize:vertical; padding:8px; border-radius:6px; border:1px solid #ccc; }
    .btn { padding:8px 14px; background:#0066cc; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer; margin-top:8px; }
    .btn:hover { background:#004c99; }
    .small-label { font-size:0.85em; color:#003366; font-weight:bold; margin-top:8px; display:block; }
    input[type="number"] { width:100%; padding:6px; border-radius:6px; border:1px solid #ccc; font-size:0.9em; }
</style>
</head>
<body>

<div class="header">
    <div>Messages</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h3 style="margin-top:0;color:#003366;">Conversations</h3>
        <?php if (empty($contacts)): ?>
            <p>No messages yet.</p>
        <?php else: ?>
            <?php foreach ($contacts as $c): ?>
                <div class="contact <?= $selected_user_id === (int)$c['id'] ? 'active' : '' ?>">
                    <a href="messages.php?user_id=<?= urlencode($c['id']) ?>">
                        <div class="contact-name"><?= htmlspecialchars($c['name']) ?></div>
                        <div class="contact-email"><?= htmlspecialchars($c['email']) ?></div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card">
        <?php if (!$selected_user): ?>
            <p>Select a conversation on the left.</p>
        <?php else: ?>
            <h3 style="margin-top:0;color:#003366;">Chat with <?= htmlspecialchars($selected_user['name']) ?></h3>

            <div class="messages-box">
                <?php foreach ($messages as $m): ?>
                    <?php $is_me = ((int)$m['sender_id'] === $company_id); ?>
                    <div class="msg <?= $is_me ? 'me' : 'them' ?>">
                        <?= nl2br(htmlspecialchars($m['content'])) ?>
                        <div class="msg-meta">
                            <?= htmlspecialchars($m['timestamp']) ?> · 
                            <?= $is_me ? 'You' : htmlspecialchars($m['sender_name']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?>
                    <p style="color:#666;font-size:0.9em;">No messages yet. Start the conversation below.</p>
                <?php endif; ?>
            </div>

            <form method="post" style="margin-top:10px;">
                <input type="hidden" name="user_id" value="<?= htmlspecialchars($selected_user_id) ?>">
                <label class="small-label" for="flight_id">Related Flight ID (optional)</label>
                <input type="number" id="flight_id" name="flight_id" min="1">

                <label class="small-label" for="content">Message</label>
                <textarea id="content" name="content"></textarea>

                <button class="btn" type="submit">Send</button>
            </form>
        <?php endif; ?>
    </div>

</div>

</body>
</html>