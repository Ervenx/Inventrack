<?php
class Transaction_model extends Model {
    
    private $table = 'transactions';

    // 1. Ambil transaksi berdasarkan User (Sisi User)
    public function getTransactionsByUser($userId) {
        $query = "SELECT transactions.*, items.name as item_name, items.code as item_code
                  FROM " . $this->table . "
                  JOIN items ON transactions.item_id = items.id
                  WHERE transactions.user_id = :user_id
                  ORDER BY transactions.request_date DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Submit Request (Sisi User)
    public function addRequest($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, item_id, type, quantity, status, due_date, notes_user) 
                  VALUES 
                  (:user_id, :item_id, :type, :quantity, 'pending', :due_date, :notes_user)";
        
        $stmt = $this->db->prepare($query);
        $due_date = ($data['type'] == 'borrow' && !empty($data['due_date'])) ? $data['due_date'] : null;
        $notes = htmlspecialchars($data['notes_user']);

        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->bindParam(':item_id', $data['item_id']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':quantity', $data['quantity']);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':notes_user', $notes);
        
        $stmt->execute();
        return $stmt->rowCount();
    }

    // --- SISI ADMIN ---

    // 3. Mengambil semua data request untuk diproses Admin
    public function getAllTransactions($limit = null) {
        $query = "SELECT transactions.*, users.name as user_name, items.name as item_name, items.code as item_code
                  FROM " . $this->table . "
                  JOIN users ON transactions.user_id = users.id
                  JOIN items ON transactions.item_id = items.id
                  ORDER BY transactions.request_date DESC";
        if ($limit) {
            $query .= " LIMIT " . (int) $limit;
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Ambil 1 transaksi spesifik (UPDATED: Tambah JOIN untuk Notifikasi)
    public function getTransactionById($id) {
        $query = "SELECT transactions.*, items.name as item_name 
                  FROM " . $this->table . " 
                  JOIN items ON transactions.item_id = items.id 
                  WHERE transactions.id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 5. LOGIC APPROVAL AMAN (Menggunakan DB Transaction)
    public function approveRequest($id, $adminId, $notesAdmin) {
        try {
            $this->db->beginTransaction();

            // Ambil data detail transaksi
            $tx = $this->getTransactionById($id);
            if (!$tx || $tx['status'] !== 'pending') {
                throw new Exception("Transaksi tidak valid atau sudah diproses.");
            }

            // Cek stok barang saat ini apakah mencukupi
            $stmtItem = $this->db->prepare("SELECT stock FROM items WHERE id = :item_id");
            $stmtItem->bindParam(':item_id', $tx['item_id']);
            $stmtItem->execute();
            $item = $stmtItem->fetch(PDO::FETCH_ASSOC);

            if ($item['stock'] < $tx['quantity']) {
                throw new Exception("Stok barang tidak mencukupi!");
            }

            // Update status transaksi menjadi 'approved'
            $queryTx = "UPDATE " . $this->table . " 
                        SET status = 'approved', approved_by = :approved_by, approved_at = NOW(), notes_admin = :notes_admin 
                        WHERE id = :id";
            $stmtTx = $this->db->prepare($queryTx);
            $notes = htmlspecialchars($notesAdmin);
            $stmtTx->bindParam(':approved_by', $adminId);
            $stmtTx->bindParam(':notes_admin', $notes);
            $stmtTx->bindParam(':id', $id);
            $stmtTx->execute();

            // Potong Stok barang secara otomatis di tabel items
            $newStock = $item['stock'] - $tx['quantity'];
            $queryUpdateStock = "UPDATE items SET stock = :new_stock WHERE id = :item_id";
            $stmtStock = $this->db->prepare($queryUpdateStock);
            $stmtStock->bindParam(':new_stock', $newStock);
            $stmtStock->bindParam(':item_id', $tx['item_id']);
            $stmtStock->execute();

            // Selesai & Commit permanen
            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // 6. LOGIC REJECT (Hanya ganti status, tidak memotong stok)
    public function rejectRequest($id, $adminId, $notesAdmin) {
        $query = "UPDATE " . $this->table . " 
                  SET status = 'rejected', approved_by = :approved_by, approved_at = NOW(), notes_admin = :notes_admin 
                  WHERE id = :id AND status = 'pending'";
        
        $stmt = $this->db->prepare($query);
        $notes = htmlspecialchars($notesAdmin);
        $stmt->bindParam(':approved_by', $adminId);
        $stmt->bindParam(':notes_admin', $notes);
        $stmt->bindParam(':id', $id);
        
        $stmt->execute();
        return $stmt->rowCount();
    }

    // 7. Logic Pengembalian Barang
    public function returnItem($transactionId) {
        try {
            $this->db->beginTransaction();

            // Ambil data transaksi
            $tx = $this->getTransactionById($transactionId);

            if (!$tx || $tx['status'] !== 'approved' || $tx['type'] !== 'borrow') {
                throw new Exception("Transaksi tidak valid untuk dikembalikan.");
            }

            // Update status jadi 'returned'
            $queryTx = "UPDATE transactions SET status = 'returned', returned_at = NOW() WHERE id = :id";
            $stmtTx = $this->db->prepare($queryTx);
            $stmtTx->execute([':id' => $transactionId]);

            // Tambahkan kembali stok ke tabel items
            $queryUpdateStock = "UPDATE items SET stock = stock + :qty WHERE id = :item_id";
            $stmtStock = $this->db->prepare($queryUpdateStock);
            $stmtStock->execute([':qty' => $tx['quantity'], ':item_id' => $tx['item_id']]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // 8. Fungsi untuk narik data laporan dengan filter
    public function getReportTransactions($startDate = null, $endDate = null, $status = null) {
        $query = "SELECT transactions.*, users.name as user_name, items.name as item_name, items.code as item_code
                  FROM " . $this->table . "
                  JOIN users ON transactions.user_id = users.id
                  JOIN items ON transactions.item_id = items.id
                  WHERE 1=1"; // 1=1 sebagai base untuk nambahin AND secara dinamis

        if ($startDate && $endDate) {
            $query .= " AND DATE(transactions.request_date) BETWEEN :start_date AND :end_date";
        }
        
        if ($status) {
            $query .= " AND transactions.status = :status";
        }

        $query .= " ORDER BY transactions.request_date DESC";

        $stmt = $this->db->prepare($query);

        if ($startDate && $endDate) {
            $stmt->bindParam(':start_date', $startDate);
            $stmt->bindParam(':end_date', $endDate);
        }
        
        if ($status) {
            $stmt->bindParam(':status', $status);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
