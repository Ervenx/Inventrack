<?php

class Notification_model extends Model {
    private $table = 'notifications';

    // 1. Tambah notifikasi baru (Update: Tambah parameter $type)
    public function addNotification($userId, $title, $message, $type = 'info') {
        $query = "INSERT INTO " . $this->table . " (user_id, title, message, type) 
                  VALUES (:user_id, :title, :message, :type)";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':user_id' => $userId,
            ':title'   => $title,
            ':message' => $message,
            ':type'    => $type
        ]);
        
        return $stmt->rowCount();
    }

    // 2. Ambil notifikasi untuk user/admin tertentu
    public function getNotificationsByUser($userId, $limit = 5) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Hitung jumlah notifikasi yang belum dibaca (Unread)
    public function getUnreadCount($userId) {
        $query = "SELECT COUNT(*) as unread_count FROM " . $this->table . " WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['unread_count'];
    }

    // 4. Tandai semua notifikasi sudah dibaca
    public function markAsRead($userId) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->rowCount();
    }
}