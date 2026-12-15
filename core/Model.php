<?php
class Model {
    private static $connection; // Satu koneksi dipakai bersama semua model
    protected $db;

    public function __construct() {
        $this->db = self::$connection ??= $this->connect();
    }

    private function connect() {
        $dsn = DB_DRIVER . ':host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;
        $options = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        if (DB_DRIVER === 'pgsql') {
            $dsn .= ';sslmode=' . env('DB_SSLMODE', 'require');
            $options[PDO::ATTR_EMULATE_PREPARES] = true; // Pooler Supabase tidak mendukung prepared statement
        } else {
            $dsn .= ';charset=utf8mb4';
            $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET time_zone = '+07:00'"; // WIB
        }

        try {
            return new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('Koneksi database gagal: ' . $e->getMessage());
            http_response_code(500);
            die('Koneksi database gagal. Cek pengaturan DB_* di .env atau environment variable.');
        }
    }
}
