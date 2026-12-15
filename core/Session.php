<?php
// Vercel tidak punya disk permanen, jadi saat memakai Supabase session disimpan di tabel `sessions`.
// Dengan MySQL lokal tetap memakai session file bawaan PHP.
class Session extends Model implements SessionHandlerInterface {

    public static function start() {
        if (DB_DRIVER === 'pgsql') {
            session_set_save_handler(new self, true);
        }
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => str_starts_with(BASEURL, 'https://')
        ]);
        session_start();
    }

    public function open($path, $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read($id): string {
        $stmt = $this->db->prepare("SELECT data FROM sessions WHERE id = ? AND expires_at > ?");
        $stmt->execute([$id, time()]);
        return (string) $stmt->fetchColumn();
    }

    public function write($id, $data): bool {
        $stmt = $this->db->prepare("INSERT INTO sessions (id, data, expires_at) VALUES (?, ?, ?)
                                    ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data, expires_at = EXCLUDED.expires_at");
        return $stmt->execute([$id, $data, time() + (int) ini_get('session.gc_maxlifetime')]);
    }

    public function destroy($id): bool {
        return $this->db->prepare("DELETE FROM sessions WHERE id = ?")->execute([$id]);
    }

    public function gc($maxLifetime): int|false {
        $stmt = $this->db->prepare("DELETE FROM sessions WHERE expires_at <= ?");
        $stmt->execute([time()]);
        return $stmt->rowCount();
    }
}
