<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#52d0fc',
                        dark: '#1b1c2f',
                        blueLt: '#c8eef8',
                        blueMd: '#10a6f4',
                        steel: '#5a778e',
                        hotpink: '#fc4696'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        heading: ['Sora', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* CSS KHUSUS PRINT */
        @media print {
            body { background: white; }
            aside, header p, .print-hide { display: none !important; }
            main { margin-left: 0 !important; padding: 0 !important; height: auto !important; overflow: visible !important; }
            .shadow-sm, .border-blueLt\/50 { box-shadow: none !important; border-color: #e2e8f0 !important; }
            h1 { font-size: 24pt !important; margin-bottom: 20px !important; }
            table { width: 100% !important; border-collapse: collapse !important; }
            th, td { border: 1px solid #cbd5e1 !important; padding: 8px !important; font-size: 10pt !important; }
            .bg-\[\#f8fdff\] { background-color: #f1f5f9 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-[#f8fdff] font-sans text-dark min-h-screen flex m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 h-screen fixed left-0 top-0 p-6 flex flex-col shadow-sm z-50">
        <div class="mb-10">
            <span class="font-heading font-extrabold text-xl tracking-tight text-dark">
                InvenTrack <br> <span class="text-primary">Pro</span>
            </span>
        </div>
        
       <nav class="flex flex-col gap-2">
            <a href="<?= BASEURL; ?>/admin" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-house"></i>Dashboard
            </a>
            <a href="<?= BASEURL; ?>/admin/category" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-box-archive"></i>Kategori
            </a>
            <a href="<?= BASEURL; ?>/admin/items" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-cart-shopping"></i>Inventaris
            </a>
            <a href="<?= BASEURL; ?>/admin/requests" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-clipboard"></i>Permintaan
            </a>
            <a href="<?= BASEURL; ?>/admin/reports" class="px-4 py-3 rounded-xl bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20">
                <i class="fa-solid fa-chart-simple"></i>Laporan
            </a>
            <a href="<?= BASEURL; ?>/admin/users" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-users"></i>Pengguna
            </a>
        </nav>
        
        <div class="mt-auto pt-6">
            <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Akun Admin</p>
            <p class="font-bold text-dark text-sm mb-4"><?= $_SESSION['name'] ?? 'Administrator'; ?></p>
            <a href="<?= BASEURL; ?>/auth/logout" class="text-hotpink font-bold text-sm hover:text-[#fc0b70] transition">Keluar Sistem</a>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8 h-screen overflow-y-auto relative z-10">
        <header class="mb-6">
            <h1 class="text-3xl font-heading font-bold text-dark mb-1">Laporan Transaksi</h1>
            <p class="text-sm text-steel">Rekap riwayat peminjaman dan pengambilan barang.</p>
        </header>

        <div class="bg-white p-4 rounded-[16px] border border-blueLt/50 shadow-sm mb-6 print-hide">
            <form action="<?= BASEURL; ?>/admin/reports" method="GET" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-xs font-bold text-steel mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="<?= $_GET['start_date'] ?? ''; ?>" class="p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] text-sm outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-steel mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="<?= $_GET['end_date'] ?? ''; ?>" class="p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] text-sm outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-steel mb-1">Status</label>
                    <select name="status" class="p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] text-sm outline-none focus:border-primary min-w-[120px]">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?= (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                        <option value="rejected" <?= (isset($_GET['status']) && $_GET['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                        <option value="returned" <?= (isset($_GET['status']) && $_GET['status'] == 'returned') ? 'selected' : ''; ?>>Returned</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-primary text-white font-bold text-sm rounded-[10px] shadow-md hover:bg-blueMd transition">Terapkan Filter</button>
                    <a href="<?= BASEURL; ?>/admin/reports" class="px-4 py-2.5 bg-white border border-blueLt text-steel font-bold text-sm rounded-[10px] hover:bg-gray-50 transition">Reset</a>
                </div>
                
                <div class="ml-auto">
                    <button type="button" onclick="window.print()" class="px-5 py-2.5 bg-hotpink text-white font-bold text-sm rounded-[10px] shadow-md hover:bg-slate-800 transition flex items-center gap-2">
                        <i class="fas fa-print"></i> Cetak PDF
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fdff] text-primary text-xs uppercase tracking-wider">
                            <th class="p-4 border-b border-blueLt/50">Tanggal Request</th>
                            <th class="p-4 border-b border-blueLt/50">Pemohon</th>
                            <th class="p-4 border-b border-blueLt/50">Barang</th>
                            <th class="p-4 border-b border-blueLt/50 text-center">Tipe / Qty</th>
                            <th class="p-4 border-b border-blueLt/50 text-center">Status</th>
                            <th class="p-4 border-b border-blueLt/50">Tgl Selesai / Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['transactions'])) : ?>
                            <tr><td colspan="6" class="p-8 text-center text-steel font-medium">Tidak ada data transaksi.</td></tr>
                        <?php else : ?>
                            <?php foreach ($data['transactions'] as $tx) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff]">
                                <td class="p-4 text-xs font-mono text-steel"><?= $tx['request_date']; ?></td>
                                <td class="p-4 font-bold text-dark"><?= $tx['user_name']; ?></td>
                                <td class="p-4">
                                    <p class="font-semibold text-blueMd"><?= $tx['item_name']; ?></p>
                                    <p class="text-[10px] text-hotpink font-mono"><?= $tx['item_code']; ?></p>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-bold text-xs uppercase"><?= $tx['type']; ?></span>
                                    <p class="font-bold text-dark mt-1"><?= $tx['quantity']; ?> Unit</p>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-bold text-xs uppercase 
                                        <?= $tx['status'] == 'returned' ? 'text-primary' : ($tx['status'] == 'approved' ? 'text-primary' : ($tx['status'] == 'rejected' ? 'text-hotpink' : 'text-amber-500')) ?>">
                                        <?= $tx['status']; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-xs font-mono text-steel">
                                    <?= $tx['returned_at'] ? $tx['returned_at'] : ($tx['approved_at'] ? $tx['approved_at'] : '-'); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>