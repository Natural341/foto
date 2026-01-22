<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<aside class="fixed left-0 top-0 h-screen w-20 md:w-24 bg-black border-r border-neutral-900 flex flex-col items-center py-10 z-50">
    <div class="flex-1 flex flex-col items-center w-full">
        <!-- Minimalist Premium Logo -->
        <a href="?page=home" class="mb-16 cursor-pointer group flex flex-col items-center">
            <div class="w-10 h-10 flex items-center justify-center border-2 border-white rounded-md transition-colors duration-500 group-hover:bg-white">
                <span class="text-white group-hover:text-black text-xl font-black tracking-tighter transition-colors">S</span>
            </div>
        </a>

        <!-- Navigation -->
        <nav class="flex flex-col gap-6">
            <?php
            $navItems = [
                ['id' => 'home', 'icon' => 'home', 'label' => 'VESTIBULE'],
                ['id' => 'library', 'icon' => 'image', 'label' => 'VAULT'],
                ['id' => 'collections', 'icon' => 'layout', 'label' => 'EXHIBIT'],
                ['id' => 'settings', 'icon' => 'settings', 'label' => 'CORE'],
            ];

            // Check if we are in manage mode to highlight it or toggle it
            $isManageMode = isset($_GET['manage']) && $_GET['manage'] == 'true';
            
            foreach ($navItems as $item) {
                $isActive = $page === $item['id'] && !$isManageMode;
                $activeClass = $isActive ? 'bg-white text-black' : 'text-neutral-600 hover:text-white';
                $iconWeight = $isActive ? '3' : '1.5';
                
                echo '
                <a href="?page=' . $item['id'] . '" class="group relative flex items-center justify-center transition-all duration-300">
                    <div class="p-4 transition-all duration-500 rounded-md ' . $activeClass . '">
                        <i data-lucide="' . $item['icon'] . '" stroke-width="' . $iconWeight . '" class="w-[18px] h-[18px]"></i>
                    </div>
                    
                    <!-- Tooltip -->
                    <div class="absolute left-full ml-4 pointer-events-none opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-[-10px] group-hover:translate-x-0 z-50">
                        <div class="bg-white text-black py-2 px-4 shadow-2xl rounded-md border border-neutral-200">
                            <p class="text-[9px] tracking-[0.3em] font-black uppercase whitespace-nowrap">' . $item['label'] . '</p>
                        </div>
                    </div>
                </a>
                ';
            }
            ?>
            
            <!-- Manage / Delete Mode Toggle -->
            <a href="?page=library&manage=<?php echo $isManageMode ? 'false' : 'true'; ?>" class="group relative flex items-center justify-center transition-all duration-300">
                <div class="p-4 transition-all duration-500 rounded-md <?php echo $isManageMode ? 'bg-red-600 text-white' : 'text-neutral-600 hover:text-red-500'; ?>">
                    <i data-lucide="trash-2" stroke-width="<?php echo $isManageMode ? '3' : '1.5'; ?>" class="w-[18px] h-[18px]"></i>
                </div>
                 <!-- Tooltip -->
                 <div class="absolute left-full ml-4 pointer-events-none opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-[-10px] group-hover:translate-x-0 z-50">
                    <div class="bg-white text-black py-2 px-4 shadow-2xl rounded-md border border-neutral-200">
                        <p class="text-[9px] tracking-[0.3em] font-black uppercase whitespace-nowrap"><?php echo $isManageMode ? 'EXIT MGR' : 'MANAGE'; ?></p>
                    </div>
                </div>
            </a>
            
            <div class="h-px w-4 bg-neutral-900 mx-auto my-4"></div>
            
            <a href="?page=upload" class="p-4 transition-all duration-300 rounded-md <?php echo $page === 'upload' ? 'bg-white text-black' : 'text-neutral-600 hover:text-white border border-transparent hover:border-neutral-800'; ?>">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
            </a>
        </nav>
    </div>

    <div class="flex flex-col gap-8 items-center pb-4">
        <button class="text-neutral-800 hover:text-white transition-colors duration-300">
            <i data-lucide="log-out" class="w-4 h-4"></i>
        </button>
    </div>
</aside>