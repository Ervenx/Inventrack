<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    <link rel="icon" type="image/png" href="<?= BASEURL; ?>/public/assets/img/Logo.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#52d0fc',   
                        secondary: '#fc4696', 
                        dark: '#1b1c2f',      
                        blueLt: '#c8eef8',    
                        blueMd: '#10a6f4',    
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
        .right-gradient-bg {
            background-image: url('<?= BASEURL; ?>/public/assets/img/login-bg.webp');
            background-size: cover;
            background-position: center;
        }
        .floating-effect {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(var(--tw-rotate, 0deg)); }
            50% { transform: translateY(-10px) rotate(var(--tw-rotate, 0deg)); }
        }
    </style>
</head>
<body class="font-sans text-dark bg-white h-screen flex flex-col md:flex-row overflow-hidden m-0 p-0">

    <div class="w-full md:w-1/2 bg-white py-4 px-8 md:px-12 flex flex-col justify-between h-screen shrink-0">
        
        <div class="w-full max-w-[340px] mx-auto h-full flex flex-col justify-between">
            
            <div class="flex items-center justify-between w-full pt-2">
                <a href="<?= BASEURL; ?>" class="flex items-center gap-2.5 hover:opacity-80 transition-opacity">
                    <img src="<?= BASEURL; ?>/public/assets/img/logo_biru.png" alt="Logo" class="w-6 h-6 object-contain">
                    <span class="font-heading font-extrabold text-sm tracking-tight">
                        InvenTrack<span class="text-primary">Pro</span>
                    </span>
                </a>
            </div>

            <div class="w-full my-auto py-6">
                <h2 class="text-3xl font-heading font-extrabold text-dark mb-2 tracking-tight">
                    Welcome Back
                </h2>
                <p class="text-xs text-gray-400 font-medium mb-8 leading-relaxed">
                    Enter your email and password to access your account.
                </p>

                <form action="<?= BASEURL; ?>/auth/login" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-2">Email</label>
                        <input type="email" name="email" required placeholder="sellostore@company.com"
                               class="w-full p-3 bg-white text-dark border-[1.5px] border-blueLt rounded-[10px] outline-none focus:border-primary transition-colors placeholder:text-dark/25 font-medium text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-2">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="passwordField" required placeholder="••••••••"
                               class="w-full p-3 bg-white text-dark border-[1.5px] border-blueLt rounded-[10px] outline-none focus:border-primary transition-colors placeholder:text-dark/25 font-medium text-sm pr-10">
                            <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-primary transition-colors">
                                <img src="<?= BASEURL; ?>/public/assets/img/mata.svg" class="w-5 h-5 opacity-70">
                            </button>
                        </div>
                    </div>

                    <div class="pt-2 space-y-4">
                        <button type="submit" 
                                class="w-full py-3 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm tracking-wide transition-colors shadow-lg shadow-primary/10 active:scale-[0.99]">
                            Log In
                        </button>
                        
                        <a href="<?= BASEURL; ?>" class="text-xs font-bold text-gray-400 hover:text-primary transition-colors flex items-center justify-center gap-1.5 pt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Kembali ke Landing Page
                        </a>
                    </div>
                </form>
            </div>

            <div class="flex items-center justify-between text-[10px] text-gray-300 font-semibold tracking-wide border-t border-gray-50 pt-4">
                <p>Copyright © 2025 InvenTrack Pro.</p>
                <a href="#" class="hover:text-primary transition-colors">Privacy Policy</a>
            </div>

        </div>
        
    </div>

    <div class="hidden md:flex md:w-1/2 h-screen bg-white p-4 shrink-0">
        <div class="w-full h-full right-gradient-bg rounded-[32px] relative overflow-hidden flex items-center justify-center p-8 lg:p-12">
            
            <div class="w-full max-w-[360px] lg:max-w-[420px] text-center relative z-10 flex flex-col items-center">
                
                <h2 class="text-3xl lg:text-[38px] font-heading font-extrabold text-white mb-4 leading-tight tracking-tight">
                    Manage Inventory <br> with <span class="text-dark">Precision</span>
                </h2>
                <p class="text-dark/70 text-xs lg:text-sm font-medium mb-10 max-w-xs mx-auto leading-relaxed">
                    Optimalkan operasional gudang Anda dengan real-time. Solusi cerdas untuk efisiensi bisnis masa depan.
                </p>

                <div class="relative w-full px-2 mt-2">
                    <div class="absolute -left-8 top-1/2 w-24 lg:w-28 floating-effect z-20" style="--tw-rotate: 12deg;">
                        <img src="<?= BASEURL; ?>/public/assets/img/storage-shelf.webp" alt="Shelf Decoration">
                    </div>

                    <div class="bg-white/30 backdrop-blur-sm p-1.5 rounded-[24px] border border-white/20 shadow-2xl w-full">
                        <img src="<?= BASEURL; ?>/public/assets/img/dash.webp" alt="Dashboard Screen Preview" class="rounded-[18px] w-full shadow-lg">
                    </div>

                    <div class="absolute -right-6 top-1/4 w-24 lg:w-28 floating-effect z-20" style="--tw-rotate: -12deg; animation-delay: 1s;">
                        <img src="<?= BASEURL; ?>/public/assets/img/barcode-scanner.webp" alt="Scanner Decoration">
                    </div>
                </div>
            </div>

            <div class="absolute -top-20 -right-20 w-80 h-80 bg-white/5 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-black/5 rounded-full blur-2xl"></div>
            
        </div>
    </div>

    <script>
        // Fungsi untuk menyembunyikan/menampilkan password
        function togglePassword() {
            const pwd = document.getElementById('passwordField');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>
