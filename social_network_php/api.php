<?php
header('Content-Type: application/json');
session_start();

// Database Configuration
$host = 'localhost';
$dbname = 'social_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

$action = $_GET['action'] ?? '';
$user_id = getCurrentUserId();

if (!$user_id && !in_array($action, ['login', 'register'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

switch ($action) {
    case 'register':
        $data = json_decode(file_get_contents('php://input'), true);
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$data['username'], $data['email'], $hashed_password]);
            echo json_encode(['status' => 'success']);
        } catch (Exception $e) {
            echo json_encode(['error' => 'User already exists']);
        }
        break;

    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        $user = $stmt->fetch();
        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo json_encode(['status' => 'success', 'user' => $user]);
        } else {
            echo json_encode(['error' => 'Invalid credentials']);
        }
        break;

    case 'update_profile':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("UPDATE users SET username = ?, bio = ?, profile_pic = ? WHERE id = ?");
        $stmt->execute([$data['username'], $data['bio'], $data['profile_pic'], $user_id]);
        $_SESSION['username'] = $data['username'];
        echo json_encode(['status' => 'success']);
        break;

    case 'fetch_posts':
        $stmt = $pdo->prepare("
            SELECT p.*, u.username, u.profile_pic, 
            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
            (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) as is_liked
            FROM posts p 
            JOIN users u ON p.user_id = u.id 
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $posts = $stmt->fetchAll();
        echo json_encode($posts);
        break;

    case 'create_post':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        $stmt->execute([$user_id, $data['content']]);
        echo json_encode(['status' => 'success']);
        break;

    case 'toggle_like':
        $post_id = $_GET['post_id'];
        $stmt = $pdo->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$user_id, $post_id]);
        $like = $stmt->fetch();

        if ($like) {
            $pdo->prepare("DELETE FROM likes WHERE id = ?")->execute([$like['id']]);
            echo json_encode(['status' => 'unliked']);
        } else {
            $pdo->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)")->execute([$user_id, $post_id]);
            $postStmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
            $postStmt->execute([$post_id]);
            $postOwner = $postStmt->fetchColumn();
            if ($postOwner != $user_id) {
                $pdo->prepare("INSERT INTO notifications (user_id, sender_id, type, post_id) VALUES (?, ?, 'like', ?)")
                    ->execute([$postOwner, $user_id, $post_id]);
            }
            echo json_encode(['status' => 'liked']);
        }
        break;

    case 'fetch_comments':
        $post_id = $_GET['post_id'];
        $stmt = $pdo->prepare("SELECT c.*, u.username, u.profile_pic FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.created_at ASC");
        $stmt->execute([$post_id]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'add_comment':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $data['post_id'], $data['content']]);
        $postStmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
        $postStmt->execute([$data['post_id']]);
        $postOwner = $postStmt->fetchColumn();
        if ($postOwner != $user_id) {
            $pdo->prepare("INSERT INTO notifications (user_id, sender_id, type, post_id) VALUES (?, ?, 'comment', ?)")
                ->execute([$postOwner, $user_id, $data['post_id']]);
        }
        echo json_encode(['status' => 'success']);
        break;

    case 'fetch_messages':
        $other_id = $_GET['other_id'];
        $stmt = $pdo->prepare("
            SELECT * FROM messages 
            WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY created_at ASC
        ");
        $stmt->execute([$user_id, $other_id, $other_id, $user_id]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'send_message':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $data['receiver_id'], $data['message']]);
        $pdo->prepare("INSERT INTO notifications (user_id, sender_id, type) VALUES (?, ?, 'message')")
            ->execute([$data['receiver_id'], $user_id]);
        echo json_encode(['status' => 'success']);
        break;

    case 'fetch_notifications':
        $stmt = $pdo->prepare("
            SELECT n.*, u.username as sender_name 
            FROM notifications n 
            JOIN users u ON n.sender_id = u.id 
            WHERE n.user_id = ? 
            ORDER BY n.created_at DESC LIMIT 10
        ");
        $stmt->execute([$user_id]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'fetch_contacts':
        // Fetch all users except current user, and include friendship status
        $stmt = $pdo->prepare("
            SELECT u.id, u.username, u.profile_pic, 
            (SELECT status FROM friends WHERE (user_id = ? AND friend_id = u.id) OR (user_id = u.id AND friend_id = ?)) as friend_status,
            (SELECT user_id FROM friends WHERE (user_id = ? AND friend_id = u.id) OR (user_id = u.id AND friend_id = ?)) as requester_id
            FROM users u WHERE u.id != ?
        ");
        $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'friend_request':
        $friend_id = $_GET['friend_id'];
        $stmt = $pdo->prepare("INSERT INTO friends (user_id, friend_id, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$user_id, $friend_id]);
        $pdo->prepare("INSERT INTO notifications (user_id, sender_id, type) VALUES (?, ?, 'friend_request')")
            ->execute([$friend_id, $user_id]);
        echo json_encode(['status' => 'success']);
        break;

    case 'friend_accept':
        $friend_id = $_GET['friend_id'];
        $stmt = $pdo->prepare("UPDATE friends SET status = 'accepted' WHERE (user_id = ? AND friend_id = ?) OR (user_id = ? AND friend_id = ?)");
        $stmt->execute([$friend_id, $user_id, $user_id, $friend_id]);
        $pdo->prepare("INSERT INTO notifications (user_id, sender_id, type) VALUES (?, ?, 'friend_accept')")
            ->execute([$friend_id, $user_id]);
        echo json_encode(['status' => 'success']);
        break;

    case 'logout':
        session_destroy();
        echo json_encode(['status' => 'success']);
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}
?>
