<?php
class UserController extends Controller {
    
    public function __construct() {
        // Proteksi khusus User
        if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Katalog Barang - InvenTrack Pro';
        
        $keyword = $_GET['keyword'] ?? null;
        $category = $_GET['category'] ?? null;
        
        $data['items'] = $this->model('Item_model')->getItemsFiltered($keyword, $category);
        $data['kategori'] = $this->model('Category_model')->getAllCategories(); 
        
        // Tarik Notifikasi untuk User
        $data['notifs'] = $this->model('Notification_model')->getNotificationsByUser($_SESSION['user_id'], 5);
        $data['unread_count'] = $this->model('Notification_model')->getUnreadCount($_SESSION['user_id']);

        $this->view('user/index', $data);
    }

    public function storeRequest() {
        if ($this->model('Transaction_model')->addRequest($_POST) > 0) {
            
            // Kirim Notif ke Admin (Asumsi ID admin = 1)
            $adminId = 1; 
            $username = $_SESSION['name'] ?? 'Staff/User';
            $title = "Request Baru Masuk";
            $message = "Sistem menerima request baru dari " . $username . ". Harap cek halaman Permintaan untuk ditindaklanjuti.";
            $this->model('Notification_model')->addNotification($adminId, $title, $message, 'warning');

            header('Location: ' . BASEURL . '/user/myRequests');
            exit;
        } else {
            header('Location: ' . BASEURL . '/user');
            exit;
        }
    }

    public function myRequests() {
        $data['judul'] = 'Request Saya - InvenTrack Pro';
        
        $data['transactions'] = $this->model('Transaction_model')->getTransactionsByUser($_SESSION['user_id']);
        
        // Tarik Notifikasi untuk User
        $data['notifs'] = $this->model('Notification_model')->getNotificationsByUser($_SESSION['user_id'], 5);
        $data['unread_count'] = $this->model('Notification_model')->getUnreadCount($_SESSION['user_id']);

        $this->view('user/my-requests', $data);
    }

    // Fitur Tandai Dibaca khusus User
    public function markNotifRead() {
        $this->model('Notification_model')->markAsRead($_SESSION['user_id']);
        header('Location: ' . $_SERVER['HTTP_REFERER']); 
        exit;
    }
}