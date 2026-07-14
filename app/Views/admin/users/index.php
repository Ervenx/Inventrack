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
            <a href="<?= BASEURL; ?>/admin/reports" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-chart-simple"></i>Laporan
            </a>
            <a href="<?= BASEURL; ?>/admin/users" class="px-4 py-3 rounded-xl bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20">
                <i class="fa-solid fa-users"></i>Pengguna
            </a>
        </nav>
        
        <div class="mt-auto pt-6">
            <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Akun Admin</p>
            <p class="font-bold text-dark text-sm mb-4"><?= $_SESSION['name'] ?? 'Administrator'; ?></p>
            <a href="<?= BASEURL; ?>/auth/logout" class="text-[#fc4696] font-bold text-sm hover:text-[#fc0b70] transition">Keluar Sistem</a>
        </div>
    </aside>

    <main class="flex-1 h-full p-8 overflow-y-auto relative z-10">
        
        <header class="mb-8 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Manajemen Pengguna</h1>
                <p class="text-sm text-steel">Kelola akses, tambah staff, dan atur hak akses pengguna.</p>
            </div>
            
            <div class="flex items-center gap-4 relative z-50">
                <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-primary hover:bg-blueMd text-white px-5 py-2.5 rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20 transition">
                    + Tambah Pengguna
                </button>

                <button onclick="toggleNotif()" class="relative p-3 bg-white border border-blueLt/50 rounded-xl text-steel hover:text-primary hover:shadow-md transition">
                    <i class="fa-solid fa-bell text-xl"></i>
                    <?php if(isset($data['unread_count']) && $data['unread_count'] > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-hotpink text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-[#f8fdff] shadow-sm">
                            <?= $data['unread_count']; ?>
                        </span>
                    <?php endif; ?>
                </button>

                <div id="notifDropdown" class="hidden absolute right-0 top-14 mt-3 w-80 bg-white rounded-[16px] shadow-2xl border border-blueLt/50 overflow-hidden transform transition-all text-left">
                    <div class="p-4 border-b border-blueLt/50 flex justify-between items-center bg-[#f8fdff]">
                        <h3 class="font-heading font-bold text-dark text-sm m-0">Notifikasi</h3>
                        <?php if(isset($data['unread_count']) && $data['unread_count'] > 0): ?>
                            <a href="<?= BASEURL; ?>/admin/markNotifRead" class="text-[10px] font-bold text-primary hover:text-blueMd transition">Tandai Dibaca ✔</a>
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
                                        if($notif['type'] == 'success') $color = 'text-green-500';
                                        if($notif['type'] == 'danger') $color = 'text-[#fc4696]';
                                        if($notif['type'] == 'warning') $color = 'text-amber-500';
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

        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden mb-10">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fdff] text-primary text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-blueLt/50">Nama Lengkap</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Email</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Hak Akses</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['users'])) : ?>
                            <tr>
                                <td colspan="4" class="p-8 text-center text-steel font-medium">Belum ada data pengguna.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['users'] as $u) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff] transition">
                                <td class="p-4 font-bold text-dark flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blueLt/30 text-primary flex items-center justify-center font-bold">
                                        <?= strtoupper(substr($u['name'], 0, 1)); ?>
                                    </div>
                                    <?= $u['name']; ?>
                                </td>
                                
                                <td class="p-4 text-steel font-mono"><?= $u['email']; ?></td>
                                
                                <td class="p-4 text-center">
                                    <span class="inline-block px-3 py-1 text-[10px] font-bold rounded-full <?= ($u['role'] == 'admin') ? 'bg-primary/20 text-blueMd' : 'bg-gray-100 text-gray-600' ?>">
                                        <?= strtoupper($u['role']); ?>
                                    </span>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <button onclick="openEditModal(<?= $u['id']; ?>, '<?= $u['name']; ?>', '<?= $u['email']; ?>', '<?= $u['role']; ?>')" class="text-primary hover:text-blueMd mx-1 font-bold text-xs uppercase tracking-wide">Edit</button>
                                    
                                    <?php if($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="<?= BASEURL; ?>/admin/deleteUser/<?= $u['id']; ?>" onclick="return confirm('Yakin ingin menghapus akses pengguna ini?')" class="text-[#fc4696] hover:text-[#fc0b70] mx-1 font-bold text-xs uppercase tracking-wide">Hapus</a>
                                    <?php else: ?>
                                        <span class="text-gray-300 mx-1 font-bold text-xs uppercase tracking-wide cursor-not-allowed">Hapus</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modalTambah" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Tambah Pengguna</h2>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/storeUser" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Email</label>
                    <input type="email" name="email" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Password</label>
                    <input type="password" name="password" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Hak Akses (Role)</label>
                    <select name="role" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                        <option value="user">User / Staff</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Edit Pengguna</h2>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/updateUser" method="POST" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_name" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Ganti Password (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Hak Akses (Role)</label>
                    <select name="role" id="edit_role" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                        <option value="user">User / Staff</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Update User</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleNotif() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const button = document.querySelector('button[onclick="toggleNotif()"]');
            const dropdown = document.getElementById('notifDropdown');
            if (button && dropdown && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        function openEditModal(id, name, email, role) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
</body>
</html>