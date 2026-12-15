<?php
// Lonceng notifikasi. Butuh $data['notifs'] dan $data['unread_count'] dari Controller::notifData().
$colors = ['success' => 'text-primary', 'danger' => 'text-[#fc4696]', 'warning' => 'text-[#fc4696]'];
?>
            <div class="relative z-50">
                <button id="notifButton" class="relative p-3 bg-white border border-blueLt/50 rounded-xl text-steel hover:text-primary hover:shadow-md transition">
                    <i class="fa-solid fa-bell text-xl"></i>
                    <?php if($data['unread_count'] > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-hotpink text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-[#f8fdff] shadow-sm">
                            <?= $data['unread_count']; ?>
                        </span>
                    <?php endif; ?>
                </button>

                <div id="notifDropdown" class="hidden absolute right-0 mt-3 w-80 bg-white rounded-[16px] shadow-2xl border border-blueLt/50 overflow-hidden transform transition-all text-left">
                    <div class="p-4 border-b border-blueLt/50 flex justify-between items-center bg-[#f8fdff]">
                        <h3 class="font-heading font-bold text-dark text-sm m-0">Notifikasi</h3>
                        <?php if($data['unread_count'] > 0): ?>
                            <a href="<?= BASEURL . '/' . $_SESSION['role']; ?>/markNotifRead" class="text-[10px] font-bold text-primary hover:text-blueMd transition">Tandai Dibaca ✔</a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="max-h-80 overflow-y-auto">
                        <?php if(empty($data['notifs'])): ?>
                            <p class="p-6 text-center text-xs text-steel font-medium">Belum ada notifikasi baru.</p>
                        <?php else: ?>
                            <?php foreach($data['notifs'] as $notif): ?>
                                <div class="p-4 border-b border-gray-50 hover:bg-[#f8fdff] transition <?= $notif['is_read'] == 0 ? 'bg-blueLt/10' : 'opacity-70' ?>">
                                    <h4 class="text-xs font-bold <?= $colors[$notif['type']] ?? 'text-blueMd'; ?> mb-1"><?= $notif['title']; ?></h4>
                                    <p class="text-[11px] text-dark leading-relaxed m-0"><?= $notif['message']; ?></p>
                                    <p class="text-[9px] text-steel mt-2 font-mono m-0"><?= date('d M Y, H:i', strtotime($notif['created_at'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <script>
                    // Klik lonceng membuka/menutup dropdown, klik di luar menutupnya
                    window.addEventListener('click', function(e) {
                        const dropdown = document.getElementById('notifDropdown');
                        if (document.getElementById('notifButton').contains(e.target)) {
                            dropdown.classList.toggle('hidden');
                        } else if (!dropdown.contains(e.target)) {
                            dropdown.classList.add('hidden');
                        }
                    });
                </script>
            </div>
