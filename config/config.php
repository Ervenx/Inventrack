<?php
// Nilai diambil dari environment variable (Vercel) atau file .env (lihat .env.example).
// Kalau keduanya tidak ada, dipakai nilai default untuk Laragon/XAMPP.
if (is_file(ROOT . '/.env')) {
    foreach (parse_ini_file(ROOT . '/.env', false, INI_SCANNER_RAW) as $key => $value) {
        putenv("$key=$value");
    }
}

function env($key, $default = '') {
    $value = getenv($key);
    return $value === false ? $default : $value;
}

define('BASEURL', env('BASEURL', env('VERCEL') ? 'https://' . $_SERVER['HTTP_HOST'] : 'http://localhost/inventrack'));

define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS'));
define('DB_NAME', env('DB_NAME', 'inventrack'));

// Sertifikat CA untuk database cloud yang mewajibkan TLS. Kosong = tanpa TLS (MySQL lokal).
define('DB_SSL_CA', env('DB_SSL_CA', env('VERCEL') ? '/etc/pki/tls/certs/ca-bundle.crt' : ''));
