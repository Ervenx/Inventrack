<?php $this->view('layouts/head', $data); ?>
</head>
<body class="bg-[#f8fdff] font-sans text-dark min-h-screen flex m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 min-h-screen p-6 flex flex-col hidden md:flex shrink-0 shadow-sm">
        <?php $this->view('layouts/sidebar', ['active' => '/admin/category']); ?>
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
                                    <button onclick="openEditModal(<?= js_args($kat['id'], $kat['name'], $kat['icon'], $kat['description']); ?>)" class="text-primary hover:text-blueMd mx-1 font-bold text-xs uppercase tracking-wide">Edit</button>
                                    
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