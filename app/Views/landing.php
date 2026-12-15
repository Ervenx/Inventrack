<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvenTrack Pro — Manage Inventory with Precision</title>
    <link rel="icon" type="image/png" href="<?= BASEURL; ?>/public/assets/img/Logo.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#52d0fc',   /* */
                        secondary: '#fc4696', /* */
                        dark: '#1b1c2f',      /* */
                        hotPink: '#fc0b70',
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
        /* Menggunakan gradient.webp sebagai background utama hero */

        html {
            scroll-behavior: smooth;
        }

        .hero-section {
            background-image: url('<?= BASEURL; ?>/public/assets/img/gradient.webp');
            background-size: cover;
            background-position: center;
        }
        
        .floating {
            animation: float 5s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(var(--tw-rotate, 0deg)); }
            50% { transform: translateY(-15px) rotate(var(--tw-rotate, 0deg)); }
        }
    </style>
</head>
<body class="font-sans text-dark bg-white">

    <div class="fixed w-full top-8 z-50 px-6">
        <nav class="max-w-fit mx-auto bg-white/90 backdrop-blur-md border border-white/20 py-2 pl-3 pr-2.5 rounded-[10px] flex items-center gap-8 shadow-sm">
            <div class="flex items-center gap-2">
                <img src="<?= BASEURL; ?>/public/assets/img/Logo.png" alt="Logo" class="w-8 h-8 object-contain">
            </div>

            <div class="hidden md:flex items-center gap-6 text-[11px] font-bold uppercase tracking-widest text-gray-400">
                <a href="#how-it-works" class="hover:text-primary transition-colors">How it Works</a>
                <a href="#features" class="hover:text-primary transition-colors">Features</a>
                <a href="#get-started" class="hover:text-primary transition-colors">Get Started</a>
            </div>

            <a href="<?= BASEURL; ?>/auth" class="bg-secondary text-white px-6 py-2.5 rounded-[10px] text-[11px] font-bold hover:bg-hotPink transition-all shadow-md shadow-secondary/20">
                Login
            </a>
        </nav>
    </div>

    <section class="hero-section pt-48 pb-80 px-6 relative z-0 overflow-visible">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            
            <h1 class="text-5xl md:text-[84px] font-heading font-extrabold mb-8 leading-[1] tracking-tight">
                <span class="text-white drop-shadow-sm">Manage Inventory<br>with </span>
                <span class="text-dark">Precision</span>
            </h1>

            <p class="text-dark/70 max-w-xl mx-auto mb-10 text-sm md:text-base leading-relaxed font-medium">
                Optimalkan operasional gudang Anda dengan real-time. <br>
                Solusi cerdas untuk efisiensi bisnis masa depan.
            </p>

            <a href="<?= BASEURL; ?>/auth" class="inline-block bg-secondary text-white px-10 py-4 rounded-[10px] font-bold text-sm shadow-xl shadow-secondary/40 hover:scale-105 transition-transform">
                Start Now
            </a>
            
            <div class="mt-20 relative max-w-5xl mx-auto">
                <div class="absolute -left-12 md:-left-20 top-1/2 w-32 md:w-48 floating z-30 hidden lg:block" style="--tw-rotate: 12deg;">
                    <img src="<?= BASEURL; ?>/public/assets/img/storage-shelf.webp" alt="Shelf Icon">
                </div>

                <div class="relative z-10 bg-white/30 backdrop-blur-sm p-3 rounded-[40px] shadow-2xl border border-white/20">
                    <img src="<?= BASEURL; ?>/public/assets/img/dash.webp" alt="InvenTrack Dashboard" class="rounded-[30px] w-full shadow-lg border border-white/10">
                </div>

                <div class="absolute -right-12 md:-right-20 top-1/4 w-32 md:w-48 floating z-30 hidden lg:block" style="--tw-rotate: -12deg; animation-delay: 1s;">
                    <img src="<?= BASEURL; ?>/public/assets/img/barcode-scanner.webp" alt="Scanner Icon">
                </div>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="relative z-20 -mt-60 bg-white rounded-t-[60px] md:rounded-t-[100px] py-24 px-6 scroll-mt-32">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <p class="text-primary text-[11px] font-bold uppercase tracking-[0.3em] mb-4">Proses Kami</p>
                <h2 class="text-3xl md:text-4xl font-heading font-extrabold text-dark">Tiga Langkah Menuju Efisiensi</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-[32px] border border-blueLt/50 text-center flex flex-col items-center hover:shadow-xl hover:shadow-blueLt/20 transition-all group">
                    <div class="w-16 h-16 bg-[#fff0f7] rounded-full flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                        <img src="<?= BASEURL; ?>/public/assets/img/lacak_icon.png" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <h3 class="text-xl font-heading font-bold mb-4 text-dark">Lacak Inventaris</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Pantau setiap pergerakan barang masuk dan keluar secara real-time dengan sistem scanning otomatis.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-[32px] border border-blueLt/50 text-center flex flex-col items-center hover:shadow-xl hover:shadow-blueLt/20 transition-all group">
                    <div class="w-16 h-16 bg-[#fff0f7] rounded-full flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                        <img src="<?= BASEURL; ?>/public/assets/img/kelola_icon.png" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <h3 class="text-xl font-heading font-bold mb-4 text-dark">Kelola Stok</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Organisir kategori dan lokasi penyimpanan secara cerdas untuk akses pengambilan barang yang lebih cepat.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-[32px] border border-blueLt/50 text-center flex flex-col items-center hover:shadow-xl hover:shadow-blueLt/20 transition-all group">
                    <div class="w-16 h-16 bg-[#fff0f7] rounded-full flex items-center justify-center mb-8 group-hover:scale-110 transition-transform">
                        <img src="<?= BASEURL; ?>/public/assets/img/laporan_icon.png" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <h3 class="text-xl font-heading font-bold mb-4 text-dark">Laporan Otomatis</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Dapatkan analisis mendalam dan laporan performa inventaris secara instan setiap akhir periode.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-24 px-6 bg-white overflow-hidden scroll-mt-32">
    <div class="max-w-7xl mx-auto">
        
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-heading font-extrabold text-dark mb-4">Fitur Unggulan</h2>
            <p class="text-gray-400 text-sm max-w-2xl mx-auto leading-relaxed">
                Dirancang untuk memenuhi kompleksitas pengelolaan gudang modern dengan <br> antarmuka yang intuitif.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="md:col-span-2 bg-[#f8fdff] rounded-[40px] border border-blueLt/50 p-8 md:p-12 flex flex-col md:flex-row items-center overflow-hidden relative group">
                <div class="flex-1 z-10">
                    <div class="flex items-center gap-2 text-primary text-[10px] font-extrabold uppercase tracking-widest mb-6">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                        </span>
                        Live Monitoring
                    </div>
                    <h3 class="text-2xl md:text-3xl font-heading font-extrabold mb-4">Real-time Tracking</h3>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-xs">
                        Visualisasi pergerakan unit secara langsung di dashboard utama dengan akurasi hingga level rak terkecil.
                    </p>
                </div>
                <div class="flex-1 mt-10 md:mt-0 md:absolute md:-right-10 lg:-right-20 transform group-hover:scale-105 transition-transform duration-500">
                    <img src="<?= BASEURL; ?>/public/assets/img/mockup.webp" alt="Laptop Mockup" class="w-full md:w-[500px] drop-shadow-2xl">
                </div>
            </div>

            <div class="bg-[#FDE0EE] rounded-[40px] border border-pink-100 p-8 md:p-10 flex flex-col justify-between group">
                <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-secondary text-2xl mb-8 shadow-sm">
                    <img src="<?= BASEURL; ?>/public/assets/img/warehouse.png" alt="Logo" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <h3 class="text-2xl font-heading font-extrabold mb-4">Smart Categorization</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Sistem AI yang membantu pengelompokkan barang berdasarkan frekuensi penggunaan dan jenis material.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-[40px] border border-blueLt/50 p-8 md:p-10 flex flex-col justify-between overflow-hidden relative group">
                <div>
                    <div class="flex items-center gap-2 text-secondary text-[10px] font-extrabold uppercase tracking-widest mb-6">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                        Request Based
                    </div>
                    <h3 class="text-2xl font-heading font-extrabold mb-4">Approval Workflow</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-8">
                        Alur persetujuan bertingkat untuk menjaga keamanan stok berharga Anda.
                    </p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 shadow-inner translate-y-4 group-hover:translate-y-2 transition-transform">
                    <div class="space-y-2">
                        <div class="h-2 w-1/2 bg-gray-200 rounded"></div>
                        <div class="h-2 w-3/4 bg-gray-100 rounded"></div>
                        <div class="flex gap-2 pt-2">
                            <div class="h-6 w-12 bg-primary/20 rounded"></div>
                            <div class="h-6 w-12 bg-secondary/20 rounded"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 bg-[#C8EEF8] rounded-[40px] border border-blueLt/50 p-8 md:p-12 flex flex-col md:flex-row relative overflow-hidden group">
                <div class="flex-1 z-10">
                    <h3 class="text-2xl md:text-3xl font-heading font-extrabold mb-4">Automated Reports</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-8 max-w-sm">
                        Lupakan pembuatan laporan manual. InvenTrack Pro menyusun data harian, mingguan, dan bulanan secara otomatis dalam format profesional.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <span class="px-4 py-2 bg-white/60 backdrop-blur-sm rounded-full text-[10px] font-bold text-primary border border-primary/10">PDF</span>
                        <span class="px-4 py-2 bg-white/60 backdrop-blur-sm rounded-full text-[10px] font-bold text-primary border border-primary/10">EXCEL</span>
                        <span class="px-4 py-2 bg-white/60 backdrop-blur-sm rounded-full text-[10px] font-bold text-primary border border-primary/10">CSV</span>
                    </div>
                </div>
                <div class="absolute right-10 bottom-0 text-[180px] opacity-10 pointer-events-none group-hover:scale-110 transition-transform duration-700">
                    📄
                </div>
            </div>

        </div>
    </div>
</section>

<section id="get-started" class="pb-24 px-6 bg-white scroll-mt-32">
    <div class="max-w-7xl mx-auto relative overflow-hidden rounded-[48px] p-12 md:p-20 text-center shadow-2xl shadow-primary/20" 
         style="background: linear-gradient(135deg, #52d0fc 0%, #10a6f4 100%);">
        
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-32 h-32 border-2 border-white/10 rounded-full opacity-20"></div>

        <div class="relative z-10">
            <h2 class="text-4xl md:text-5xl font-heading font-extrabold text-white mb-6 leading-tight">
                Siap Mengoptimalkan <br class="hidden md:block"> Inventaris Anda?
            </h2>
            
            <p class="text-white/80 text-sm md:text-base max-w-xl mx-auto mb-10 leading-relaxed font-medium">
                Bergabunglah dengan ribuan bisnis yang telah meningkatkan efisiensi gudang hingga 40% dengan InvenTrack Pro.
            </p>

            <a href="<?= BASEURL; ?>/auth" 
               class="inline-block bg-secondary hover:bg-hotPink text-white px-10 py-4 rounded-[10px] font-bold text-sm md:text-base transition-all shadow-xl shadow-black/10 active:scale-95">
                Mulai Gratis Sekarang
            </a>
        </div>

        <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/5 rounded-full"></div>
    </div>
</section>

<footer class="bg-white text-dark pt-16 pb-20 px-6">
    <div class="max-w-7xl mx-auto border-t border-blueLt/30 pt-16">
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="<?= BASEURL; ?>/public/assets/img/logo_biru.png" alt="Logo" class="w-6 h-6 object-contain">
                    <span class="font-heading font-extrabold text-lg tracking-tight">
                        InvenTrack 
                    </span>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Solusi manajemen inventaris kelas dunia untuk bisnis yang mengedepankan presisi dan pertumbuhan.
                </p>
            </div>

            <div>
                <h4 class="font-heading font-bold text-base mb-6 text-dark">Produk</h4>
                <ul class="text-slate-500 text-sm space-y-4">
                    <li><a href="#" class="hover:text-primary transition-colors">Fitur Utama</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Visualisasi 3D</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Integrasi API</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Keamanan Data</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-heading font-bold text-base mb-6 text-dark">Perusahaan</h4>
                <ul class="text-slate-500 text-sm space-y-4">
                    <li><a href="#" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Karir</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Blog</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-heading font-bold text-base mb-6 text-dark">Bantuan</h4>
                <ul class="text-slate-500 text-sm space-y-4">
                    <li><a href="#" class="hover:text-primary transition-colors">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Dokumentasi</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Komunitas</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Privasi</a></li>
                </ul>
            </div>

        </div>

        <div class="pt-8 border-t border-blueLt/30 flex flex-col md:flex-row justify-between items-center text-xs text-slate-400 gap-4">
            <p>© 2026 InvenTrack Pro. Hak Cipta Dilindungi Undang-Undang.</p>
            
            <div class="flex gap-6">
                <a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-primary transition-colors">Cookie</a>
            </div>
        </div>

    </div>
</footer>

</body>
</html>
