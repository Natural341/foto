<div class="max-w-4xl mx-auto px-6 py-12 animate-in slide-in-from-bottom-4 duration-700">
    <h1 class="text-3xl font-black tracking-tighter uppercase text-white mb-12 border-b border-neutral-800 pb-8">Core Configuration</h1>

    <div class="space-y-12">
        
        <!-- Section 1 -->
        <div>
            <h2 class="text-[10px] tracking-[0.4em] font-black uppercase text-neutral-500 mb-6">Visual Protocol</h2>
            <div class="bg-neutral-950 border border-neutral-900 rounded-lg divide-y divide-neutral-900">
                <div class="flex items-center justify-between p-6">
                    <div>
                        <h3 class="text-white text-[11px] font-bold tracking-[0.2em] uppercase">Dark Mode</h3>
                        <p class="text-neutral-600 text-[9px] tracking-widest mt-1">Force minimal luminance.</p>
                    </div>
                    <button class="w-12 h-6 bg-white rounded-full relative">
                        <div class="absolute right-1 top-1 w-4 h-4 bg-black rounded-full"></div>
                    </button>
                </div>
                <div class="flex items-center justify-between p-6">
                    <div>
                        <h3 class="text-white text-[11px] font-bold tracking-[0.2em] uppercase">Grid Density</h3>
                        <p class="text-neutral-600 text-[9px] tracking-widest mt-1">Adjust viewport saturation.</p>
                    </div>
                    <select class="bg-neutral-900 border border-neutral-800 text-white text-[9px] uppercase p-2 rounded">
                        <option>Standard</option>
                        <option>High</option>
                        <option>Compact</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2 -->
        <div>
            <h2 class="text-[10px] tracking-[0.4em] font-black uppercase text-neutral-500 mb-6">Network & API</h2>
            <div class="bg-neutral-950 border border-neutral-900 rounded-lg p-6 space-y-6">
                <div class="space-y-2">
                    <label class="text-[9px] uppercase tracking-[0.2em] text-neutral-400 font-bold">API Access Key</label>
                    <div class="flex gap-2">
                        <input type="password" value="sk_live_9283479283749283" disabled class="flex-1 bg-neutral-900 border border-neutral-800 text-neutral-500 text-xs font-mono p-3 rounded">
                        <button class="px-4 border border-neutral-800 text-white hover:bg-white hover:text-black transition-colors text-[9px] font-black uppercase tracking-widest">Regenerate</button>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                     <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                     <span class="text-[9px] tracking-[0.2em] uppercase text-neutral-500">Node Status: <span class="text-white">OPERATIONAL</span></span>
                </div>
            </div>
        </div>

        <!-- Section 3 -->
        <div>
            <h2 class="text-[10px] tracking-[0.4em] font-black uppercase text-neutral-500 mb-6">System</h2>
            <div class="flex flex-wrap gap-4">
                <button class="px-8 py-4 border border-red-900/50 text-red-500 hover:bg-red-900/10 transition-colors text-[9px] font-black uppercase tracking-[0.2em] rounded">
                    Purge Cache
                </button>
                <button id="btn-cleanup" onclick="cleanupDemoData()" class="px-8 py-4 bg-red-900/20 border border-red-600 text-red-500 hover:bg-red-600 hover:text-white transition-colors text-[9px] font-black uppercase tracking-[0.2em] rounded shadow-[0_0_15px_rgba(220,38,38,0.3)]">
                    FACTORY RESET (WIPE ALL)
                </button>
                <button class="px-8 py-4 border border-neutral-800 text-neutral-500 hover:text-white transition-colors text-[9px] font-black uppercase tracking-[0.2em] rounded">
                    Export Logs
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    async function cleanupDemoData() {
        if(!confirm('WARNING: FACTORY RESET.\n\nThis will delete ALL images and videos permanently from the server and database.\n\nAre you sure?')) return;
        
        const btn = document.getElementById('btn-cleanup');
        const originalText = btn.innerText;
        btn.innerText = "WIPING SYSTEM...";
        btn.disabled = true;

        try {
            const res = await fetch('api/cleanup.php');
            const data = await res.json();
            
            if(data.success) {
                alert('SYSTEM RESET COMPLETE: ' + data.message);
                window.location.reload();
            } else {
                alert('ERROR: ' + data.error);
            }
        } catch(e) {
            console.error(e);
            alert('CONNECTION ERROR');
        } finally {
            btn.innerText = originalText;
            btn.disabled = false;
        }
    }
</script>