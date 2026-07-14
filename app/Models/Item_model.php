<?php
class Item_model extends Model {
    
    private $table = 'items';

    public function getAllItems() {
        // Kita JOIN dengan tabel categories biar nama kategorinya ketarik, bukan cuma angka ID-nya doang
        $query = "SELECT items.*, categories.name as category_name 
                  FROM " . $this->table . " 
                  LEFT JOIN categories ON items.category_id = categories.id 
                  ORDER BY items.created_at DESC";
                  
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addItem($data, $imageName) {
        $query = "INSERT INTO " . $this->table . " 
                  (category_id, name, code, description, stock, stock_min, `condition`, image, is_borrowable, is_takeable) 
                  VALUES 
                  (:category_id, :name, :code, :description, :stock, :stock_min, :condition, :image, :is_borrowable, :is_takeable)";
        
        $stmt = $this->db->prepare($query);
        
        // Membersihkan input text
        $name = htmlspecialchars($data['name']);
        $code = htmlspecialchars($data['code']);
        $description = htmlspecialchars($data['description']);
        
        // Menangani Checkbox (Kalau dicentang nilainya 1, kalau nggak 0)
        $is_borrowable = isset($data['is_borrowable']) ? 1 : 0;
        $is_takeable = isset($data['is_takeable']) ? 1 : 0;

        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':stock', $data['stock']);
        $stmt->bindParam(':stock_min', $data['stock_min']);
        $stmt->bindParam(':condition', $data['condition']);
        $stmt->bindParam(':image', $imageName);
        $stmt->bindParam(':is_borrowable', $is_borrowable);
        $stmt->bindParam(':is_takeable', $is_takeable);

        $stmt->execute();
        return $stmt->rowCount();
    }

    // Ambil 1 data spesifik (berguna buat ngecek nama file gambar sebelum dihapus)
    public function getItemById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Method untuk Update Barang
    public function updateItem($data, $imageName = null) {
        // Ceklik checkbox
        $is_borrowable = isset($data['is_borrowable']) ? 1 : 0;
        $is_takeable = isset($data['is_takeable']) ? 1 : 0;
        
        // Kalau user upload gambar baru, kolom image di-update
        if ($imageName) {
            $query = "UPDATE " . $this->table . " 
                      SET category_id = :category_id, name = :name, code = :code, 
                          description = :description, stock = :stock, stock_min = :stock_min, 
                          `condition` = :condition, image = :image, 
                          is_borrowable = :is_borrowable, is_takeable = :is_takeable 
                      WHERE id = :id";
        } else {
            // Kalau nggak upload, kolom image JANGAN di-update (biar pakai gambar lama)
            $query = "UPDATE " . $this->table . " 
                      SET category_id = :category_id, name = :name, code = :code, 
                          description = :description, stock = :stock, stock_min = :stock_min, 
                          `condition` = :condition, 
                          is_borrowable = :is_borrowable, is_takeable = :is_takeable 
                      WHERE id = :id";
        }
        
        $stmt = $this->db->prepare($query);
        
        $name = htmlspecialchars($data['name']);
        $code = htmlspecialchars($data['code']);
        $description = htmlspecialchars($data['description']);
        
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':stock', $data['stock']);
        $stmt->bindParam(':stock_min', $data['stock_min']);
        $stmt->bindParam(':condition', $data['condition']);
        $stmt->bindParam(':is_borrowable', $is_borrowable);
        $stmt->bindParam(':is_takeable', $is_takeable);
        $stmt->bindParam(':id', $data['id']);
        
        // Bind gambar jika ada
        if ($imageName) {
            $stmt->bindParam(':image', $imageName);
        }
        
        $stmt->execute();
        return $stmt->rowCount();
    }

    // Method untuk Hapus Barang
    public function deleteItem($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function getItemsFiltered($keyword = null, $categoryId = null) {
        $query = "SELECT items.*, categories.name as category_name 
                  FROM " . $this->table . " 
                  LEFT JOIN categories ON items.category_id = categories.id 
                  WHERE items.condition = 'good' AND items.stock > 0";
        
        // Filter Keyword
        if ($keyword) {
            $query .= " AND (items.name LIKE :keyword OR items.code LIKE :keyword)";
        }
        
        // Filter Kategori
        if ($categoryId) {
            $query .= " AND items.category_id = :category_id";
        }
        
        $query .= " ORDER BY items.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        
        if ($keyword) {
            $keyword = "%$keyword%";
            $stmt->bindParam(':keyword', $keyword);
        }
        
        if ($categoryId) {
            $stmt->bindParam(':category_id', $categoryId);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}