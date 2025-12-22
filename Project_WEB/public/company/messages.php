<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Flight Booking System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    require_once '../../config/session.php';
    require_once '../../config/database.php';
    require_once '../../config/helpers.php';
    
    requireLogin();
    
    $userId = getCurrentUserId();
    $userType = getCurrentUserType();
    
    $usersCollection = getCollection('users');
    $messagesCollection = getCollection('messages');
    
    $user = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($userId)]);
    
    // Get all conversations
    $messages = $messagesCollection->find([
        '$or' => [
            ['sender_id' => $userId],
            ['receiver_id' => $userId]
        ]
    ], ['sort' => ['sent_at' => -1]])->toArray();
    
    // Group by conversation
    $conversations = [];
    foreach ($messages as $message) {
        $otherId = $message['sender_id'] === $userId ? $message['receiver_id'] : $message['sender_id'];
        if (!isset($conversations[$otherId])) {
            $otherUser = $usersCollection->findOne(['_id' => new MongoDB\BSON\ObjectId($otherId)]);
            $conversations[$otherId] = [
                'user' => $otherUser,
                'last_message' => $message,
                'messages' => []
            ];
        }
    }
    
    // Get selected conversation
    $selectedUserId = $_GET['user_id'] ?? ($_GET['passenger_id'] ?? null);
    $selectedConversation = null;
    
    if ($selectedUserId && isset($conversations[$selectedUserId])) {
        // Get all messages for this conversation
        $conversationMessages = $messagesCollection->find([
            '$or' => [
                ['sender_id' => $userId, 'receiver_id' => $selectedUserId],
                ['sender_id' => $selectedUserId, 'receiver_id' => $userId]
            ]
        ], ['sort' => ['sent_at' => 1]])->toArray();
        
        $conversations[$selectedUserId]['messages'] = $conversationMessages;
        $selectedConversation = $conversations[$selectedUserId];
    } elseif (!empty($conversations)) {
        $selectedUserId = array_key_first($conversations);
        
        $conversationMessages = $messagesCollection->find([
            '$or' => [
                ['sender_id' => $userId, 'receiver_id' => $selectedUserId],
                ['sender_id' => $selectedUserId, 'receiver_id' => $userId]
            ]
        ], ['sort' => ['sent_at' => 1]])->toArray();
        
        $conversations[$selectedUserId]['messages'] = $conversationMessages;
        $selectedConversation = $conversations[$selectedUserId];
    }
    ?>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?= $userType === 'company' ? '../company/dashboard.php' : '../passenger/dashboard.php' ?>" class="navbar-brand">
                <i class="fas fa-plane-departure"></i>
                FlightBook
            </a>
            <ul class="navbar-menu">
                <?php if ($userType === 'company'): ?>
                    <li><a href="../company/dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="../company/add_flight.php"><i class="fas fa-plus-circle"></i> Add Flight</a></li>
                    <li><a href="../company/profile.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="../company/messages.php" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
                <?php else: ?>
                    <li><a href="../passenger/dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="../passenger/search_flights.php"><i class="fas fa-search"></i> Search Flights</a></li>
                    <li><a href="../passenger/my_bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a></li>
                    <li><a href="../passenger/profile.php"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="../passenger/messages.php" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
                <?php endif; ?>
            </ul>
            <div class="user-info">
                <?php 
                $avatar = $userType === 'company' ? ($user['logo'] ?? '') : ($user['photo'] ?? '');
                $avatarPath = $userType === 'company' ? 'logos/' : 'photos/';
                ?>
                <?php if (!empty($avatar)): ?>
                    <img src="../../uploads/<?= $avatarPath . htmlspecialchars($avatar) ?>" alt="Avatar" class="user-avatar">
                <?php else: ?>
                    <i class="fas fa-<?= $userType === 'company' ? 'building' : 'user-circle' ?>" style="font-size: 24px; color: var(--primary-color);"></i>
                <?php endif; ?>
                <span><?= htmlspecialchars($user['name']) ?></span>
                <a href="../logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Messages</h1>
            <p class="page-subtitle">Communicate with companies and passengers</p>
        </div>

        <?php if (empty($conversations)): ?>
            <div class="card">
                <div style="text-align: center; padding: 50px;">
                    <i class="fas fa-envelope" style="font-size: 64px; color: var(--text-light); margin-bottom: 20px;"></i>
                    <h3>No messages yet</h3>
                    <p>Start a conversation by messaging a company about a flight</p>
                </div>
            </div>
        <?php else: ?>
            <div class="messages-container">
                <!-- Conversations List -->
                <div class="conversations-list">
                    <h3 style="margin-bottom: 20px;">Conversations</h3>
                    <?php foreach ($conversations as $otherId => $conv): ?>
                        <div class="conversation-item <?= $otherId === $selectedUserId ? 'active' : '' ?>" 
                             onclick="window.location.href='messages.php?user_id=<?= $otherId ?>'">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <?php
                                $avatar = $conv['user']['user_type'] === 'company' ? ($conv['user']['logo'] ?? '') : ($conv['user']['photo'] ?? '');
                                $avatarPath = $conv['user']['user_type'] === 'company' ? 'logos/' : 'photos/';
                                ?>
                                <?php if (!empty($avatar)): ?>
                                    <img src="../../uploads/<?= $avatarPath . htmlspecialchars($avatar) ?>" 
                                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-<?= $conv['user']['user_type'] === 'company' ? 'building' : 'user' ?>-circle" 
                                       style="font-size: 32px; color: var(--primary-color);"></i>
                                <?php endif; ?>
                                <div style="flex: 1;">
                                    <strong><?= htmlspecialchars($conv['user']['name']) ?></strong>
                                    <span class="badge badge-<?= $conv['user']['user_type'] === 'company' ? 'primary' : 'success' ?>">
                                        <?= ucfirst($conv['user']['user_type']) ?>
                                    </span>
                                    <p style="font-size: 12px; color: var(--text-light); margin: 0;">
                                        <?= substr(htmlspecialchars($conv['last_message']['message']), 0, 50) ?>...
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Chat Area -->
                <?php if ($selectedConversation): ?>
                    <div class="chat-container">
                        <div class="chat-header">
                            <h3><?= htmlspecialchars($selectedConversation['user']['name']) ?></h3>
                            <p style="color: var(--text-light); font-size: 14px;">
                                <?= htmlspecialchars($selectedConversation['user']['email']) ?>
                            </p>
                        </div>

                        <div class="chat-messages" id="chatMessages">
                            <?php foreach ($selectedConversation['messages'] as $msg): ?>
                                <div class="message <?= $msg['sender_id'] === $userId ? 'sent' : 'received' ?>">
                                    <div class="message-content">
                                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                        <div class="message-time">
                                            <?= formatDate($msg['sent_at']) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="chat-input">
                            <form method="POST" action="../../actions/send_message_action.php" id="messageForm">
                                <input type="hidden" name="receiver_id" value="<?= $selectedUserId ?>">
                                <input type="text" name="message" class="form-control" 
                                       placeholder="Type your message..." required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Send
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Scroll to bottom of chat
        const chatMessages = document.getElementById('chatMessages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Auto refresh messages every 5 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
