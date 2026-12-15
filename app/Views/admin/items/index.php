<?php $this->view('layouts/head', $data); ?>
</head>

<body class="bg-[#f8fdff] font-sans text-dark h-screen flex overflow-hidden m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 h-full p-6 flex flex-col hidden md:flex shrink-0 shadow-sm">
        <?php $this->view('layouts/sidebar', ['active' => '/admin/items']); ?>
    </aside>

    <main class="flex-1 h-full p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Manajemen Inventaris</h1>
                <p class="text-sm text-steel">Kelola data barang, stok, dan gambar inventaris.</p>
            </div>
            
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-primary hover:bg-blueMd text-white px-5 py-2.5 rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20 transition">
                + Tambah Barang
            </button>
        </div>

        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden mb-10">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fdff] text-primary text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Foto</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Detail Barang</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Kategori</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Stok</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Kondisi & Izin</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['items'])) : ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-steel font-medium">Belum ada data barang inventaris.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['items'] as $item) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff] transition">
                                <td class="p-4 text-center">
                                    <img src="<?= item_image($item['image']); ?>" alt="<?= $item['name']; ?>" class="w-12 h-12 object-cover rounded-lg border border-blueLt mx-auto shadow-sm" onerror="this.onerror=null; this.src='<?= item_image(null); ?>'">
                                </td>
                                
                                <td class="p-4">
                                    <p class="font-bold text-dark"><?= $item['name']; ?></p>
                                    <p class="text-xs text-blueMd font-mono mt-0.5"><?= $item['code']; ?></p>
                                </td>
                                
                                <td class="p-4 font-semibold text-steel">
                                    <?= $item['category_name'] ?? '-'; ?>
                                </td>
                                
                                <td class="p-4 text-center font-bold <?= ($item['stock'] <= $item['stock_min']) ? 'text-[#fc4696]' : 'text-blueMd' ?>">
                                    <?= $item['stock']; ?>
                                </td>
                                
                                <td class="p-4 text-center space-y-1">
                                    <span class="inline-block px-2 py-1 text-[10px] font-bold rounded-full <?= ($item['condition'] == 'good') ? 'bg-primary/20 text-blueMd' : 'bg-[#fc4696]/20 text-[#fc4696]' ?>">
                                        <?= strtoupper($item['condition']); ?>
                                    </span>
                                    <div class="flex justify-center gap-1 mt-1 text-[10px] font-bold text-steel">
                                        <?php if($item['is_borrowable']) echo '<span class="bg-blueLt/50 px-1.5 rounded">PINJAM</span>'; ?>
                                        <?php if($item['is_takeable']) echo '<span class="bg-blueLt/50 px-1.5 rounded">AMBIL</span>'; ?>
                                    </div>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <button onclick="openRestockModal(<?= js_args($item['id'], $item['name'], $item['stock']); ?>)" class="text-[#10a6f4] hover:text-primary mx-1 font-bold text-xs uppercase tracking-wide">+ Stok</button>
                                    
                                    <button onclick="openEditModal(<?= js_args($item); ?>)" class="text-primary hover:text-blueMd mx-1 font-bold text-xs uppercase tracking-wide">Edit</button>
                                    
                                    <a href="<?= BASEURL; ?>/admin/deleteItem/<?= $item['id']; ?>" onclick="return confirm('Yakin ingin menghapus barang ini beserta fotonya?')" class="text-[#fc4696] hover:text-[#fc0b70] mx-1 font-bold text-xs uppercase tracking-wide">Hapus</a>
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
        <div class="bg-white w-full max-w-2xl rounded-[20px] p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Tambah Barang Inventaris</h2>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/storeItem" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Nama Barang</label>
                        <input type="text" name="name" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Kode Barang</label>
                        <input type="text" name="code" required placeholder="Contoh: LAP-001" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-mono uppercase">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Kategori</label>
                        <select name="category_id" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium text-dark">
                            <option value="" disabled selected>Pilih Kategori...</option>
                            <?php foreach($data['kategori'] as $kat): ?>
                                <option value="<?= $kat['id']; ?>"><?= $kat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Kondisi</label>
                        <select name="condition" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium text-dark">
                            <option value="good">Baik (Good)</option>
                            <option value="damaged">Rusak (Damaged)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Stok Awal</label>
                        <input type="number" name="stock" min="0" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Minimal Stok (Alert)</label>
                        <input type="number" name="stock_min" min="0" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Foto Barang</label>
                    <input type="file" name="image" accept="image/png, image/jpeg, image/jpg" class="w-full p-2 bg-[#f8fdff] border border-blueLt rounded-[10px] text-sm text-steel file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary/20 file:text-blueMd hover:file:bg-primary/30">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Deskripsi & Spesifikasi</label>
                    <textarea name="description" rows="2" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>

                <div class="bg-blueLt/20 p-3 rounded-[10px] border border-blueLt flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_borrowable" value="1" class="w-4 h-4 text-primary focus:ring-primary border-blueLt rounded">
                        <span class="text-sm font-bold text-dark">Bisa Dipinjam</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_takeable" value="1" class="w-4 h-4 text-[#fc4696] focus:ring-[#fc4696] border-blueLt rounded">
                        <span class="text-sm font-bold text-dark">Bisa Diambil Permanen</span>
                    </label>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50 p-4">
        <div class="bg-white w-full max-w-2xl rounded-[20px] p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Edit Barang Inventaris</h2>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/updateItem" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Nama Barang</label>
                        <input type="text" name="name" id="edit_name" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Kode Barang</label>
                        <input type="text" name="code" id="edit_code" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-mono uppercase">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Kategori</label>
                        <select name="category_id" id="edit_category" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium text-dark">
                            <?php foreach($data['kategori'] as $kat): ?>
                                <option value="<?= $kat['id']; ?>"><?= $kat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Kondisi</label>
                        <select name="condition" id="edit_condition" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium text-dark">
                            <option value="good">Baik (Good)</option>
                            <option value="damaged">Rusak (Damaged)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Stok Saat Ini</label>
                        <input type="number" name="stock" id="edit_stock" min="0" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Minimal Stok (Alert)</label>
                        <input type="number" name="stock_min" id="edit_stock_min" min="0" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" accept="image/png, image/jpeg, image/jpg" class="w-full p-2 bg-[#f8fdff] border border-blueLt rounded-[10px] text-sm text-steel file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary/20 file:text-blueMd hover:file:bg-primary/30">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Deskripsi & Spesifikasi</label>
                    <textarea name="description" id="edit_description" rows="2" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>

                <div class="bg-blueLt/20 p-3 rounded-[10px] border border-blueLt flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_borrowable" id="edit_is_borrowable" value="1" class="w-4 h-4 text-primary focus:ring-primary border-blueLt rounded">
                        <span class="text-sm font-bold text-dark">Bisa Dipinjam</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_takeable" id="edit_is_takeable" value="1" class="w-4 h-4 text-[#fc4696] focus:ring-[#fc4696] border-blueLt rounded">
                        <span class="text-sm font-bold text-dark">Bisa Diambil Permanen</span>
                    </label>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Update Barang</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalRestock" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-4">Tambah Stok Barang</h2>
            <button onclick="document.getElementById('modalRestock').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="<?= BASEURL; ?>/admin/storeRestock" method="POST" class="space-y-4">
                <input type="hidden" name="item_id" id="restock_item_id">
                
                <div class="bg-blueLt/20 p-4 rounded-[10px] border border-blueLt/50">
                    <p id="restock_item_name" class="font-bold text-dark text-lg"></p>
                    <p class="text-xs text-steel">Stok saat ini: <span id="restock_current_stock" class="font-bold"></span></p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Jumlah Ditambahkan</label>
                    <input type="number" name="qty_added" id="restock_qty" min="1" required class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Catatan</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Pembelian dari supplier" class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalRestock').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20">Tambah Stok</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(item) {
            document.getElementById('edit_id').value = item.id;
            document.getElementById('edit_name').value = item.name;
            document.getElementById('edit_code').value = item.code;
            document.getElementById('edit_category').value = item.category_id;
            document.getElementById('edit_condition').value = item.condition;
            document.getElementById('edit_stock').value = item.stock;
            document.getElementById('edit_stock_min').value = item.stock_min;
            document.getElementById('edit_description').value = item.description;
            document.getElementById('edit_is_borrowable').checked = item.is_borrowable == 1;
            document.getElementById('edit_is_takeable').checked = item.is_takeable == 1;
            document.getElementById('modalEdit').classList.remove('hidden');
        }

        function openRestockModal(id, name, stock) {
            document.getElementById('restock_item_id').value = id;
            document.getElementById('restock_item_name').innerText = name;
            document.getElementById('restock_current_stock').innerText = stock;
            document.getElementById('restock_qty').value = 1;
            document.getElementById('modalRestock').classList.remove('hidden');
        }
    </script>
</body>
</html>
