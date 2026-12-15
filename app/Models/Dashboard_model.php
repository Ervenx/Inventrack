<?php

class Dashboard_model extends Model {
    
    public function getStats() {
        // total_items: barang yang stoknya masih ada
        // active_borrow: barang yang sedang dipinjam
        // completed_tx: sudah dikembalikan, atau diambil permanen dan disetujui
        $query = "SELECT
                    (SELECT COUNT(*) FROM items WHERE stock > 0) as total_items,
                    (SELECT COUNT(*) FROM transactions WHERE status = 'pending') as pending_requests,
                    (SELECT COUNT(*) FROM transactions WHERE status = 'approved' AND type = 'borrow') as active_borrow,
                    (SELECT COUNT(*) FROM transactions WHERE status = 'returned' OR (status = 'approved' AND type = 'take')) as completed_tx";

        return $this->db->query($query)->fetch(PDO::FETCH_ASSOC);
    }

    // 1. Data untuk Bar Chart: Transaksi per Kategori (Pisahkan Borrow & Take)
    public function getTransactionByCategory() {
        $query = "SELECT 
                    categories.name as category_name, 
                    SUM(CASE WHEN transactions.type = 'borrow' THEN 1 ELSE 0 END) as total_borrow,
                    SUM(CASE WHEN transactions.type = 'take' THEN 1 ELSE 0 END) as total_take
                  FROM transactions 
                  JOIN items ON transactions.item_id = items.id 
                  JOIN categories ON items.category_id = categories.id 
                  GROUP BY categories.id
                  ORDER BY categories.id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Data untuk Doughnut Chart: Status Stok Barang
    public function getStockStatus() {
        // Hitung berapa jenis barang yang stoknya masih ada, dan berapa yang habis (0)
        $query = "SELECT 
                    SUM(CASE WHEN stock > 0 THEN 1 ELSE 0 END) as tersedia,
                    SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END) as habis
                  FROM items";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Handle jika database kosong biar chart gak error
        return [
            'tersedia' => $result['tersedia'] ?? 0,
            'habis' => $result['habis'] ?? 0
        ];
    }
}
