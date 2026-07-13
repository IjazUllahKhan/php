<?php
header('Content-Type: application/json');
require_once 'db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'fetch':
        $search = $_GET['search'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $query = "SELECT * FROM users WHERE name LIKE :search OR email LIKE :search OR position LIKE :search ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll();

        $countQuery = "SELECT COUNT(*) FROM users WHERE name LIKE :search OR email LIKE :search OR position LIKE :search";
        $countStmt = $pdo->prepare($countQuery);
        $countStmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
        $countStmt->execute();
        $total = $countStmt->fetchColumn();

        echo json_encode([
            'users' => $users,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ]);
        break;

    case 'add':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, position) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['email'], $data['phone'], $data['position']]);
        echo json_encode(['status' => 'success']);
        break;

    case 'update':
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, position = ? WHERE id = ?");
        $stmt->execute([$data['name'], $data['email'], $data['phone'], $data['position'], $data['id']]);
        echo json_encode(['status' => 'success']);
        break;

    case 'delete':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success']);
        break;

    case 'get':
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}
?>
