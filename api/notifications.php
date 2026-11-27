<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Services\NotificationService;

header('Content-Type: application/json; charset=utf-8');

$currentUser = $_SESSION['user'] ?? null;
if (!$currentUser || empty($currentUser['id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$userId = (int)$currentUser['id'];
$action = $_GET['action'] ?? $_POST['action'] ?? 'list';

switch ($action) {
    case 'list':
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 15;
        $unreadOnly = !empty($_GET['unread_only']);
        $notifications = NotificationService::getForUser($userId, $limit, $unreadOnly);
        $unreadCount = NotificationService::getUnreadCount($userId);

        echo json_encode([
            'status' => 'success',
            'unread_count' => $unreadCount,
            'notifications' => $notifications
        ]);
        break;

    case 'mark_read':
        $notifId = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($notifId > 0) {
            $success = NotificationService::markAsRead($notifId, $userId);
            $unreadCount = NotificationService::getUnreadCount($userId);
            echo json_encode([
                'status' => $success ? 'success' : 'error',
                'unread_count' => $unreadCount
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
        }
        break;

    case 'mark_all_read':
        $success = NotificationService::markAllAsRead($userId);
        echo json_encode([
            'status' => $success ? 'success' : 'error',
            'unread_count' => 0
        ]);
        break;

    case 'delete':
        $notifId = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($notifId > 0) {
            $success = NotificationService::delete($notifId, $userId);
            $unreadCount = NotificationService::getUnreadCount($userId);
            echo json_encode([
                'status' => $success ? 'success' : 'error',
                'unread_count' => $unreadCount
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Unknown action']);
        break;
}
