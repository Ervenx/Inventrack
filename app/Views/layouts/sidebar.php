<?php
// Isi sidebar admin & user. $data['active'] = path menu yang sedang dibuka.
$isAdmin = $_SESSION['role'] === 'admin';
$menus = $isAdmin ? [
    '/admin' => ['fa-house', 'Dashboard'],
    '/admin/category' => ['fa-box-archive', 'Kategori'],
    '/admin/items' => ['fa-cart-shopping', 'Inventaris'],
    '/admin/requests' => ['fa-clipboard', 'Permintaan'],
    '/admin/reports' => ['fa-chart-simple', 'Laporan'],
    '/admin/users' => ['fa-users', 'Pengguna'],
] : [
    '/user' => ['fa-box-open', 'Katalog Barang'],
    '/user/myRequests' => ['fa-basket-shopping', 'Request Saya'],
];
?>
        <div class="mb-10">
            <span class="font-heading font-extrabold text-xl tracking-tight text-dark">
                InvenTrack <br> <span class="text-primary">Pro</span>
            </span>
        </div>
        
        <nav class="flex flex-col gap-2">
            <?php foreach ($menus as $path => [$icon, $label]) : ?>
            <a href="<?= BASEURL . $path; ?>" class="px-4 py-3 rounded-xl <?= $path === $data['active'] ? 'bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20' : 'text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm'; ?>">
                <i class="fa-solid <?= $icon; ?>"></i><?= $label; ?>
            </a>
            <?php endforeach; ?>
        </nav>
        
        <div class="mt-auto pt-6<?= $isAdmin ? '' : ' border-t border-blueLt/30'; ?>">
            <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1"><?= $isAdmin ? 'Akun Admin' : 'Akun Anda'; ?></p>
            <p class="font-bold text-dark text-sm mb-4"><?= $_SESSION['name']; ?></p>
            <a href="<?= BASEURL; ?>/auth/logout" class="text-[#fc4696] font-bold text-sm hover:text-[#fc0b70] transition">Keluar Sistem</a>
        </div>
