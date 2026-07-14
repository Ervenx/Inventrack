<?php
class CategoryController extends Controller {
    
    public function __construct() {
        // Proteksi: Hanya admin yang boleh akses halaman ini
        if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    public function index() {
        $data['judul'] = 'Manajemen Kategori - InvenTrack Pro';
        $data['kategori'] = $this->model('Category_model')->getAllCategories();
        
        // Memanggil view untuk menampilkan tabel kategori
        $this->view('admin/kategori/index', $data);
    }

    public function store() {
        // Menangkap data dari form submit
        if ($this->model('Category_model')->addCategory($_POST) > 0) {
            // Flash message bisa ditambahkan di sini nanti
            header('Location: ' . BASEURL . '/category');
            exit;
        } else {
            header('Location: ' . BASEURL . '/category');
            exit;
        }
    }
}