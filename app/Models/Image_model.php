<?php
// Foto barang. Disimpan sebagai file di folder uploads, atau di tabel `item_images`
// kalau foldernya tidak bisa ditulis (Vercel).
class Image_model extends Model {
    private const DIR = ROOT . '/public/assets/uploads/';
    private const TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

    // Mengembalikan nama file baru, atau null kalau tidak ada upload / bukan gambar
    public function save($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $info = getimagesize($file['tmp_name']);
        if (!$info || !isset(self::TYPES[$info[2]])) {
            return null;
        }
        $name = uniqid() . '-' . time() . '.' . self::TYPES[$info[2]];

        if (is_writable(self::DIR)) {
            return move_uploaded_file($file['tmp_name'], self::DIR . $name) ? $name : null;
        }

        $stmt = $this->db->prepare("INSERT INTO item_images (name, mime, data) VALUES (:name, :mime, :data)");
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':mime', $info['mime']);
        $stmt->bindValue(':data', file_get_contents($file['tmp_name']), PDO::PARAM_LOB);
        $stmt->execute();
        return $name;
    }

    public function find($name) {
        $stmt = $this->db->prepare("SELECT mime, data FROM item_images WHERE name = :name");
        $stmt->execute([':name' => $name]);
        return $stmt->fetch();
    }

    public function delete($name) {
        if (!$name || $name === 'default.png') {
            return;
        }

        if (is_writable(self::DIR)) {
            if (is_file(self::DIR . $name)) {
                unlink(self::DIR . $name);
            }
        } else {
            $this->db->prepare("DELETE FROM item_images WHERE name = :name")->execute([':name' => $name]);
        }
    }
}
