<?php
class AdminController extends Controller {
    public function __construct() {
        // Proteksi: Jika belum login atau bukan admin, tendang ke login
        if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Dashboard Admin - InvenTrack Pro';
        
        // Tarik statistik utama (Cards & Charts)
        $data['stats'] = $this->model('Dashboard_model')->getStats();
        $data['tx_category'] = $this->model('Dashboard_model')->getTransactionByCategory();
        $data['stock_status'] = $this->model('Dashboard_model')->getStockStatus();
        
        // Tarik 5 request terbaru
        $allTx = $this->model('Transaction_model')->getAllTransactions();
        $data['recent_requests'] = array_slice($allTx, 0, 5); 

        // --- TAMBAHAN DATA NOTIFIKASI ---
        $data['notifs'] = $this->model('Notification_model')->getNotificationsByUser($_SESSION['user_id'], 5); // Ambil 5 notif terbaru
        $data['unread_count'] = $this->model('Notification_model')->getUnreadCount($_SESSION['user_id']);
        // --------------------------------

        $this->view('admin/index', $data);
    }

    // Method baru untuk mengubah status notifikasi menjadi "Read"
    public function markNotifRead() {
        $this->model('Notification_model')->markAsRead($_SESSION['user_id']);
        // Redirect kembali ke halaman sebelumnya
        header('Location: ' . $_SERVER['HTTP_REFERER']); 
        exit;
    }

    // --- FITUR KATEGORI ---
    
    public function category() {
        $data['judul'] = 'Manajemen Kategori - InvenTrack Pro';
        $data['kategori'] = $this->model('Category_model')->getAllCategories();
        
        $this->view('admin/kategori/index', $data);
    }

    public function storeCategory() {
        if ($this->model('Category_model')->addCategory($_POST) > 0) {
            header('Location: ' . BASEURL . '/admin/category');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/category');
            exit;
        }
    }

    public function updateCategory() {
        if ($this->model('Category_model')->updateCategory($_POST) > 0) {
            header('Location: ' . BASEURL . '/admin/category');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/category');
            exit;
        }
    }

    public function deleteCategory($id) {
        if ($this->model('Category_model')->deleteCategory($id) > 0) {
            header('Location: ' . BASEURL . '/admin/category');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/category');
            exit;
        }
    }

    // --- FITUR INVENTARIS BARANG ---

    public function items() {
        $data['judul'] = 'Manajemen Inventaris - InvenTrack Pro';
        
        // Tarik data barang
        $data['items'] = $this->model('Item_model')->getAllItems();
        
        // Tarik data kategori
        $data['kategori'] = $this->model('Category_model')->getAllCategories();
        
        $this->view('admin/items/index', $data);
    }

    public function storeItem() {
        $imageName = 'default.png'; 
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $fileTmp = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $newFileName = uniqid() . '-' . time() . '.' . $fileExt;
            $uploadPath = '../public/assets/uploads/' . $newFileName;
            
            if (move_uploaded_file($fileTmp, $uploadPath)) {
                $imageName = $newFileName; 
            }
        }

        if ($this->model('Item_model')->addItem($_POST, $imageName) > 0) {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        }
    }

    public function updateItem() {
        $imageName = null;
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $oldItem = $this->model('Item_model')->getItemById($_POST['id']);
            
            if ($oldItem && $oldItem['image'] !== 'default.png') {
                $oldPath = '../public/assets/uploads/' . $oldItem['image'];
                if (file_exists($oldPath)) {
                    unlink($oldPath); 
                }
            }

            $fileTmp = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $newFileName = uniqid() . '-' . time() . '.' . $fileExt;
            $uploadPath = '../public/assets/uploads/' . $newFileName;
            
            if (move_uploaded_file($fileTmp, $uploadPath)) {
                $imageName = $newFileName;
            }
        }

        if ($this->model('Item_model')->updateItem($_POST, $imageName) > 0) {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        }
    }

    public function deleteItem($id) {
        $item = $this->model('Item_model')->getItemById($id);
        if ($item && $item['image'] !== 'default.png') {
            $path = '../public/assets/uploads/' . $item['image'];
            if (file_exists($path)) {
                unlink($path); 
            }
        }

        if ($this->model('Item_model')->deleteItem($id) > 0) {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        }
    }

    public function storeRestock() {
        if ($this->model('Restock_model')->addRestock($_POST)) {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/items');
            exit;
        }
    }

    // --- FITUR PERMINTAAN & NOTIFIKASI ---

    public function requests() {
        $data['judul'] = 'Daftar Permintaan - InvenTrack Pro';
        $data['transactions'] = $this->model('Transaction_model')->getAllTransactions();
        
        $this->view('admin/requests/index', $data);
    }

    // Proses Approve & Trigger Notifikasi
    public function processApprove() {
        $id = $_POST['id'];
        $notes_admin = $_POST['notes_admin'];
        $adminId = $_SESSION['user_id'];

        // Ambil data transaksi buat dapet nama barang dan ID user
        $tx = $this->model('Transaction_model')->getTransactionById($id);

        if ($this->model('Transaction_model')->approveRequest($id, $adminId, $notes_admin)) {
            
            // Kirim notifikasi sukses ke User pemohon
            $title = "Permintaan Disetujui";
            $jenis = ($tx['type'] == 'borrow' ? 'Peminjaman' : 'Pengambilan');
            $message = "Permintaan " . $jenis . " barang [" . $tx['item_name'] . "] telah disetujui oleh Admin.";
            $this->model('Notification_model')->addNotification($tx['user_id'], $title, $message, 'success');

            header('Location: ' . BASEURL . '/admin/requests');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/requests');
            exit;
        }
    }

    // Proses Reject & Trigger Notifikasi
    public function processReject() {
        $id = $_POST['id'];
        $notes_admin = $_POST['notes_admin'];
        $adminId = $_SESSION['user_id'];

        // Ambil data transaksi buat dapet nama barang dan ID user
        $tx = $this->model('Transaction_model')->getTransactionById($id);

        if ($this->model('Transaction_model')->rejectRequest($id, $adminId, $notes_admin) > 0) {
            
            // Kirim notifikasi penolakan ke User pemohon
            $title = "Permintaan Ditolak";
            $message = "Permintaan barang [" . $tx['item_name'] . "] ditolak oleh Admin. Catatan: " . $notes_admin;
            $this->model('Notification_model')->addNotification($tx['user_id'], $title, $message, 'danger');

            header('Location: ' . BASEURL . '/admin/requests');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/requests');
            exit;
        }
    }

    // Proses Return & Trigger Notifikasi
    public function processReturn($id) {
        // Ambil data transaksi buat dapet nama barang dan ID user
        $tx = $this->model('Transaction_model')->getTransactionById($id);

        if ($this->model('Transaction_model')->returnItem($id)) {
            
            // Kirim notifikasi barang kembali ke User pemohon
            $title = "Pengembalian Selesai";
            $message = "Pengembalian barang [" . $tx['item_name'] . "] telah diterima oleh Admin. Terima kasih!";
            $this->model('Notification_model')->addNotification($tx['user_id'], $title, $message, 'success');

            header('Location: ' . BASEURL . '/admin/requests');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/requests');
            exit;
        }
    }

    public function reports() {
        $data['judul'] = 'Laporan Transaksi - InvenTrack Pro';
        
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;
        $status = $_GET['status'] ?? null;

        $data['transactions'] = $this->model('Transaction_model')->getReportTransactions($startDate, $endDate, $status);
        
        $this->view('admin/reports/index', $data);
    }

    // --- FITUR MANAJEMEN PENGGUNA (USERS) ---

    public function users() {
        $data['judul'] = 'Manajemen Pengguna - InvenTrack Pro';
        
        // Ambil data users
        $data['users'] = $this->model('User_model')->getAllUsers();
        
        // Tarik data notifikasi untuk header
        $data['notifs'] = $this->model('Notification_model')->getNotificationsByUser($_SESSION['user_id'], 5);
        $data['unread_count'] = $this->model('Notification_model')->getUnreadCount($_SESSION['user_id']);

        $this->view('admin/users/index', $data);
    }

    public function storeUser() {
        if ($this->model('User_model')->addUser($_POST) > 0) {
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        } else {
            // Jika gagal (misal email sudah ada) kembalikan saja
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        }
    }

    public function updateUser() {
        if ($this->model('User_model')->updateUser($_POST) > 0) {
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        }
    }

    public function deleteUser($id) {
        // Proteksi: Admin tidak boleh menghapus dirinya sendiri
        if ($id == $_SESSION['user_id']) {
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        }

        if ($this->model('User_model')->deleteUser($id) > 0) {
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        }
    }
}