<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get conversations
$sql = "SELECT DISTINCT 
               CASE 
                   WHEN sender_id = $user_id THEN receiver_id 
                   ELSE sender_id 
               END as other_user_id,
               u.username as other_username,
               u.full_name as other_full_name,
               m.message as last_message,
               m.created_at as last_message_time,
               SUM(CASE WHEN receiver_id = $user_id AND is_read = 0 THEN 1 ELSE 0 END) as unread_count
        FROM messages m
        JOIN users u ON (u.id = CASE 
                                WHEN m.sender_id = $user_id THEN m.receiver_id 
                                ELSE m.sender_id 
                               END)
        WHERE m.sender_id = $user_id OR m.receiver_id = $user_id
        GROUP BY other_user_id
        ORDER BY m.created_at DESC";
$result = $conn->query($sql);
$conversations = [];
while($row = $result->fetch_assoc()) {
    $conversations[] = $row;
}

// Get messages for selected conversation
$selected_user = isset($_GET['user']) ? intval($_GET['user']) : 0;
$messages = [];
if ($selected_user > 0) {
    // Mark messages as read
    $conn->query("UPDATE messages SET is_read = 1 WHERE receiver_id = $user_id AND sender_id = $selected_user");
    
    // Get messages
    $msg_sql = "SELECT m.*, u.username as sender_name 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE (m.sender_id = $user_id AND m.receiver_id = $selected_user) 
                   OR (m.sender_id = $selected_user AND m.receiver_id = $user_id)
                ORDER BY m.created_at ASC";
    $msg_result = $conn->query($msg_sql);
    while($row = $msg_result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Nifty Thrift</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .messages-container {
            padding: 40px 0;
            display: flex;
            gap: 30px;
            height: 70vh;
        }
        
        .conversations-list {
            width: 300px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .conversations-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .conversation-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .conversation-item:hover, .conversation-item.active {
            background: #f8f9fa;
        }
        
        .conversation-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .conversation-preview {
            color: var(--gray);
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .conversation-time {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
        }
        
        .unread-badge {
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            float: right;
        }
        
        .messages-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .messages-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            background: #f8f9fa;
        }
        
        .messages-list {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        
        .message {
            margin-bottom: 15px;
            max-width: 70%;
        }
        
        .message.sent {
            margin-left: auto;
        }
        
        .message-content {
            padding: 12px 15px;
            border-radius: 15px;
            background: #f0f7f7;
            display: inline-block;
        }
        
        .message.sent .message-content {
            background: var(--primary);
            color: white;
        }
        
        .message-time {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
        }
        
        .message-input-area {
            padding: 20px;
            border-top: 1px solid #eee;
        }
        
        .message-input-form {
            display: flex;
            gap: 10px;
        }
        
        .message-input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 25px;
        }
        
        .btn-send {
            padding: 12px 25px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
        }
        
        .no-conversation {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="messages-container">
            <!-- Conversations List -->
            <div class="conversations-list">
                <div class="conversations-header">
                    <h2>Messages</h2>
                </div>
                
                <?php if (count($conversations) > 0): ?>
                    <?php foreach($conversations as $conv): ?>
                    <a href="messages.php?user=<?php echo $conv['other_user_id']; ?>" 
                       class="conversation-item <?php echo $selected_user == $conv['other_user_id'] ? 'active' : ''; ?>">
                        <div class="conversation-name">
                            <?php echo htmlspecialchars($conv['other_full_name']); ?>
                            <?php if ($conv['unread_count'] > 0): ?>
                            <span class="unread-badge"><?php echo $conv['unread_count']; ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="conversation-preview">
                            <?php echo htmlspecialchars(substr($conv['last_message'], 0, 50)); ?>...
                        </div>
                        <div class="conversation-time">
                            <?php echo date('M j, g:i A', strtotime($conv['last_message_time'])); ?>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="padding: 40px 20px; text-align: center; color: var(--gray);">
                        <i class="fas fa-comments" style="font-size: 3rem; margin-bottom: 15px;"></i>
                        <p>No messages yet</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Messages Area -->
            <div class="messages-area">
                <?php if ($selected_user > 0): ?>
                    <?php 
                    $other_user_sql = "SELECT * FROM users WHERE id = $selected_user";
                    $other_user_result = $conn->query($other_user_sql);
                    $other_user = $other_user_result->fetch_assoc();
                    ?>
                    
                    <div class="messages-header">
                        <h3><?php echo htmlspecialchars($other_user['full_name']); ?></h3>
                        <p style="color: var(--gray);">@<?php echo $other_user['username']; ?></p>
                    </div>
                    
                    <div class="messages-list" id="messagesList">
                        <?php foreach($messages as $msg): ?>
                        <div class="message <?php echo $msg['sender_id'] == $user_id ? 'sent' : 'received'; ?>">
                            <div class="message-content">
                                <?php echo htmlspecialchars($msg['message']); ?>
                            </div>
                            <div class="message-time">
                                <?php echo date('g:i A', strtotime($msg['created_at'])); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="message-input-area">
                        <form method="POST" action="ajax/send_message.php" class="message-input-form" id="messageForm">
                            <input type="hidden" name="receiver_id" value="<?php echo $selected_user; ?>">
                            <input type="text" name="message" class="message-input" placeholder="Type your message..." required>
                            <button type="submit" class="btn-send">
                                <i class="fas fa-paper-plane"></i> Send
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="no-conversation">
                        <div style="text-align: center;">
                            <i class="fas fa-comments" style="font-size: 4rem; color: var(--gray); margin-bottom: 15px;"></i>
                            <h3>Select a conversation</h3>
                            <p>Choose a conversation from the list to start messaging</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Auto-scroll to bottom of messages
        const messagesList = document.getElementById('messagesList');
        if (messagesList) {
            messagesList.scrollTop = messagesList.scrollHeight;
        }
        
        // AJAX message sending
        document.getElementById('messageForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('ajax/send_message.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show new message
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        });
    </script>
</body>
</html>