<?php
class User_model extends Model {
    private $table = 'users';

    // Dipakai untuk Login
    public function getUserByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE LOWER(email) = LOWER(:email)";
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

    public function addUser($data) {
        // Cek dulu apakah email sudah dipakai
        $check = $this->db->prepare("SELECT id FROM " . $this->table . " WHERE LOWER(email) = LOWER(:email)");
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
        // Kalau password kosong, password lama tetap dipakai
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, email = :email, role = :role, password = COALESCE(:password, password) 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':name' => htmlspecialchars($data['name']),
            ':email' => htmlspecialchars($data['email']),
            ':role' => $data['role'],
            ':password' => empty($data['password']) ? null : password_hash($data['password'], PASSWORD_DEFAULT),
            ':id' => $data['id']
        ]);
        return $stmt->rowCount();
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount();
    }
}
