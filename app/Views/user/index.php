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
            <a href="<?= BASEURL; ?>/user" class="px-4 py-3 rounded-xl bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20">
                <i class="fa-solid fa-box-open"></i> Katalog Barang
            </a>
            <a href="<?= BASEURL; ?>/user/myRequests" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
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
        
        <header class="mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Katalog Inventaris</h1>
                <p class="text-sm text-steel">Cari dan ajukan peminjaman atau pengambilan barang.</p>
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

        <form action="<?= BASEURL; ?>/user" method="GET" class="mb-6 flex items-center gap-2 relative z-10">
            <div class="flex-1">
                <input type="text" name="keyword" placeholder="Cari barang..." value="<?= $_GET['keyword'] ?? ''; ?>" 
                       class="w-full p-2.5 bg-white border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm shadow-sm">
            </div>
            <div class="w-32">
                <select name="category" class="w-full p-2.5 bg-white border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm shadow-sm text-steel">
                    <option value="">Semua</option>
                    <?php foreach($data['kategori'] as $kat): ?>
                        <option value="<?= $kat['id']; ?>" <?= (isset($_GET['category']) && $_GET['category'] == $kat['id']) ? 'selected' : ''; ?>>
                            <?= $kat['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex gap-1 shrink-0">
                <button type="submit" class="p-2.5 px-4 bg-primary text-white font-bold text-sm rounded-[10px] shadow-sm hover:bg-blueMd transition">
                    <i class="fas fa-search"></i>
                </button>
                <a href="<?= BASEURL; ?>/user" class="p-2.5 px-4 bg-white border border-blueLt rounded-[10px] text-steel hover:bg-blueLt/20 transition">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 relative z-10">
            <?php foreach ($data['items'] as $item) : ?>
                <?php if($item['stock'] > 0 && $item['condition'] == 'good') : ?>
                <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <div class="h-40 w-full bg-[#f8fdff] p-4 flex justify-center items-center border-b border-blueLt/50">
                        <img src="<?= BASEURL; ?>/public/assets/uploads/<?= $item['image']; ?>" alt="<?= $item['name']; ?>" class="max-h-full object-contain" onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-[10px] font-bold text-hotpink uppercase"><?= $item['category_name']; ?></span>
                        <h3 class="font-bold text-dark text-md leading-tight mb-2"><?= $item['name']; ?></h3>
                        <div class="mt-auto pt-4 flex items-center justify-between border-t border-blueLt/30">
                            <p class="font-bold text-blueMd text-sm"><?= $item['stock']; ?> <span class="text-xs font-normal text-steel">Tersedia</span></p>
                            <div class="flex gap-1">
                                <?php if($item['is_borrowable']) : ?>
                                    <button onclick="openRequestModal(<?= $item['id']; ?>, '<?= htmlspecialchars($item['name'], ENT_QUOTES); ?>', <?= $item['stock']; ?>, 'borrow')" class="bg-blueLt/40 text-primary px-3 py-1 rounded-lg font-bold text-xs hover:bg-primary hover:text-white transition">Pinjam</button>
                                <?php endif; ?>
                                <?php if($item['is_takeable']) : ?>
                                    <button onclick="openRequestModal(<?= $item['id']; ?>, '<?= htmlspecialchars($item['name'], ENT_QUOTES); ?>', <?= $item['stock']; ?>, 'take')" class="bg-pink-50 text-hotpink px-3 py-1 rounded-lg font-bold text-xs hover:bg-hotpink hover:text-white transition">Ambil</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="modalRequest" class="fixed inset-0 bg-dark/60 backdrop-blur-sm hidden flex justify-center items-center z-[100] p-4">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Form <span id="req_type_title" class="text-hotpink">Request</span></h2>
            <button onclick="document.getElementById('modalRequest').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-hotpink">✖</button>
            
            <form action="<?= BASEURL; ?>/user/storeRequest" method="POST" class="space-y-4">
                <input type="hidden" name="item_id" id="req_item_id">
                <input type="hidden" name="type" id="req_type">
                
                <div class="bg-blueLt/20 p-4 rounded-[10px] border border-blueLt/50">
                    <p class="text-xs font-bold text-steel uppercase tracking-wider mb-1">Barang Terpilih</p>
                    <p id="req_item_name" class="font-bold text-dark text-lg"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Jumlah (Qty)</label>
                    <input type="number" name="quantity" id="req_quantity" min="1" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    <p class="text-[10px] text-steel mt-1">Stok Tersedia: <span id="req_max_stock" class="font-bold"></span></p>
                </div>

                <div id="div_due_date" class="hidden">
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Rencana Tanggal Kembali</label>
                    <input type="date" name="due_date" id="req_due_date" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Tujuan / Keperluan</label>
                    <textarea name="notes_user" rows="2" required placeholder="Jelaskan untuk keperluan apa..." class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalRequest').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-gradient-to-r from-hotpink to-pink-500 hover:opacity-90 text-white rounded-[10px] font-bold text-sm shadow-lg shadow-hotpink/20">Submit Request</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // JS Untuk Notifikasi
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

        // JS Untuk Modal Request
        function openRequestModal(itemId, itemName, maxStock, type) {
            document.getElementById('req_item_id').value = itemId;
            document.getElementById('req_item_name').innerText = itemName;
            document.getElementById('req_max_stock').innerText = maxStock;
            document.getElementById('req_quantity').max = maxStock;
            document.getElementById('req_quantity').value = 1;
            document.getElementById('req_type').value = type;
            
            if (type === 'borrow') {
                document.getElementById('req_type_title').innerText = 'Peminjaman';
                document.getElementById('req_type_title').className = 'text-primary';
                document.getElementById('div_due_date').classList.remove('hidden');
                document.getElementById('req_due_date').required = true;
            } else {
                document.getElementById('req_type_title').innerText = 'Pengambilan';
                document.getElementById('req_type_title').className = 'text-hotpink';
                document.getElementById('div_due_date').classList.add('hidden');
                document.getElementById('req_due_date').required = false;
            }
            document.getElementById('modalRequest').classList.remove('hidden');
        }
    </script>
</body>
</html>