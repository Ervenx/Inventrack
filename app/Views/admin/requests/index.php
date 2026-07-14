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

    <aside class="w-64 bg-white border-r border-blueLt/50 h-screen fixed left-0 top-0 p-6 flex flex-col shadow-sm z-50">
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
            <a href="<?= BASEURL; ?>/admin/requests" class="px-4 py-3 rounded-xl bg-primary text-white font-bold flex items-center gap-3 text-sm shadow-md shadow-primary/20">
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

    <main class="flex-1 ml-64 p-8 h-screen overflow-y-auto relative z-10">
        <header class="mb-8">
            <h1 class="text-3xl font-heading font-bold text-dark mb-1">Persetujuan Permintaan</h1>
            <p class="text-sm text-steel">Review, setujui, tolak, atau terima pengembalian barang dari staff.</p>
        </header>

        <div class="bg-white rounded-[16px] border border-blueLt/50 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f8fdff] text-primary text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-blueLt/50">Pemohon</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Barang</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Jenis & Qty</th>
                            <th class="p-4 font-bold border-b border-blueLt/50">Keperluan User</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Status</th>
                            <th class="p-4 font-bold border-b border-blueLt/50 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if (empty($data['transactions'])) : ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-steel font-medium">Belum ada request masuk dari user.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($data['transactions'] as $tx) : ?>
                            <tr class="border-b border-gray-50 hover:bg-[#f8fdff] transition">
                                <td class="p-4">
                                    <p class="font-bold text-dark"><?= $tx['user_name']; ?></p>
                                    <p class="text-[11px] text-steel font-mono"><?= $tx['request_date']; ?></p>
                                </td>
                                
                                <td class="p-4">
                                    <p class="font-semibold text-dark"><?= $tx['item_name']; ?></p>
                                    <p class="text-xs text-blueMd font-mono"><?= $tx['item_code']; ?></p>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded bg-gray-100 text-slate-700 uppercase">
                                        <?= ($tx['type'] == 'borrow') ? 'PINJAM' : 'AMBIL'; ?>
                                    </span>
                                    <p class="font-bold text-dark text-base mt-1"><?= $tx['quantity']; ?> <span class="text-xs font-normal text-steel">Unit</span></p>
                                </td>
                                
                                <td class="p-4 max-w-xs">
                                    <p class="text-slate-700 text-xs italic">"<?= $tx['notes_user']; ?>"</p>
                                    <?php if($tx['type'] == 'borrow') : ?>
                                        <p class="text-[11px] text-hotpink font-medium mt-1"> Batas Kembali: <b><?= $tx['due_date']; ?></b></p>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <?php if($tx['status'] == 'pending') : ?>
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-pink/20 text-hotpink">PENDING</span>
                                    <?php elseif($tx['status'] == 'approved') : ?>
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-primary/20 text-blueMd">APPROVED</span>
                                    <?php elseif($tx['status'] == 'rejected') : ?>
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-[#fc4696]/20 text-[#fc4696]">REJECTED</span>
                                    <?php elseif($tx['status'] == 'returned') : ?>
                                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-dark/10 text-blueMd">RETURNED</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="p-4 text-center">
                                    <?php if($tx['status'] == 'pending') : ?>
                                        <div class="flex flex-col xl:flex-row justify-center gap-2">
                                            <button onclick="openActionModal(<?= $tx['id']; ?>, 'approve')" class="bg-primary hover:bg-blueMd text-white font-bold text-xs px-3 py-1.5 rounded-lg transition uppercase tracking-wider">Approve</button>
                                            <button onclick="openActionModal(<?= $tx['id']; ?>, 'reject')" class="bg-[#fc4696] hover:bg-[#fc0b70] text-white font-bold text-xs px-3 py-1.5 rounded-lg transition uppercase tracking-wider">Reject</button>
                                        </div>
                                    <?php elseif($tx['status'] == 'approved' && $tx['type'] == 'borrow') : ?>
                                        <a href="<?= BASEURL; ?>/admin/processReturn/<?= $tx['id']; ?>" onclick="return confirm('Apakah barang ini sudah dikembalikan secara fisik? Stok akan dikembalikan ke sistem.')" class="inline-block bg-primary hover:bg-blueMd-600 text-white font-bold text-[10px] px-3 py-1.5 rounded-lg transition uppercase tracking-wider shadow-sm">
                                            Terima Kembali
                                        </a>
                                    <?php else : ?>
                                        <p class="text-[11px] text-steel">Selesai diproses<br>Oleh Admin</p>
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

    <div id="modalAction" class="fixed inset-0 bg-dark/40 backdrop-blur-sm hidden flex justify-center items-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-[20px] p-6 shadow-2xl relative">
            <h2 class="text-xl font-heading font-bold text-dark mb-2">Konfirmasi Tindakan</h2>
            <p id="action_sub_title" class="text-sm text-steel mb-4"></p>
            <button onclick="document.getElementById('modalAction').classList.add('hidden')" class="absolute top-6 right-6 text-steel hover:text-[#fc4696]">✖</button>
            
            <form action="" method="POST" id="formAction" class="space-y-4">
                <input type="hidden" name="id" id="action_id">
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-primary mb-1">Catatan Admin (Alasan/Keterangan)</label>
                    <textarea name="notes_admin" rows="3" required placeholder="Contoh: Barang disetujui silakan ambil di rak B..." class="w-full p-2.5 bg-[#f8fdff] border border-blueLt rounded-[10px] outline-none focus:border-primary text-sm"></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-2 border-t border-blueLt/50">
                    <button type="button" onclick="document.getElementById('modalAction').classList.add('hidden')" class="px-4 py-2 text-sm font-bold text-steel hover:text-dark transition">Batal</button>
                    <button type="submit" id="btn_submit_action" class="px-5 py-2 text-white rounded-[10px] font-bold text-sm shadow-lg">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openActionModal(id, actionType) {
            document.getElementById('action_id').value = id;
            const form = document.getElementById('formAction');
            const submitBtn = document.getElementById('btn_submit_action');
            const subTitle = document.getElementById('action_sub_title');

            if (actionType === 'approve') {
                form.action = "<?= BASEURL; ?>/admin/processApprove";
                subTitle.innerText = "Apakah Anda yakin ingin menyetujui request ini? Stok barang akan otomatis terpotong.";
                submitBtn.innerText = "Ya, Approve Request";
                submitBtn.className = "px-5 py-2 bg-primary hover:bg-blueMd text-white rounded-[10px] font-bold text-sm shadow-lg shadow-primary/20";
            } else {
                form.action = "<?= BASEURL; ?>/admin/processReject";
                subTitle.innerText = "Apakah Anda yakin ingin menolak request ini? Berikan alasan penolakan pada kolom catatan.";
                submitBtn.innerText = "Ya, Reject Request";
                submitBtn.className = "px-5 py-2 bg-[#fc4696] hover:bg-[#fc0b70] text-white rounded-[10px] font-bold text-sm shadow-lg shadow-[#fc4696]/20";
            }

            document.getElementById('modalAction').classList.remove('hidden');
        }
    </script>

</body>
</html>