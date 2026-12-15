<?php
class Controller {
    // Fungsi untuk memanggil View
    protected function view($view, $data = []) {
        require ROOT . '/app/Views/' . $view . '.php';
    }

    // Fungsi untuk memanggil Model
    protected function model($model) {
        require_once ROOT . '/app/Models/' . $model . '.php';
        return new $model;
    }

    protected function redirect($path) {
        header('Location: ' . BASEURL . $path);
        exit;
    }

    // Kembali ke halaman sebelumnya
    protected function redirectBack($fallback) {
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASEURL . $fallback));
        exit;
    }

    // Proteksi: yang belum login atau role-nya tidak sesuai dikembalikan ke halaman login
    protected function requireRole($role) {
        Session::start();
        if (!isset($_SESSION['login']) || $_SESSION['role'] !== $role) {
            $this->redirect('/auth');
        }
    }

    // Data untuk lonceng notifikasi (layouts/notif)
    protected function notifData() {
        $model = $this->model('Notification_model');
        return [
            'notifs' => $model->getNotificationsByUser($_SESSION['user_id'], 5),
            'unread_count' => $model->getUnreadCount($_SESSION['user_id']),
        ];
    }
}
