<?php
class AdminController extends Controller {

    public function __construct() {
        $this->requireRole('admin');
    }

    public function index() {
        $dashboard = $this->model('Dashboard_model');

        $data = $this->notifData();
        $data['judul'] = 'Dashboard Admin - InvenTrack Pro';
        $data['stats'] = $dashboard->getStats();
        $data['tx_category'] = $dashboard->getTransactionByCategory();
        $data['stock_status'] = $dashboard->getStockStatus();
        $data['recent_requests'] = $this->model('Transaction_model')->getAllTransactions(5);

        $this->view('admin/index', $data);
    }

    // Mengubah status notifikasi menjadi "Read"
    public function markNotifRead() {
        $this->model('Notification_model')->markAsRead($_SESSION['user_id']);
        $this->redirectBack('/admin');
    }

    // --- FITUR KATEGORI ---

    public function category() {
        $data['judul'] = 'Manajemen Kategori - InvenTrack Pro';
        $data['kategori'] = $this->model('Category_model')->getAllCategories();

        $this->view('admin/kategori/index', $data);
    }

    public function storeCategory() {
        $this->model('Category_model')->addCategory($_POST);
        $this->redirect('/admin/category');
    }

    public function updateCategory() {
        $this->model('Category_model')->updateCategory($_POST);
        $this->redirect('/admin/category');
    }

    public function deleteCategory($id) {
        $this->model('Category_model')->deleteCategory($id);
        $this->redirect('/admin/category');
    }

    // --- FITUR INVENTARIS BARANG ---

    public function items() {
        $data['judul'] = 'Manajemen Inventaris - InvenTrack Pro';
        $data['items'] = $this->model('Item_model')->getAllItems();
        $data['kategori'] = $this->model('Category_model')->getAllCategories();

        $this->view('admin/items/index', $data);
    }

    public function storeItem() {
        $imageName = $this->model('Image_model')->save($_FILES['image'] ?? null);

        $this->model('Item_model')->addItem($_POST, $imageName ?? 'default.png');
        $this->redirect('/admin/items');
    }

    public function updateItem() {
        $images = $this->model('Image_model');
        $items = $this->model('Item_model');

        $oldItem = $items->getItemById($_POST['id']);
        $imageName = $images->save($_FILES['image'] ?? null);

        $items->updateItem($_POST, $imageName);
        if ($imageName && $oldItem) {
            $images->delete($oldItem['image']); // Foto lama sudah tidak dipakai
        }
        $this->redirect('/admin/items');
    }

    public function deleteItem($id) {
        $items = $this->model('Item_model');
        $item = $items->getItemById($id);

        if ($item && $items->deleteItem($id) > 0) {
            $this->model('Image_model')->delete($item['image']);
        }
        $this->redirect('/admin/items');
    }

    public function storeRestock() {
        $this->model('Restock_model')->addRestock($_POST);
        $this->redirect('/admin/items');
    }

    // --- FITUR PERMINTAAN & NOTIFIKASI ---

    public function requests() {
        $data['judul'] = 'Daftar Permintaan - InvenTrack Pro';
        $data['transactions'] = $this->model('Transaction_model')->getAllTransactions();

        $this->view('admin/requests/index', $data);
    }

    // Proses Approve & Trigger Notifikasi
    public function processApprove() {
        $transactions = $this->model('Transaction_model');
        $tx = $transactions->getTransactionById($_POST['id']);

        if ($transactions->approveRequest($_POST['id'], $_SESSION['user_id'], $_POST['notes_admin'])) {
            $jenis = $tx['type'] == 'borrow' ? 'Peminjaman' : 'Pengambilan';
            $message = "Permintaan " . $jenis . " barang [" . $tx['item_name'] . "] telah disetujui oleh Admin.";
            $this->model('Notification_model')->addNotification($tx['user_id'], "Permintaan Disetujui", $message, 'success');
        }
        $this->redirect('/admin/requests');
    }

    // Proses Reject & Trigger Notifikasi
    public function processReject() {
        $transactions = $this->model('Transaction_model');
        $tx = $transactions->getTransactionById($_POST['id']);

        if ($transactions->rejectRequest($_POST['id'], $_SESSION['user_id'], $_POST['notes_admin']) > 0) {
            $message = "Permintaan barang [" . $tx['item_name'] . "] ditolak oleh Admin. Catatan: " . htmlspecialchars($_POST['notes_admin']);
            $this->model('Notification_model')->addNotification($tx['user_id'], "Permintaan Ditolak", $message, 'danger');
        }
        $this->redirect('/admin/requests');
    }

    // Proses Return & Trigger Notifikasi
    public function processReturn($id) {
        $transactions = $this->model('Transaction_model');
        $tx = $transactions->getTransactionById($id);

        if ($transactions->returnItem($id)) {
            $message = "Pengembalian barang [" . $tx['item_name'] . "] telah diterima oleh Admin. Terima kasih!";
            $this->model('Notification_model')->addNotification($tx['user_id'], "Pengembalian Selesai", $message, 'success');
        }
        $this->redirect('/admin/requests');
    }

    public function reports() {
        $data['judul'] = 'Laporan Transaksi - InvenTrack Pro';
        $data['transactions'] = $this->model('Transaction_model')->getReportTransactions(
            $_GET['start_date'] ?? null,
            $_GET['end_date'] ?? null,
            $_GET['status'] ?? null
        );

        $this->view('admin/reports/index', $data);
    }

    // --- FITUR MANAJEMEN PENGGUNA (USERS) ---

    public function users() {
        $data = $this->notifData();
        $data['judul'] = 'Manajemen Pengguna - InvenTrack Pro';
        $data['users'] = $this->model('User_model')->getAllUsers();

        $this->view('admin/users/index', $data);
    }

    public function storeUser() {
        $this->model('User_model')->addUser($_POST);
        $this->redirect('/admin/users');
    }

    public function updateUser() {
        $this->model('User_model')->updateUser($_POST);
        $this->redirect('/admin/users');
    }

    public function deleteUser($id) {
        // Proteksi: Admin tidak boleh menghapus dirinya sendiri
        if ($id != $_SESSION['user_id']) {
            $this->model('User_model')->deleteUser($id);
        }
        $this->redirect('/admin/users');
    }
}
