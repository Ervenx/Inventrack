<?php $this->view('layouts/head', $data); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#f8fdff] font-sans text-dark min-h-screen flex m-0 p-0">

    <aside class="w-64 bg-white border-r border-blueLt/50 h-screen fixed left-0 top-0 p-6 flex flex-col shadow-sm z-50">
        <?php $this->view('layouts/sidebar', ['active' => '/admin']); ?>
    </aside>

    <main class="flex-1 ml-64 p-8 h-screen overflow-y-auto relative z-10">
        
        <header class="mb-10 flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-heading font-bold text-dark mb-1">Overview Dashboard</h1>
                <p class="text-sm text-steel">Selamat datang kembali di panel kendali inventaris.</p>
            </div>
            
            <?php $this->view('layouts/notif', $data); ?>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-primary p-6 rounded-[16px] border border-blueLt/50 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-blueLt/30 text-white flex items-center justify-center text-xl"><i class="fa-solid fa-box"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-white uppercase tracking-wider mb-1">Jenis Barang</p>
                    <h3 class="text-2xl font-heading font-extrabold text-white"><?= $data['stats']['total_items']; ?></h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[16px] border border-hotpink/50 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-pink-100 text-hotpink flex items-center justify-center text-xl"><i class="fa-solid fa-hourglass-half"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-dark uppercase tracking-wider mb-1">Pending Request</p>
                    <h3 class="text-2xl font-heading font-extrabold text-dark"><?= $data['stats']['pending_requests']; ?></h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[16px] border border-hotpink/50 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-pink-100 text-hotpink flex items-center justify-center text-xl"><i class="fa-solid fa-business-time"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-dark uppercase tracking-wider mb-1">Sedang Dipinjam</p>
                    <h3 class="text-2xl font-heading font-extrabold text-dark"><?= $data['stats']['active_borrow']; ?></h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[16px] border border-primary shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-blueLt text-primary flex items-center justify-center text-xl"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-dark uppercase tracking-wider mb-1">Selesai/Kembali</p>
                    <h3 class="text-2xl font-heading font-extrabold text-dark"><?= $data['stats']['completed_tx']; ?></h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[20px] border border-blueLt/50 shadow-sm lg:col-span-2">
                <div class="mb-4 flex justify-between items-center">
                    <h2 class="font-heading font-bold text-dark text-lg">Transaksi per Kategori</h2>
                </div>
                <div class="relative h-[300px] w-full">
                    <canvas id="txCategoryChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[20px] border border-blueLt/50 shadow-sm">
                <div class="mb-4">
                    <h2 class="font-heading font-bold text-dark text-lg">Status Stok</h2>
                </div>
                <div class="relative h-[300px] w-full flex justify-center items-center">
                    <div class="absolute flex flex-col items-center pointer-events-none">
                        <span id="totalStockText" class="text-3xl font-heading font-bold text-dark">0</span>
                        <span class="text-[10px] font-bold text-steel uppercase">Total Stok</span>
                    </div>
                    <canvas id="stockStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-blueLt/50 flex justify-between items-center bg-[#f8fdff]">
                <h2 class="font-heading font-bold text-dark text-lg">Request Terbaru</h2>
                <a href="<?= BASEURL; ?>/admin/requests" class="text-xs font-bold text-primary hover:text-blueMd transition">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-steel text-[10px] uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-blueLt/50">Pemohon</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Barang</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['recent_requests'])) : ?>
                            <tr><td colspan="3" class="p-6 text-center text-steel font-medium">Belum ada request terbaru.</td></tr>
                        <?php else : ?>
                            <?php foreach ($data['recent_requests'] as $tx) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff]">
                                <td class="p-4 font-bold text-dark"><?= $tx['user_name']; ?></td>
                                <td class="p-4 text-blueMd font-semibold"><?= $tx['item_name']; ?></td>
                                <td class="p-4 text-center">
                                    <?php 
                                        $bg = 'bg-gray-100 text-gray-600';
                                        if($tx['status'] == 'pending') $bg = 'bg-dark/20 text-dark';
                                        if($tx['status'] == 'approved') $bg = 'bg-primary/20 text-blueMd';
                                        if($tx['status'] == 'rejected') $bg = 'bg-[#fc4696]/20 text-[#fc4696]';
                                        if($tx['status'] == 'returned') $bg = 'bg-dark text-primary';
                                    ?>
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase <?= $bg ?>"><?= $tx['status']; ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <script>
        // Data dari PHP Controller
        const txCatData = <?= json_encode($data['tx_category'] ?? []) ?>;
        const stockData = <?= json_encode($data['stock_status'] ?? ['tersedia'=>0, 'habis'=>0]) ?>;

        // --- SETUP BAR CHART (Transaksi per Kategori: Borrow vs Take) ---
        const catLabels = txCatData.length ? txCatData.map(item => item.category_name) : ['Tidak Ada Data'];
        const borrowValues = txCatData.length ? txCatData.map(item => item.total_borrow) : [0];
        const takeValues = txCatData.length ? txCatData.map(item => item.total_take) : [0];

        const ctxBar = document.getElementById('txCategoryChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: catLabels,
                datasets: [
                    {
                        label: 'BORROW',
                        data: borrowValues,
                        backgroundColor: '#52d0fc', // Biru
                        hoverBackgroundColor: '#10a6f4',
                        borderRadius: 4,
                        barThickness: 15
                    },
                    {
                        label: 'TAKE',
                        data: takeValues,
                        backgroundColor: '#fc4696', // Pink
                        hoverBackgroundColor: '#fc0b70',
                        borderRadius: 4,
                        barThickness: 15
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { precision: 0 },
                        grid: { borderDash: [5, 5] }
                    },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { 
                        display: true, 
                        position: 'top', 
                        align: 'end',
                        labels: { 
                            usePointStyle: true, 
                            boxWidth: 8,
                            font: { family: 'Plus Jakarta Sans', weight: 'bold', size: 10 },
                            color: '#5a778e'
                        } 
                    },
                    tooltip: { backgroundColor: '#1b1c2f', padding: 12, borderRadius: 8 }
                }
            }
        });

        // --- SETUP DOUGHNUT CHART (Status Stok) ---
        const totalStock = parseInt(stockData.tersedia) + parseInt(stockData.habis);
        document.getElementById('totalStockText').innerText = totalStock;

        const ctxDoughnut = document.getElementById('stockStatusChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Empty'],
                datasets: [{
                    data: [stockData.tersedia, stockData.habis],
                    backgroundColor: ['#52d0fc', '#fc4696'], // Primary & Hotpink
                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', // Ketebalan cincin donut
                plugins: {
                    legend: { 
                        position: 'bottom', 
                        labels: { 
                            padding: 20, 
                            usePointStyle: true,
                            font: { family: 'Plus Jakarta Sans', weight: 'bold' } 
                        } 
                    },
                    tooltip: { backgroundColor: '#1b1c2f', padding: 12, borderRadius: 8 }
                }
            }
        });
    </script>
</body>
</html>