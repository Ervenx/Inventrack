<?php
class Restock_model extends Model {
    
    public function addRestock($data) {
        try {
            // Mulai Transaction: Kalau salah satu query gagal, semuanya dibatalkan (Rollback)
            $this->db->beginTransaction();

            // 1. Ambil data stok lama dari tabel items
            $stmt = $this->db->prepare("SELECT stock FROM items WHERE id = :item_id");
            $stmt->bindParam(':item_id', $data['item_id']);
            $stmt->execute();
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            $qty_before = $item['stock'];
            $qty_added = (int)$data['qty_added'];
            $qty_after = $qty_before + $qty_added; // Hitung stok baru

            // 2. Insert riwayat ke tabel restock_logs
            $queryLog = "INSERT INTO restock_logs (item_id, admin_id, qty_before, qty_added, qty_after, notes) 
                         VALUES (:item_id, :admin_id, :qty_before, :qty_added, :qty_after, :notes)";
            $stmtLog = $this->db->prepare($queryLog);
            
            $notes = htmlspecialchars($data['notes']);
            $admin_id = $_SESSION['user_id']; // Mengambil ID admin yang sedang login

            $stmtLog->bindParam(':item_id', $data['item_id']);
            $stmtLog->bindParam(':admin_id', $admin_id);
            $stmtLog->bindParam(':qty_before', $qty_before);
            $stmtLog->bindParam(':qty_added', $qty_added);
            $stmtLog->bindParam(':qty_after', $qty_after);
            $stmtLog->bindParam(':notes', $notes);
            $stmtLog->execute();

            // 3. Update stok baru ke tabel items
            $queryUpdate = "UPDATE items SET stock = :qty_after WHERE id = :item_id";
            $stmtUpdate = $this->db->prepare($queryUpdate);
            $stmtUpdate->bindParam(':qty_after', $qty_after);
            $stmtUpdate->bindParam(':item_id', $data['item_id']);
            $stmtUpdate->execute();

            // Jika semua query sukses, permanenkan perubahan (Commit)
            $this->db->commit();
            return true;

        } catch (Exception $e) {
            // Jika ada yang gagal, batalkan semua (Rollback)
            $this->db->rollBack();
            return false;
        }
    }
}