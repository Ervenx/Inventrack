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
</head>

<body class="bg-[#f8fdff] font-sans text-dark h-screen flex overflow-hidden m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 h-full p-6 flex flex-col hidden md:flex shrink-0 shadow-sm">
        <div class="mb-10">
            <span class="font-heading font-extrabold text-xl tracking-tight text-dark">
                InvenTrack <br> <span class="text-primary">Pro</span>
            </span>
        </div>
        
        <nav class="flex flex-col gap-2">
            <a href="<?= BASEURL; ?>/user" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-box-open"></i> Katalog Barang
            </a>
            <a href="<?= BASEURL; ?>/user/myRequests" class="px-4 py-3 rounded-xl bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20">
                <i class="fa-solid fa-basket-shopping"></i></i> Request Saya
            </a>
        </nav>
        
        <div class="mt-auto pt-6 border-t border-blueLt/30">
            <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Akun Anda</p>
            <p class="font-bold text-dark text-sm mb-4"><?= $_SESSION['name'] ?? 'Staff/User'; ?></p>
            <a href="<?= BASEURL; ?>/auth/logout" class="text-[#fc4696] font-bold text-sm hover:text-[#fc0b70] transition"></i>Keluar Sistem</a>
        </div>
    </aside>

    <main class="flex-1 h-full p-8 overflow-y-auto relative z-10">
        
        <header class="mb-8 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Riwayat Permintaan</h1>
                <p class="text-sm text-steel">Pantau status pengajuan peminjaman atau pengambilan barang Anda.</p>
            </div>
            
            <div class="relative z-50">
                <button onclick="toggleNotif()" class="relative p-3 bg-white border border-blueLt/50 rounded-xl text-steel hover:text-primary hover:shadow-md transition">
                    <i class="fa-solid fa-bell text-xl"></i>
                    <?php if(isset($data['unread_count']) && $data['unread_count'] > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-hotpink text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-[#f8fdff] shadow-sm">
                            <?= $data['unread_count']; ?>
                        </span>
                    <?php endif; ?>
                </button>

                <div id="notifDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-[16px] shadow-2xl border border-blueLt/50 overflow-hidden transform transition-all text-left">
                    <div class="p-4 border-b border-blueLt/50 flex justify-between items-center bg-[#f8fdff]">
                        <h3 class="font-heading font-bold text-dark text-sm m-0">Notifikasi</h3>
                        <?php if(isset($data['unread_count']) && $data['unread_count'] > 0): ?>
                            <a href="<?= BASEURL; ?>/user/markNotifRead" class="text-[10px] font-bold text-primary hover:text-blueMd transition">Tandai Dibaca ✔</a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="max-h-80 overflow-y-auto">
                        <?php if(empty($data['notifs'])): ?>
                            <p class="p-6 text-center text-xs text-steel font-medium">Belum ada notifikasi baru.</p>
                        <?php else: ?>
                            <?php foreach($data['notifs'] as $notif): ?>
                                <div class="p-4 border-b border-gray-50 hover:bg-[#f8fdff] transition <?= $notif['is_read'] == 0 ? 'bg-blueLt/10' : 'opacity-70' ?>">
                                    <?php 
                                        $color = 'text-blueMd';
                                        if($notif['type'] == 'success') $color = 'text-primary';
                                        if($notif['type'] == 'danger') $color = 'text-[#fc4696]';
                                        if($notif['type'] == 'warning') $color = 'text-[#fc4696]';
                                    ?>
                                    <h4 class="text-xs font-bold <?= $color; ?> mb-1"><?= $notif['title']; ?></h4>
                                    <p class="text-[11px] text-dark leading-relaxed m-0"><?= $notif['message']; ?></p>
                                    <p class="text-[9px] text-steel mt-2 font-mono m-0"><?= date('d M Y, H:i', strtotime($notif['created_at'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fdff] text-primary text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-blueLt/50">Barang</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Jenis</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Qty</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Status</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Catatan Admin</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['transactions'])) : ?>
                            <tr><td colspan="5" class="p-8 text-center text-steel font-medium">Belum ada riwayat permintaan.</td></tr>
                        <?php else : ?>
                            <?php foreach ($data['transactions'] as $tx) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff] transition">
                                <td class="p-4">
                                    <p class="font-bold text-dark"><?= $tx['item_name']; ?></p>
                                    <p class="text-[10px] text-hotpink font-mono"><?= $tx['item_code']; ?></p>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase bg-blueLt/30 text-steel">
                                        <?= $tx['type']; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-center font-bold text-dark"><?= $tx['quantity']; ?></td>
                                <td class="p-4 text-center">
                                    <?php 
                                        $color = ($tx['status'] == 'pending') ? 'bg-[#fc4696]/10 text-[#fc4696]' : 
                                                (($tx['status'] == 'approved') ? 'bg-primary/20 text-blueMd' : 
                                                (($tx['status'] == 'returned') ? 'bg-primary text-white' : 'bg-[#fc4696]/20 text-[#fc4696]'));
                                    ?>
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?= $color ?>"><?= $tx['status']; ?></span>
                                </td>
                                <td class="p-4 text-xs italic text-steel"><?= $tx['notes_admin'] ?? '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function toggleNotif() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Tutup dropdown kalau user klik di luar area notifikasi
        window.addEventListener('click', function(e) {
            const button = document.querySelector('button[onclick="toggleNotif()"]');
            const dropdown = document.getElementById('notifDropdown');
            if (button && dropdown && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>