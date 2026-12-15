<?php $this->view('layouts/head', $data); ?>
</head>

<body class="bg-[#f8fdff] font-sans text-dark h-screen flex overflow-hidden m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 h-full p-6 flex flex-col hidden md:flex shrink-0 shadow-sm">
        <?php $this->view('layouts/sidebar', ['active' => '/user/myRequests']); ?>
    </aside>

    <main class="flex-1 h-full p-8 overflow-y-auto relative z-10">
        
        <header class="mb-8 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Riwayat Permintaan</h1>
                <p class="text-sm text-steel">Pantau status pengajuan peminjaman atau pengambilan barang Anda.</p>
            </div>
            
            <?php $this->view('layouts/notif', $data); ?>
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
</body>
</html>