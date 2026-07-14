<?php
// Gak perlu require_once, langsung extends ke Model bawaan sistem lu!
class Category_model extends Model {
    
    private $table = 'categories';

    public function getAllCategories() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        // Pakai fetchAll karena datanya banyak (array multi-dimensi)
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addCategory($data) {
        $query = "INSERT INTO " . $this->table . " (name, slug, description, icon) 
                  VALUES (:name, :slug, :description, :icon)";
        
        $stmt = $this->db->prepare($query);
        
        // Membersihkan input dan membuat slug otomatis
        $name = htmlspecialchars($data['name']);
        $slug = strtolower(str_replace(' ', '-', $data['name']));
        $description = htmlspecialchars($data['description']);
        $icon = htmlspecialchars($data['icon']);

        // Bind data sesuai format PDO murni lu
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':icon', $icon);

        $stmt->execute();
        
        // Mengembalikan jumlah baris yang berhasil diinput (1 jika sukses, 0 jika gagal)
        return $stmt->rowCount();
    }

    // Method untuk Update/Edit Kategori
    public function updateCategory($data) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, slug = :slug, description = :description, icon = :icon 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        
        $name = htmlspecialchars($data['name']);
        $slug = strtolower(str_replace(' ', '-', $data['name']));
        $description = htmlspecialchars($data['description']);
        $icon = htmlspecialchars($data['icon']);
        $id = $data['id'];

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':icon', $icon);
        $stmt->bindParam(':id', $id);

        $stmt->execute();
        return $stmt->rowCount();
    }

    // Method untuk Hapus Kategori
    public function deleteCategory($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->rowCount();
    }
}