<?php
// We still capture GET params for the initial input state
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$activeFilter = isset($_GET['filter']) ? $_GET['filter'] : 'ALL';
?>

<div class="animate-in fade-in duration-700 pb-20">
    
    <!-- Header -->
    <header class="px-6 md:px-10 py-8 border-b border-neutral-900 bg-black/50 backdrop-blur-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
             
             <!-- Search Bar -->
             <div class="w-full md:w-96 relative group">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-neutral-600 w-4 h-4 group-focus-within:text-white transition-colors"></i>
                    <input 
                        type="text" 
                        id="search-input"
                        value="<?php echo htmlspecialchars($searchTerm); ?>"
                        placeholder="SEARCH ARCHIVE..." 
                        class="w-full bg-neutral-900/50 border border-neutral-800 text-white text-[10px] tracking-[0.2em] font-medium py-3 pl-12 pr-4 rounded-md focus:outline-none focus:border-white/50 transition-all placeholder:text-neutral-700 uppercase"
                    />
                </div>
             </div>

             <!-- Status Indicators -->
             <div class="flex items-center gap-8">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-green-500 shadow-[0_0_10px_rgba(34,197,94,0.5)]"></div>
                    <span class="text-[9px] tracking-[0.2em] text-neutral-500 font-mono uppercase">System Online</span>
                </div>
                <div class="h-4 w-px bg-neutral-800"></div>
                <div class="flex items-center gap-2">
                    <i data-lucide="database" class="w-3 h-3 text-neutral-600"></i>
                    <span id="total-assets" class="text-[9px] tracking-[0.2em] text-neutral-500 font-mono uppercase">... ASSETS</span>
                </div>
             </div>
        </div>
    </header>

    <div class="px-6 md:px-10 mb-6 max-w-7xl mx-auto flex justify-between items-end border-b border-neutral-900 pb-8 mt-10">
        <div>
            <h2 class="text-[9px] tracking-[0.6em] text-neutral-700 uppercase mb-2 font-black">Classification</h2>
            <h3 class="text-4xl font-black tracking-tighter text-white uppercase">Archive Alpha</h3>
        </div>
        <div class="flex gap-4">
             <!-- Sort Dropdown -->
             <div class="relative group inline-block z-50">
                <button id="sort-btn" class="flex items-center gap-2 text-[9px] tracking-[0.4em] text-neutral-500 hover:text-white uppercase font-black px-6 py-3 border border-neutral-900 bg-neutral-950/50 rounded-md">
                    <span id="current-sort">NEWEST</span> <i data-lucide="arrow-up-down" class="w-3 h-3"></i>
                </button>
                <div class="absolute top-full right-0 w-40 bg-black border border-neutral-800 rounded-md shadow-xl hidden group-hover:block z-50">
                    <button onclick="setSort('newest')" class="w-full text-left px-4 py-3 text-[9px] tracking-[0.2em] text-neutral-500 hover:text-white hover:bg-neutral-900 uppercase block">NEWEST (Date)</button>
                    <button onclick="setSort('oldest')" class="w-full text-left px-4 py-3 text-[9px] tracking-[0.2em] text-neutral-500 hover:text-white hover:bg-neutral-900 uppercase block">OLDEST (Date)</button>
                    <button onclick="setSort('name_asc')" class="w-full text-left px-4 py-3 text-[9px] tracking-[0.2em] text-neutral-500 hover:text-white hover:bg-neutral-900 uppercase block">A-Z (Name)</button>
                    <button onclick="setSort('name_desc')" class="w-full text-left px-4 py-3 text-[9px] tracking-[0.2em] text-neutral-500 hover:text-white hover:bg-neutral-900 uppercase block">Z-A (Name)</button>
                </div>
             </div>

             <!-- Filter Dropdown -->
             <div class="relative group inline-block z-50">
                <button id="filter-btn" class="flex items-center gap-2 text-[9px] tracking-[0.4em] text-neutral-500 hover:text-white uppercase font-black px-6 py-3 border border-neutral-900 bg-neutral-950/50 rounded-md">
                    <span id="current-filter"><?php echo htmlspecialchars($activeFilter); ?></span> <i data-lucide="chevron-down" class="w-3 h-3"></i>
                </button>
                <!-- Invisible bridge to prevent losing hover -->
                <div class="absolute top-full left-0 w-full h-2 bg-transparent"></div>
                
                <div class="absolute top-[calc(100%+0.5rem)] right-0 w-48 bg-black border border-neutral-800 rounded-md shadow-xl hidden group-hover:block">
                    <?php 
                    $filters = ['ALL', 'STARRED', 'IMAGE', 'VIDEO', 'ABSTRACT', 'MINIMAL'];
                    foreach($filters as $f): 
                    ?>
                    <button 
                        onclick="setFilter('<?php echo $f; ?>')"
                        class="w-full text-left px-4 py-3 text-[9px] tracking-[0.2em] text-neutral-500 hover:text-white hover:bg-neutral-900 uppercase block"
                    >
                        <?php echo $f; ?>
                    </button>
                    <?php endforeach; ?>
                </div>
             </div>
        </div>
    </div>
    
    <!-- Gallery Grid (Changed from columns-X to Flex Columns for stability) -->
    <div id="gallery-container" class="max-w-[1920px] mx-auto p-6 md:p-10 min-h-[500px]">
        <!-- Four Columns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-start">
            <div id="col-1" class="space-y-4 min-w-0 w-full"></div>
            <div id="col-2" class="space-y-4 min-w-0 w-full"></div>
            <div id="col-3" class="space-y-4 min-w-0 w-full"></div>
            <div id="col-4" class="space-y-4 min-w-0 w-full"></div>
        </div>
    </div>
    
    <!-- Load More / Load All Triggers -->
    <div id="load-more-container" class="text-center py-10 hidden flex justify-center gap-4">
        <button id="load-more-btn" class="px-8 py-3 border border-neutral-800 text-neutral-500 hover:text-white hover:border-neutral-600 text-[9px] tracking-[0.3em] uppercase transition-all">
            Load More
        </button>
        <button id="load-all-btn" class="px-8 py-3 border border-neutral-800 text-neutral-500 hover:text-white hover:border-neutral-600 text-[9px] tracking-[0.3em] uppercase transition-all">
            Load All
        </button>
    </div>

</div>

<script>
    // State
    let currentPage = 1;
    let currentSearch = "<?php echo addslashes($searchTerm); ?>";
    let currentFilter = "<?php echo addslashes($activeFilter); ?>";
    let currentSort = 'newest';
    const isManageMode = <?php echo (isset($_GET['manage']) && $_GET['manage'] == 'true') ? 'true' : 'false'; ?>;
    const viewId = "<?php echo isset($_GET['view']) ? htmlspecialchars($_GET['view']) : ''; ?>";
    let isLoading = false;
    let hasMore = true;
    let isLoadAllActive = false;

    // Column References
    const cols = [
        document.getElementById('col-1'),
        document.getElementById('col-2'),
        document.getElementById('col-3'),
        document.getElementById('col-4')
    ];

    const loadMoreContainer = document.getElementById('load-more-container');
    const loadMoreBtn = document.getElementById('load-more-btn');
    const loadAllBtn = document.getElementById('load-all-btn');
    const totalAssetsEl = document.getElementById('total-assets');
    const searchInput = document.getElementById('search-input');
    const currentFilterLabel = document.getElementById('current-filter');
    const currentSortLabel = document.getElementById('current-sort');

    // Check for Deep Link on Load
    if (viewId) {
        loadDeepLinkedAsset(viewId);
    }

    async function loadDeepLinkedAsset(id) {
        try {
            const response = await fetch(`api/get_images.php?id=${id}`);
            if (response.ok) {
                const result = await response.json();
                const item = Array.isArray(result.data) ? result.data[0] : result.data;
                if (item) {
                    setTimeout(() => openModal(item), 500);
                    const url = new URL(window.location);
                    url.searchParams.delete('view');
                    window.history.replaceState({}, '', url);
                }
            }
        } catch (e) {
            console.error("Failed to load deep linked asset", e);
        }
    }

    // Skeleton HTML
    const skeletonHTML = `
        <div class="break-inside-avoid rounded-md overflow-hidden bg-neutral-900 h-64 w-full relative mb-4">
            <div class="absolute inset-0 skeleton-pulse"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6 space-y-2">
                <div class="h-3 w-24 bg-neutral-800 rounded skeleton-pulse"></div>
            </div>
        </div>`;

    // Fetch Function
    async function fetchImages(page, reset = false) {
        if (isLoading) return;
        isLoading = true;

        if (reset) {
            // Fill columns with skeletons
            cols.forEach(col => col.innerHTML = skeletonHTML + skeletonHTML);
            loadMoreContainer.classList.add('hidden');
            window.scrollTo(0, 0);
        } else {
             loadMoreBtn.innerHTML = '<span class="animate-pulse">LOADING...</span>';
        }

        try {
            const params = new URLSearchParams({
                page: page,
                limit: 12,
                q: currentSearch,
                filter: currentFilter,
                sort: currentSort
            });

            const response = await fetch(`api/get_images.php?${params.toString()}`);
            if (!response.ok) throw new Error('Network error');
            const result = await response.json();

            if (reset) {
                cols.forEach(col => col.innerHTML = '');
            }

            if (result.data.length === 0 && page === 1) {
                document.getElementById('gallery-container').innerHTML = `<div class="w-full py-20 text-center text-neutral-600 text-[10px] tracking-[0.3em] uppercase">No assets found.</div>`;
            } else {
                // Distribute items sequentially (1->Col1, 2->Col2, 3->Col3, 4->Col4...)
                // This ensures visual chronological order works better than "shortest column"
                result.data.forEach((item, index) => {
                    const el = createCard(item);
                    // Use modulo to rotate through columns 0, 1, 2, 3
                    const colIndex = index % 4;
                    cols[colIndex].appendChild(el);
                });
                lucide.createIcons(); 
            }

            // Update UI
            totalAssetsEl.innerText = `${result.meta.total} ASSETS`;
            hasMore = page < result.meta.total_pages;
            
            if (hasMore) {
                loadMoreContainer.classList.remove('hidden');
                loadMoreBtn.innerText = 'LOAD MORE';
                if(isLoadAllActive) {
                    loadAllBtn.innerText = 'STOP LOADING';
                    loadAllBtn.classList.add('text-red-500', 'border-red-900');
                } else {
                    loadAllBtn.innerText = 'LOAD ALL';
                    loadAllBtn.classList.remove('text-red-500', 'border-red-900');
                }
            } else {
                loadMoreContainer.classList.add('hidden');
                isLoadAllActive = false; 
            }
            
            isLoading = false;
            
            if (isLoadAllActive && hasMore) {
                currentPage++;
                setTimeout(() => fetchImages(currentPage, false), 100);
            }

        } catch (error) {
            console.error(error);
            isLoading = false;
            isLoadAllActive = false;
        }
    }

    // Card Creator
    function createCard(item) {
        const div = document.createElement('div');
        div.className = 'relative group cursor-pointer overflow-hidden bg-neutral-950 rounded-md';
        
        div.onclick = (e) => {
            if (!e.target.closest('button')) {
                openModal(item);
            }
        };

        let filterStyle = '';
        if (item.filters) {
            try {
                const f = JSON.parse(item.filters);
                filterStyle = `filter: brightness(${f.brightness}%) contrast(${f.contrast}%) saturate(${f.saturate}%);`;
            } catch(e) {}
        }

        div.innerHTML = `
            <img
            src="${item.thumbnail || item.url}" 
            alt="${item.title}"
            class="w-full h-auto object-cover transition-all duration-700 brightness-[0.9] saturate-[0.8] group-hover:brightness-110 group-hover:saturate-125"
            style="${filterStyle}"
            loading="lazy"
            />
            
            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-between p-6">
                <div class="flex justify-end">
                    ${isManageMode ? `
                    <button onclick="requestDelete(${item.id}, event)" class="bg-red-600/90 text-white p-2 rounded hover:bg-red-600 transition shadow-lg transform hover:scale-105 z-20">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>` : ''}
                    
                    ${item.type === 'video' && !isManageMode ? '<div class="text-white"><i data-lucide="play-circle" class="w-6 h-6"></i></div>' : ''}
                </div>

                <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <h3 class="text-white text-[10px] font-black tracking-[0.4em] uppercase mb-1 truncate">${item.title}</h3>
                    <p class="text-neutral-400 text-[8px] tracking-widest uppercase">${item.author}</p>
                </div>
            </div>

            <div class="absolute inset-0 pointer-events-none border border-white/0 group-hover:border-white/10 transition-all duration-500 rounded-md"></div>
        `;
        return div;
    }

    // --- Delete Logic ---
    let assetIdToDelete = null;
    const deleteModal = document.getElementById('delete-modal');

    function requestDelete(id, event) {
        event.stopPropagation();
        assetIdToDelete = id;
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        assetIdToDelete = null;
        deleteModal.classList.add('hidden');
    }

    async function confirmDelete() {
        if (!assetIdToDelete) return;
        const btn = document.getElementById('btn-confirm-delete');
        const originalText = btn.innerText;
        btn.innerText = "DELETING...";
        btn.disabled = true;

        try {
            const res = await fetch('api/delete_image.php', {
                method: 'POST',
                body: JSON.stringify({ id: assetIdToDelete })
            });
            const data = await res.json();
            
            if(data.success) {
                closeDeleteModal();
                fetchImages(currentPage, true);
            } else {
                alert('DELETE FAILED: ' + (data.error || 'Unknown error'));
            }
        } catch(e) {
            console.error(e);
            alert('SYSTEM ERROR');
        } finally {
            btn.innerText = originalText;
            btn.disabled = false;
        }
    }

    // Share logic removed from grid as requested
    function shareAsset(url, event) {
        // Deprecated for grid view
    }

    // Event Listeners
    function setFilter(filter) {
        currentFilter = filter;
        currentPage = 1;
        currentFilterLabel.innerText = filter;
        
        const url = new URL(window.location);
        url.searchParams.set('filter', filter);
        url.searchParams.set('page', 'library');
        window.history.pushState({}, '', url);

        fetchImages(1, true);
    }
    
    function setSort(sort) {
        currentSort = sort;
        currentPage = 1;
        currentSortLabel.innerText = sort.toUpperCase();
        fetchImages(1, true);
    }

    loadMoreBtn.addEventListener('click', () => {
        if (hasMore && !isLoading) {
            currentPage++;
            fetchImages(currentPage, false);
        }
    });

    loadAllBtn.addEventListener('click', () => {
        if (isLoadAllActive) {
            isLoadAllActive = false;
            loadAllBtn.innerText = 'STOPPING...';
        } else {
            if (hasMore && !isLoading) {
                isLoadAllActive = true;
                currentPage++;
                fetchImages(currentPage, false);
            }
        }
    });

    searchInput.addEventListener('input', (e) => {
        currentSearch = e.target.value;
        currentPage = 1;
        
        const url = new URL(window.location);
        if(currentSearch) url.searchParams.set('search', currentSearch);
        else url.searchParams.delete('search');
        window.history.pushState({}, '', url);

        fetchImages(1, true);
    });

    // Initial Load
    fetchImages(1, true);

</script>

<!-- Custom Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 z-[200] hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md p-6">
        <div class="bg-neutral-950 border border-neutral-800 rounded-lg p-8 text-center shadow-2xl relative overflow-hidden">
            <!-- Warning Stripe -->
            <div class="absolute top-0 left-0 w-full h-1 bg-red-600"></div>
            
            <i data-lucide="alert-triangle" class="w-12 h-12 text-red-600 mx-auto mb-6"></i>
            
            <h3 class="text-xl font-black text-white uppercase tracking-widest mb-2">Permanent Deletion</h3>
            <p class="text-neutral-500 text-xs tracking-wider mb-8">
                This asset will be erased from the server.<br>
                This action is irreversible.
            </p>
            
            <div class="flex gap-4 justify-center">
                <button onclick="closeDeleteModal()" class="px-6 py-3 border border-neutral-700 text-neutral-400 hover:text-white hover:border-white text-[10px] font-bold tracking-[0.2em] uppercase transition-colors rounded">
                    Cancel
                </button>
                <button id="btn-confirm-delete" onclick="confirmDelete()" class="px-6 py-3 bg-red-600 text-white hover:bg-red-700 text-[10px] font-bold tracking-[0.2em] uppercase transition-colors rounded shadow-lg shadow-red-900/20">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>