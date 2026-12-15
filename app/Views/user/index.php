<?php $this->view('layouts/head', $data); ?>
</head>
<body class="bg-[#f8fdff] font-sans text-dark h-screen flex overflow-hidden m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 h-full p-6 flex flex-col hidden md:flex shrink-0 shadow-sm">
        <?php $this->view('layouts/sidebar', ['active' => '/user']); ?>
    </aside>

    <main class="flex-1 h-full p-8 overflow-y-auto relative z-10">
        
        <header class="mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Katalog Inventaris</h1>
                <p class="text-sm text-steel">Cari dan ajukan peminjaman atau pengambilan barang.</p>
            </div>
            
            <?php $this->view('layouts/notif', $data); ?>
        </header>

        <form action="<?= BASEURL; ?>/user" method="GET" class="mb-6 flex items-center gap-2 relative z-10">
            <div class="flex-1">
                <input type="text" name="keyword" placeholder="Cari barang..." value="<?= htmlspecialchars($_GET['keyword'] ?? ''); ?>" 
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
                <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <div class="h-40 w-full bg-[#f8fdff] p-4 flex justify-center items-center border-b border-blueLt/50">
                        <img src="<?= item_image($item['image']); ?>" alt="<?= $item['name']; ?>" class="max-h-full object-contain" onerror="this.onerror=null; this.src='<?= item_image(null); ?>'">
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-[10px] font-bold text-hotpink uppercase"><?= $item['category_name']; ?></span>
                        <h3 class="font-bold text-dark text-md leading-tight mb-2"><?= $item['name']; ?></h3>
                        <div class="mt-auto pt-4 flex items-center justify-between border-t border-blueLt/30">
                            <p class="font-bold text-blueMd text-sm"><?= $item['stock']; ?> <span class="text-xs font-normal text-steel">Tersedia</span></p>
                            <div class="flex gap-1">
                                <?php if($item['is_borrowable']) : ?>
                                    <button onclick="openRequestModal(<?= js_args($item['id'], $item['name'], $item['stock'], 'borrow'); ?>)" class="bg-blueLt/40 text-primary px-3 py-1 rounded-lg font-bold text-xs hover:bg-primary hover:text-white transition">Pinjam</button>
                                <?php endif; ?>
                                <?php if($item['is_takeable']) : ?>
                                    <button onclick="openRequestModal(<?= js_args($item['id'], $item['name'], $item['stock'], 'take'); ?>)" class="bg-pink-50 text-hotpink px-3 py-1 rounded-lg font-bold text-xs hover:bg-hotpink hover:text-white transition">Ambil</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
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