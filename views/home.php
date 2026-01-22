<div class="relative h-screen w-full flex flex-col items-center justify-between overflow-hidden aura-gradient px-12 lg:px-24 py-16 text-center">
      
      <!-- 01. NAVIGATION STATUS (TOP) -->
      <div class="w-full flex justify-between items-start animate-fade-in stagger-1">
        <div class="flex flex-col text-left">
          <span class="text-[10px] tracking-[0.6em] font-black uppercase text-white">Aura Archive</span>
          <span class="text-[8px] tracking-[0.3em] font-mono text-neutral-800 uppercase mt-1">Status // 0x9212_Verified</span>
        </div>
        
        <div class="hidden lg:flex items-center gap-16 text-neutral-800">
           <div class="flex flex-col items-end">
             <span class="text-[8px] tracking-[0.4em] uppercase font-black text-neutral-700">Sync Status</span>
             <span class="text-[9px] tracking-[0.2em] font-mono text-white mt-1">CONNECTED / 100%</span>
           </div>
           <div class="h-8 w-px bg-neutral-900"></div>
           <div class="flex flex-col items-end">
             <span class="text-[8px] tracking-[0.4em] uppercase font-black text-neutral-700">Latency</span>
             <span class="text-[9px] tracking-[0.2em] font-mono text-white mt-1">12MS GLOBAL</span>
           </div>
        </div>
      </div>

      <!-- 02. MAIN CONTENT (CENTERED & SPACIOUS) -->
      <div class="flex-1 flex flex-col items-center justify-center max-w-4xl w-full">
        <div class="space-y-12 mb-20">
          <div class="flex items-center justify-center gap-6 animate-fade-in stagger-2 opacity-50">
            <div class="h-[1px] w-8 bg-white"></div>
            <span class="text-[11px] tracking-[1.2em] text-white uppercase font-black">Archive Protocol</span>
            <div class="h-[1px] w-8 bg-white"></div>
          </div>

          <h1 class="text-[10vw] lg:text-[140px] font-black tracking-tighter leading-[0.85] uppercase animate-fade-in stagger-3">
            <span class="block text-white">BEYOND</span>
            <span class="block text-outline">ARCHIVE<span class="text-white">.</span></span>
          </h1>
          
          <div class="max-w-xl mx-auto animate-fade-in stagger-4">
            <p class="text-neutral-600 text-[11px] tracking-[0.3em] uppercase leading-relaxed italic border-x border-neutral-900 px-10">
              A sovereign sanctuary for high-fidelity visual persistence. 
              <br />
              Preserving the resonance of moments in a vault of silence.
            </p>
          </div>
        </div>

        <div class="flex flex-col items-center gap-12 animate-fade-in stagger-4">
          <a href="?page=library" 
            class="group relative flex items-center gap-16 px-16 py-8 border border-white text-white text-[10px] font-black tracking-[0.8em] uppercase transition-all hover:bg-white hover:text-black rounded-md"
          >
            Access Library
            <i data-lucide="arrow-right" class="w-[18px] h-[18px]"></i>
          </a>
          
          <div class="flex items-center gap-12">
            <button class="flex items-center gap-3 text-neutral-800 hover:text-white transition-colors">
                <i data-lucide="terminal" class="w-3 h-3"></i>
                <span class="text-[9px] tracking-[0.4em] uppercase font-black">Shell</span>
            </button>
            <button class="flex items-center gap-3 text-neutral-800 hover:text-white transition-colors">
                <i data-lucide="globe" class="w-3 h-3"></i>
                <span class="text-[9px] tracking-[0.4em] uppercase font-black">Network</span>
            </button>
            <button class="flex items-center gap-3 text-neutral-800 hover:text-white transition-colors">
                <i data-lucide="shield" class="w-3 h-3"></i>
                <span class="text-[9px] tracking-[0.4em] uppercase font-black">Security</span>
            </button>
          </div>
        </div>
      </div>

      <!-- 03. FOOTER TELEMETRY (BOTTOM) -->
      <div class="w-full flex flex-col md:flex-row justify-between items-end gap-10 animate-fade-in stagger-4 pt-10 border-t border-neutral-950/50">
        <div class="flex gap-20">
          <div class="flex flex-col gap-3">
            <span class="text-[8px] tracking-[0.5em] text-neutral-800 uppercase font-black">Telemetry</span>
            <div class="flex items-end gap-1.5 h-6">
                <!-- Using inline styles for PHP random bars -->
                <?php for($i=0; $i<20; $i++): 
                    $h = 20 + rand(0, 80);
                ?>
                <div class="w-0.5 bg-neutral-900" style="height: <?php echo $h; ?>%"></div>
                <?php endfor; ?>
            </div>
          </div>
          <div class="hidden md:flex flex-col gap-3">
            <span class="text-[8px] tracking-[0.5em] text-neutral-800 uppercase font-black">Node Integrity</span>
            <div class="flex items-center gap-1.5">
               <?php for($i=0; $i<5; $i++): ?>
                 <div class="w-1.5 h-1.5 rounded-full <?php echo $i < 4 ? 'bg-white' : 'bg-neutral-900'; ?>"></div>
               <?php endfor; ?>
            </div>
          </div>
        </div>

        <div class="text-right">
          <span class="text-[10px] tracking-[0.8em] text-white font-black uppercase block">Est. MMXXIV</span>
          <span class="text-[8px] tracking-[0.3em] text-neutral-700 font-mono mt-1 uppercase">ARCHIVE_ALPHA_v2.5.0</span>
        </div>
      </div>

      <!-- BACKGROUND ACCENTS -->
      <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-10">
         <div class="absolute top-1/2 left-[5%] w-[1px] h-40 bg-white"></div>
         <div class="absolute top-1/2 right-[5%] w-[1px] h-40 bg-white"></div>
      </div>
</div>