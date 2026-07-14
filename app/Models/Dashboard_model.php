<?php

class Dashboard_model extends Model {
    
    public function getStats() {
        $stats = [];
        
        // 1. Total Barang Tersedia (Stok > 0)
        $stmt1 = $this->db->prepare("SELECT COUNT(*) as total FROM items WHERE stock > 0");
        $stmt1->execute();
        $stats['total_items'] = $stmt1->fetch(PDO::FETCH_ASSOC)['total'];

        // 2. Total Request Pending
        $stmt2 = $this->db->prepare("SELECT COUNT(*) as total FROM transactions WHERE status = 'pending'");
        $stmt2->execute();
        $stats['pending_requests'] = $stmt2->fetch(PDO::FETCH_ASSOC)['total'];

        // 3. Total Barang Sedang Dipinjam (Approved & Borrow)
        $stmt3 = $this->db->prepare("SELECT COUNT(*) as total FROM transactions WHERE status = 'approved' AND type = 'borrow'");
        $stmt3->execute();
        $stats['active_borrow'] = $stmt3->fetch(PDO::FETCH_ASSOC)['total'];

        // 4. Total Transaksi Selesai (Returned / Ambil)
        $stmt4 = $this->db->prepare("SELECT COUNT(*) as total FROM transactions WHERE status IN ('returned', 'approved') AND (type = 'take' OR status = 'returned')");
        $stmt4->execute();
        $stats['completed_tx'] = $stmt4->fetch(PDO::FETCH_ASSOC)['total'];

        return $stats;
    }

    // 1. Data untuk Bar Chart: Transaksi per Kategori
    // 1. Data untuk Bar Chart: Transaksi per Kategori (Pisahkan Borrow & Take)
    public function getTransactionByCategory() {
        $query = "SELECT 
                    categories.name as category_name, 
                    SUM(CASE WHEN transactions.type = 'borrow' THEN 1 ELSE 0 END) as total_borrow,
                    SUM(CASE WHEN transactions.type = 'take' THEN 1 ELSE 0 END) as total_take
                  FROM transactions 
                  JOIN items ON transactions.item_id = items.id 
                  JOIN categories ON items.category_id = categories.id 
                  GROUP BY categories.id";
        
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