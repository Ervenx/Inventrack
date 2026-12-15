<?php
// Foto barang. Dengan MySQL lokal disimpan sebagai file di folder uploads,
// dengan Supabase disimpan di tabel `item_images` karena Vercel tidak punya disk permanen.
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

        if (DB_DRIVER !== 'pgsql') {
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
        $image = $stmt->fetch();
        if ($image) {
            $image['data'] = stream_get_contents($image['data']); // Kolom bytea dibaca sebagai stream
        }
        return $image;
    }

    public function delete($name) {
        if (!$name || $name === 'default.png') {
            return;
        }

        if (DB_DRIVER === 'pgsql') {
            $this->db->prepare("DELETE FROM item_images WHERE name = :name")->execute([':name' => $name]);
        } elseif (is_file(self::DIR . $name)) {
            unlink(self::DIR . $name);
        }
    }
}
