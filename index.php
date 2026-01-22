<?php
session_start();

// Password Protection
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === '29052025') {
            $_SESSION['authenticated'] = true;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = "ACCESS DENIED";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Archive // Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>body { background-color: #000; color: #fff; font-family: 'Inter', sans-serif; }</style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-sm p-8 space-y-8">
        <div class="text-center">
            <h1 class="text-[12px] tracking-[1em] font-black uppercase mb-2">Aura Archive</h1>
            <p class="text-[8px] tracking-[0.4em] text-neutral-500 uppercase font-mono">Restricted Access</p>
        </div>
        <form method="POST" class="space-y-6">
            <div class="space-y-2">
                <input type="password" name="password" placeholder="ENTER ACCESS CODE" 
                    class="w-full bg-neutral-900 border border-neutral-800 text-white text-[10px] tracking-[0.2em] font-bold py-4 px-4 text-center focus:outline-none focus:border-white/50 transition-colors uppercase placeholder:text-neutral-700" autofocus required>
                <?php if (isset($error)): ?>
                    <p class="text-red-500 text-[8px] tracking-[0.2em] text-center font-bold animate-pulse"><?php echo $error; ?></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="w-full bg-white text-black text-[10px] font-black tracking-[0.3em] uppercase py-4 hover:bg-neutral-200 transition-colors">
                Enter
            </button>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$valid_pages = ['home', 'library', 'upload', 'collections', 'settings'];

if (!in_array($page, $valid_pages)) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Archive</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    borderRadius: {
                        'aura': '0.5rem', // Assuming default, can adjust
                    },
                    colors: {
                        neutral: {
                            850: '#1f1f1f',
                            950: '#0a0a0a',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.7s ease-out forwards',
                        'spin': 'spin 1s linear infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .stagger-1 { animation-delay: 100ms; }
            .stagger-2 { animation-delay: 200ms; }
            .stagger-3 { animation-delay: 300ms; }
            .stagger-4 { animation-delay: 400ms; }
            
            .text-outline {
                -webkit-text-stroke: 1px rgba(255, 255, 255, 0.3);
                color: transparent;
            }
            
            .aura-gradient {
                background: radial-gradient(circle at 50% 0%, rgba(30, 30, 30, 1) 0%, rgba(0, 0, 0, 1) 70%);
            }
            
            .skeleton-pulse {
                @apply bg-neutral-900 animate-pulse;
            }
        }
        
        body {
            @apply bg-black text-white selection:bg-white selection:text-black;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="min-h-screen flex overflow-x-hidden">

    <!-- Sidebar -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 ml-20 md:ml-24 flex flex-col relative min-h-screen overflow-y-visible">
        
        <div class="flex-1 w-full <?php echo $page === 'home' ? 'h-screen overflow-hidden' : 'pt-10 max-w-[1600px] mx-auto min-h-screen w-full'; ?>">
            <?php 
                if (file_exists("views/$page.php")) {
                    include "views/$page.php";
                } else {
                    echo "<div class='p-10 text-center text-neutral-500'>View not found.</div>";
                }
            ?>
        </div>

        <?php if ($page !== 'home'): ?>
        <footer class="p-12 border-t border-neutral-900 mt-20 flex flex-col md:flex-row justify-between items-center gap-10">
            <div class="flex flex-col gap-2">
               <div class="text-[12px] tracking-[1em] font-black text-white uppercase">Aura Archive</div>
               <div class="text-[8px] tracking-[0.4em] text-neutral-800 uppercase font-mono">Registry: 0x9212 // Verified Sanctuary</div>
            </div>
            <div class="flex flex-col items-end opacity-20">
               <span class="text-[7px] tracking-[0.5em] text-neutral-500 uppercase">Version</span>
               <span class="text-[9px] tracking-[0.2em] text-neutral-400 uppercase font-mono">Alpha-2.5.0</span>
            </div>
        </footer>
        <?php endif; ?>

    </main>

    <!-- Modal Container (Hidden by default) -->
    <div id="media-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-md" onclick="closeModal()"></div>
        <button onclick="closeModal()" class="absolute top-6 right-6 text-white/50 hover:text-white z-[110]">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>
        <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
            <div class="relative max-w-5xl w-full max-h-[90vh] flex flex-col md:flex-row gap-8 pointer-events-auto" onclick="event.stopPropagation()">
                 <div class="flex-1 flex flex-col items-center justify-center bg-neutral-900/20 rounded-lg overflow-hidden relative group/frame">
                    <img id="modal-img" src="" alt="" class="max-w-full max-h-[80vh] object-contain shadow-2xl hidden transition-all duration-300">
                    <video id="modal-video" controls class="max-w-full max-h-[80vh] shadow-2xl hidden w-full"></video>
                    
                    <!-- Edit Controls Overlay -->
                    <div id="edit-controls" class="absolute bottom-6 left-1/2 -translate-x-1/2 bg-black/80 backdrop-blur-md border border-neutral-800 p-4 rounded-lg flex items-center gap-4 hidden z-20">
                         <div class="space-y-1">
                            <label class="text-[8px] uppercase tracking-widest text-neutral-500 block">Brightness</label>
                            <input type="range" id="filter-brightness" min="50" max="150" value="100" class="w-24 h-1 bg-neutral-700 rounded-lg appearance-none cursor-pointer">
                         </div>
                         <div class="space-y-1">
                            <label class="text-[8px] uppercase tracking-widest text-neutral-500 block">Contrast</label>
                            <input type="range" id="filter-contrast" min="50" max="150" value="100" class="w-24 h-1 bg-neutral-700 rounded-lg appearance-none cursor-pointer">
                         </div>
                         <div class="space-y-1">
                            <label class="text-[8px] uppercase tracking-widest text-neutral-500 block">Saturation</label>
                            <input type="range" id="filter-saturate" min="0" max="200" value="100" class="w-24 h-1 bg-neutral-700 rounded-lg appearance-none cursor-pointer">
                         </div>
                         <button id="btn-save-edit" class="ml-4 p-2 bg-white text-black rounded hover:bg-neutral-200">
                            <i data-lucide="check" class="w-4 h-4"></i>
                         </button>
                    </div>

                 </div>
                 <div class="w-full md:w-80 flex flex-col justify-end pb-4">
                    <div class="flex justify-between items-start mb-2">
                        <h2 id="modal-title" class="text-2xl font-black uppercase tracking-widest text-white"></h2>
                        <button id="btn-star" class="text-neutral-600 hover:text-yellow-500 transition-colors p-1">
                            <i data-lucide="star" class="w-6 h-6 fill-current"></i>
                        </button>
                    </div>
                    <p id="modal-author" class="text-neutral-500 text-xs tracking-[0.3em] uppercase mb-4"></p>
                    <p id="modal-note" class="text-neutral-400 text-[10px] italic leading-relaxed mb-8 border-l border-neutral-800 pl-4"></p>
                    
                    <div class="space-y-6 border-t border-neutral-800 pt-6">
                        <div>
                            <span class="text-[8px] tracking-[0.3em] uppercase text-neutral-600 block mb-2">Context</span>
                            <p id="modal-context-display" class="text-neutral-400 text-xs leading-relaxed font-mono">
                                <!-- Populated by JS -->
                            </p>
                        </div>
                        <div class="flex gap-2">
                             <button id="btn-download" class="flex-1 py-3 border border-white/20 text-white text-[9px] font-black tracking-[0.3em] uppercase hover:bg-white hover:text-black transition-colors">
                                Download
                             </button>
                             <button id="btn-share" class="px-4 border border-white/20 text-white hover:bg-white hover:text-black transition-colors relative group">
                                <i data-lucide="share-2" class="w-4 h-4"></i>
                                <div class="absolute bottom-full right-0 mb-2 hidden group-hover:block whitespace-nowrap bg-white text-black text-[9px] font-bold py-1 px-2 rounded">COPY LINK</div>
                             </button>
                        </div>
                        <button id="btn-edit-toggle" class="w-full py-2 text-neutral-500 hover:text-white text-[9px] tracking-[0.3em] uppercase transition-colors">
                            <i data-lucide="sliders-horizontal" class="w-3 h-3 inline-block mr-2"></i> Adjust Visuals
                        </button>
                    </div>
                 </div>
                 </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
        
        let currentItem = null;
        let currentFilters = { brightness: 100, contrast: 100, saturate: 100 };

        function openModal(item) {
            currentItem = item;
            const modal = document.getElementById('media-modal');
            const img = document.getElementById('modal-img');
            const video = document.getElementById('modal-video');
            const title = document.getElementById('modal-title');
            const author = document.getElementById('modal-author');
            const note = document.getElementById('modal-note');
            const starBtn = document.getElementById('btn-star');

            title.textContent = item.title;
            author.textContent = item.author;
            note.textContent = item.note || "";
            
            // Star State
            updateStarUI(item.rating > 0);
            
            // Apply saved filters
            currentFilters = item.filters ? JSON.parse(item.filters) : { brightness: 100, contrast: 100, saturate: 100 };
            applyFilters(currentFilters);
            updateRangeInputs(currentFilters);

            // Populate Context Area
            const contextDisplay = document.getElementById('modal-context-display');
            contextDisplay.textContent = item.note ? item.note : "No additional context data available for this asset.";

            // Reset Edit Mode
            document.getElementById('edit-controls').classList.add('hidden');

            if (item.type === 'video') {
                img.classList.add('hidden');
                video.classList.remove('hidden');
                video.src = item.url;
                video.poster = item.thumbnail;
                video.play();
            } else {
                video.classList.add('hidden');
                video.pause();
                img.classList.remove('hidden');
                img.src = item.url;
            }

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        // --- Star Logic ---
        function updateStarUI(isStarred) {
            const starBtn = document.getElementById('btn-star');
            if (isStarred) {
                starBtn.classList.remove('text-neutral-600');
                starBtn.classList.add('text-yellow-500');
            } else {
                starBtn.classList.add('text-neutral-600');
                starBtn.classList.remove('text-yellow-500');
            }
        }

        document.getElementById('btn-star').onclick = async () => {
            if(!currentItem) return;
            const newRating = currentItem.rating > 0 ? 0 : 1; // Toggle
            currentItem.rating = newRating;
            updateStarUI(newRating > 0);
            
            await fetch('api/update_image.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ id: currentItem.id, rating: newRating })
            });
            
            // Refresh grid if needed, or let user refresh. 
            // Ideally we'd emit an event to update the specific card in grid.
        };

        // --- Edit Logic ---
        function applyFilters(f) {
            const filterString = `brightness(${f.brightness}%) contrast(${f.contrast}%) saturate(${f.saturate}%)`;
            document.getElementById('modal-img').style.filter = filterString;
            document.getElementById('modal-video').style.filter = filterString;
        }
        
        function updateRangeInputs(f) {
            document.getElementById('filter-brightness').value = f.brightness;
            document.getElementById('filter-contrast').value = f.contrast;
            document.getElementById('filter-saturate').value = f.saturate;
        }

        document.getElementById('btn-edit-toggle').onclick = () => {
            const controls = document.getElementById('edit-controls');
            controls.classList.toggle('hidden');
        };

        ['brightness', 'contrast', 'saturate'].forEach(type => {
            document.getElementById(`filter-${type}`).addEventListener('input', (e) => {
                currentFilters[type] = e.target.value;
                applyFilters(currentFilters);
            });
        });

        document.getElementById('btn-save-edit').onclick = async () => {
            if(!currentItem) return;
            currentItem.filters = JSON.stringify(currentFilters);
            
            await fetch('api/update_image.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ id: currentItem.id, filters: currentItem.filters })
            });
            
            document.getElementById('edit-controls').classList.add('hidden');
            // Show simple toast
            const btn = document.getElementById('btn-save-edit');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = 'Saved';
            setTimeout(() => btn.innerHTML = originalHTML, 1000);
        };

        // --- Download & Share Logic ---
        const btnDownload = document.getElementById('btn-download');
        const btnShare = document.getElementById('btn-share');

        btnDownload.onclick = async () => {
            if(!currentItem) return;
            
            // Initial UI State
            const originalText = btnDownload.innerText;
            btnDownload.disabled = true;
            btnDownload.innerHTML = `
                <div class="flex items-center gap-2">
                    <svg class="animate-spin h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span id="dl-percent">0%</span>
                </div>
            `;

            try {
                const response = await fetch(currentItem.url);
                if (!response.ok) throw new Error('Download failed');

                const contentLength = response.headers.get('Content-Length');
                if (!contentLength) {
                    // Fallback if no content length
                    const blob = await response.blob();
                    triggerDownload(blob, currentItem);
                    return;
                }

                const total = parseInt(contentLength, 10);
                let loaded = 0;

                const reader = response.body.getReader();
                const chunks = [];

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;

                    chunks.push(value);
                    loaded += value.length;
                    
                    // Update Percentage
                    const percent = Math.round((loaded / total) * 100);
                    const percentEl = document.getElementById('dl-percent');
                    if(percentEl) percentEl.innerText = `${percent}%`;
                }

                const blob = new Blob(chunks);
                triggerDownload(blob, currentItem);

            } catch (error) {
                console.error(error);
                btnDownload.innerText = 'ERROR';
            } finally {
                // Reset after short delay
                setTimeout(() => {
                    btnDownload.innerText = originalText;
                    btnDownload.disabled = false;
                }, 2000);
            }
        };

        function triggerDownload(blob, item) {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            // Get extension from url or type
            const ext = item.url.split('.').pop();
            a.download = `${item.title.replace(/[^a-z0-9]/gi, '_').toLowerCase()}.${ext}`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        }

        btnShare.onclick = () => {
             if(!currentItem) return;
             // Create a deep link to the specific asset ID
             // Example: http://localhost/php_photo/?page=library&view=15
             const baseUrl = window.location.origin + window.location.pathname;
             const deepLink = `${baseUrl}?page=library&view=${currentItem.id}`;
             
             // Visual Feedback
             const icon = btnShare.querySelector('svg'); // Lucide icon is an svg
             const originalIcon = btnShare.innerHTML;
             
             // Show Loading Cycle for a split second (simulation)
             btnShare.innerHTML = `
                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
             `;

             setTimeout(() => {
                 navigator.clipboard.writeText(deepLink).then(() => {
                    btnShare.innerHTML = '<i data-lucide="check" class="w-4 h-4 text-green-400"></i>';
                    lucide.createIcons();
                    setTimeout(() => {
                        btnShare.innerHTML = originalIcon;
                        lucide.createIcons();
                    }, 2000);
                 });
             }, 500); 
        };


        function closeModal() {
            const modal = document.getElementById('media-modal');
            const video = document.getElementById('modal-video');
            
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            
            // Stop video
            video.pause();
            video.src = "";
        }

        // Close on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>