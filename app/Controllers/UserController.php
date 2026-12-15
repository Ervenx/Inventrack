<?php
class UserController extends Controller {

    public function __construct() {
        $this->requireRole('user');
    }

    public function index() {
        $data = $this->notifData();
        $data['judul'] = 'Katalog Barang - InvenTrack Pro';
        $data['items'] = $this->model('Item_model')->getItemsFiltered($_GET['keyword'] ?? null, $_GET['category'] ?? null);
        $data['kategori'] = $this->model('Category_model')->getAllCategories();

        $this->view('user/index', $data);
    }

    public function storeRequest() {
        if ($this->model('Transaction_model')->addRequest($_POST) == 0) {
            $this->redirect('/user');
        }

        // Kirim Notif ke Admin (Asumsi ID admin = 1)
        $message = "Sistem menerima request baru dari " . $_SESSION['name'] . ". Harap cek halaman Permintaan untuk ditindaklanjuti.";
        $this->model('Notification_model')->addNotification(1, "Request Baru Masuk", $message, 'warning');

        $this->redirect('/user/myRequests');
    }

    public function myRequests() {
        $data = $this->notifData();
        $data['judul'] = 'Request Saya - InvenTrack Pro';
        $data['transactions'] = $this->model('Transaction_model')->getTransactionsByUser($_SESSION['user_id']);

        $this->view('user/my-requests', $data);
    }

    // Fitur Tandai Dibaca khusus User
    public function markNotifRead() {
        $this->model('Notification_model')->markAsRead($_SESSION['user_id']);
        $this->redirectBack('/user');
    }
}
