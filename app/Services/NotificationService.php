<?php
namespace App\Services;

use App\Core\Model;
use PDO;

class NotificationService {

    /**
     * Send a notification to a specific user
     */
    public static function send(int $userId, string $title, string $message, ?string $link = null, string $type = 'info'): bool {
        $db = Model::connection();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("
                INSERT INTO notifications (user_id, title, message, type, link, is_read, created_at)
                VALUES (?, ?, ?, ?, ?, 0, NOW())
            ");
            return $stmt->execute([$userId, $title, $message, $type, $link]);
        } catch (\Exception $e) {
            error_log("NotificationService::send Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Broadcast a notification to all Admin and Sekretaris users
     */
    public static function notifyAdmins(string $title, string $message, ?string $link = null, string $type = 'info'): int {
        $db = Model::connection();
        if (!$db) return 0;

        try {
            $stmt = $db->query("
                SELECT u.id FROM users u
                JOIN roles r ON u.role_id = r.id
                WHERE r.slug IN ('admin', 'sekretaris')
            ");
            $admins = $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
            $count = 0;
            foreach ($admins as $adminId) {
                if (self::send((int)$adminId, $title, $message, $link, $type)) {
                    $count++;
                }
            }
            return $count;
        } catch (\Exception $e) {
            error_log("NotificationService::notifyAdmins Error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Retrieve notifications for a user
     */
    public static function getForUser(int $userId, int $limit = 20, bool $unreadOnly = false): array {
        $db = Model::connection();
        if (!$db) return [];

        try {
            $sql = "SELECT * FROM notifications WHERE user_id = ?";
            if ($unreadOnly) {
                $sql .= " AND is_read = 0";
            }
            $sql .= " ORDER BY id DESC LIMIT " . (int)$limit;

            $stmt = $db->prepare($sql);
            $stmt->execute([$userId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rows as &$row) {
                $meta = self::getMetaByType($row['type'] ?? 'info');
                $row['icon'] = $meta['icon'];
                $row['badge_class'] = $meta['badge_class'];
                $row['icon_bg'] = $meta['icon_bg'];
                $row['time_ago'] = self::timeAgo($row['created_at']);
            }
            return $rows;
        } catch (\Exception $e) {
            error_log("NotificationService::getForUser Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get count of unread notifications for a user
     */
    public static function getUnreadCount(int $userId): int {
        $db = Model::connection();
        if (!$db) return 0;

        try {
            $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
            $stmt->execute([$userId]);
            return (int)$stmt->fetchColumn();
        } catch (\Exception $e) {
            error_log("NotificationService::getUnreadCount Error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Mark a single notification as read
     */
    public static function markAsRead(int $notificationId, int $userId): bool {
        $db = Model::connection();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
            return $stmt->execute([$notificationId, $userId]);
        } catch (\Exception $e) {
            error_log("NotificationService::markAsRead Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark all notifications as read for a user
     */
    public static function markAllAsRead(int $userId): bool {
        $db = Model::connection();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
            return $stmt->execute([$userId]);
        } catch (\Exception $e) {
            error_log("NotificationService::markAllAsRead Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete a notification
     */
    public static function delete(int $notificationId, int $userId): bool {
        $db = Model::connection();
        if (!$db) return false;

        try {
            $stmt = $db->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
            return $stmt->execute([$notificationId, $userId]);
        } catch (\Exception $e) {
            error_log("NotificationService::delete Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Helper to return icon and badge styles based on type
     */
    public static function getMetaByType(string $type): array {
        return match ($type) {
            'payment', 'success' => [
                'icon' => 'bi-credit-card-2-front-fill',
                'icon_bg' => 'bg-success-subtle text-success',
                'badge_class' => 'bg-success-subtle text-success border border-success-subtle'
            ],
            'certificate' => [
                'icon' => 'bi-award-fill',
                'icon_bg' => 'bg-warning-subtle text-warning-emphasis',
                'badge_class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
            ],
            'membership' => [
                'icon' => 'bi-person-badge-fill',
                'icon_bg' => 'bg-primary-subtle text-primary',
                'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle'
            ],
            'event' => [
                'icon' => 'bi-calendar-event-fill',
                'icon_bg' => 'bg-info-subtle text-info-emphasis',
                'badge_class' => 'bg-info-subtle text-info border border-info-subtle'
            ],
            'message' => [
                'icon' => 'bi-chat-left-text-fill',
                'icon_bg' => 'bg-indigo-subtle text-indigo',
                'badge_class' => 'bg-primary-subtle text-primary'
            ],
            'security', 'danger' => [
                'icon' => 'bi-shield-lock-fill',
                'icon_bg' => 'bg-danger-subtle text-danger',
                'badge_class' => 'bg-danger-subtle text-danger border border-danger-subtle'
            ],
            default => [
                'icon' => 'bi-bell-fill',
                'icon_bg' => 'bg-light text-secondary border',
                'badge_class' => 'bg-light text-secondary border'
            ]
        };
    }

    /**
     * Human readable relative time format in Indonesian
     */
    public static function timeAgo(string $datetime): string {
        $time = strtotime($datetime);
        $diff = time() - $time;

        if ($diff < 60) {
            return 'Baru saja';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' menit lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam lalu';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' hari lalu';
        } else {
            return date('d M Y', $time);
        }
    }
}
