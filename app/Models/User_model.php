<?php
class User_model extends Model {
    private $table = 'users';

    // Fungsi bawaan lu untuk Login
    public function getUserByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- TAMBAHAN UNTUK FITUR USER MANAGEMENT ---

    public function getAllUsers() {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " ORDER BY role ASC, name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addUser($data) {
        // Cek dulu apakah email sudah dipakai
        $check = $this->db->prepare("SELECT id FROM " . $this->table . " WHERE email = :email");
        $check->execute([':email' => $data['email']]);
        if ($check->rowCount() > 0) {
            return 0; // Gagal, email sudah ada
        }

        $query = "INSERT INTO " . $this->table . " (name, email, password, role) VALUES (:name, :email, :password, :role)";
        $stmt = $this->db->prepare($query);
        
        // Enkripsi password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt->execute([
            ':name' => htmlspecialchars($data['name']),
            ':email' => htmlspecialchars($data['email']),
            ':password' => $hashedPassword,
            ':role' => $data['role']
        ]);
        return $stmt->rowCount();
    }

    public function updateUser($data) {
        // Kalau password diisi, berarti password diganti
        if (!empty($data['password'])) {
            $query = "UPDATE " . $this->table . " SET name = :name, email = :email, password = :password, role = :role WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->execute([
                ':name' => htmlspecialchars($data['name']),
                ':email' => htmlspecialchars($data['email']),
                ':password' => $hashedPassword,
                ':role' => $data['role'],
                ':id' => $data['id']
            ]);
        } else {
            // Kalau password kosong, update data lainnya saja
            $query = "UPDATE " . $this->table . " SET name = :name, email = :email, role = :role WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':name' => htmlspecialchars($data['name']),
                ':email' => htmlspecialchars($data['email']),
                ':role' => $data['role'],
                ':id' => $data['id']
            ]);
        }
        return $stmt->rowCount();
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}