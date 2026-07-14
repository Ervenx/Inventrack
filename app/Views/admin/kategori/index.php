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
                        pink: '#f791b9',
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
<body class="bg-[#f8fdff] font-sans text-dark min-h-screen flex m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 min-h-screen p-6 flex flex-col hidden md:flex shrink-0 shadow-sm">
        <div class="mb-10">
            <span class="font-heading font-extrabold text-xl tracking-tight text-dark">
                InvenTrack <br> <span class="text-primary">Pro</span>
            </span>
        </div>
        
        <nav class="flex flex-col gap-2">
            <a href="<?= BASEURL; ?>/admin" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm" >
                <i class="fa-solid fa-house"></i>Dashboard
            </a>
            <a href="<?= BASEURL; ?>/admin/category" class="px-4 py-3 rounded-xl bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20">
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
            <a href="<?= BASEURL; ?>/admin/users" class="px-4 py-3 rounded-xl text-dark hover:bg-blueLt/30 transition flex items-center gap-3 font-semibold text-sm">
                <i class="fa-solid fa-users"></i>Pengguna
            </a>
        </nav>
        
        <div class="mt-auto pt-6">
            <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Akun Admin</p>
            <p class="font-bold text-dark text-sm mb-4"><?= $_SESSION['name'] ?? 'Administrator'; ?></p>
            <a href="<?= BASEURL; ?>/auth/logout" class="text-[#fc4696] font-bold text-sm hover:text-[#fc0b70] transition">Keluar Sistem</a>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Manajemen Kategori</h1>
                <p class="text-sm text-steel">Kelola daftar kategori barang inventaris Anda.</p>
            </div>
            
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-primary hover:bg-blueMd text-white px-5 py-2.5 rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20 transition">
                + Tambah Kategori
            </button>
        </div>

        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fdff] text-primary text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-blueLt/50 w-16 text-center">No</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 w-20 text-center">Icon</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Nama Kategori</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Deskripsi</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['kategori'])) : ?>
                            <tr>
                                <td colspan="5" class="p-8 text-center text-steel font-medium">Belum ada data kategori.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($data['kategori'] as $kat) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff] transition">
                                <td class="p-4 text-center font-medium"><?= $no++; ?></td>
                                
                                <td class="p-4 text-center text-xl text-blueMd">
                                    <i class="<?= $kat['icon']; ?>"></i>
                                </td>
                                
                                <td class="p-4 font-bold text-hotpink"><?= $kat['name']; ?></td>
                                <td class="p-4 text-steel"><?= $kat['description']; ?></td>
                                <td class="p-4 text-center">
                                    <button onclick="openEditModal(<?= $kat['id']; ?>, '<?= htmlspecialchars($kat['name'], ENT_QUOTES); ?>', '<?= htmlspecialchars($kat['icon'], ENT_QUOTES); ?>', '<?= htmlspecialchars($kat['description'], ENT_QUOTES); ?>')" class="text-primary hover:text-blueMd mx-1 font-bold text-xs uppercase tracking-wide">Edit</button>
                                    
                                    <a href="<?= BASEURL; ?>/admin/deleteCategory/<?= $kat['id']; ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?')" class="text-[#fc4696] hover:text-[#fc0b70] mx-1 font-bold text-xs uppercase tracking-wide">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modalTambah" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Tambah Kategori Baru</h2>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/storeCategory" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Nama Kategori</label>
                    <input type="text" name="name" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Class Icon</label>
                    <input type="text" name="icon" placeholder="Contoh: fas fa-laptop" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm">
                    <p class="text-[10px] text-steel mt-1">Gunakan class FontAwesome. Cari di <a href="https://fontawesome.com/search?o=r&m=free" target="_blank" class="text-primary hover:underline">fontawesome.com</a></p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Edit Kategori</h2>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/updateCategory" method="POST" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Nama Kategori</label>
                    <input type="text" name="name" id="edit_name" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Class Icon</label>
                    <input type="text" name="icon" id="edit_icon" placeholder="Contoh: fas fa-box" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Deskripsi</label>
                    <textarea name="description" id="edit_description" rows="3" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, name, icon, desc) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_icon').value = icon;
            document.getElementById('edit_description').value = desc;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>

</body>
</html>