<?php
// DB bağlantısını sağla
require_once 'includes/db.php';

// Rastgele 4 resim çek
try {
    $stmt = $pdo->query("SELECT * FROM images ORDER BY RAND() LIMIT 4");
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Hata durumunda boş dizi döndür
    $images = [];
}
?>
<div class="max-w-[1600px] mx-auto px-6 md:px-12 py-12 animate-in fade-in duration-700">
    
    <header class="flex flex-col md:flex-row justify-between items-end mb-20 border-b border-neutral-900 pb-10">
        <div class="space-y-4">
            <h1 class="text-4xl md:text-6xl font-black tracking-tighter uppercase text-white">Exhibitions</h1>
            <p class="text-[10px] tracking-[0.4em] uppercase text-neutral-500 max-w-lg leading-loose">
                Curated assemblies of visual data. <br>Thematic explorations of the digital void.
            </p>
        </div>
        <div class="flex gap-8 mt-8 md:mt-0">
            <div class="text-right">
                <span class="block text-[8px] tracking-[0.3em] uppercase text-neutral-600">Active Series</span>
                <span class="block text-2xl font-mono text-white">04</span>
            </div>
            <div class="text-right">
                <span class="block text-[8px] tracking-[0.3em] uppercase text-neutral-600">Archived</span>
                <span class="block text-2xl font-mono text-neutral-700">82</span>
            </div>
        </div>
    </header>

    <!-- Collections Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        
        <?php if (count($images) > 0): ?>
            <?php foreach ($images as $index => $img): 
                $seriesNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                // Eğer başlık yoksa varsayılan bir şeyler yaz
                $title = !empty($img['title']) ? $img['title'] : 'Untitled Artifact';
                $desc = !empty($img['note']) ? $img['note'] : 'No data available for this sector.';
                // Resim yolu düzeltme (gerekirse)
                $imageUrl = $img['url']; 
            ?>
            <a href="?page=library&view=<?php echo $img['id']; ?>" class="group relative block h-[500px] bg-neutral-950 border border-neutral-900 overflow-hidden rounded-lg">
                <?php if($img['type'] === 'video'): ?>
                     <video src="<?php echo htmlspecialchars($imageUrl); ?>" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 transition-all duration-700 scale-100 group-hover:scale-105 saturate-0 group-hover:saturate-100" muted loop onmouseover="this.play()" onmouseout="this.pause()"></video>
                <?php else: ?>
                     <img src="<?php echo htmlspecialchars($imageUrl); ?>" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 transition-all duration-700 scale-100 group-hover:scale-105 saturate-0 group-hover:saturate-100">
                <?php endif; ?>
                
                <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                
                <div class="absolute bottom-0 left-0 w-full p-10 flex flex-col items-start">
                    <span class="inline-block px-3 py-1 border border-white/20 text-white text-[8px] tracking-[0.3em] uppercase mb-4 backdrop-blur-md">Series <?php echo $seriesNum; ?></span>
                    <h2 class="text-3xl font-black tracking-widest text-white uppercase mb-2 group-hover:translate-x-2 transition-transform duration-500 truncate w-full"><?php echo htmlspecialchars($title); ?></h2>
                    <div class="h-px w-12 bg-white/50 mb-4 group-hover:w-24 transition-all duration-500"></div>
                    <p class="text-neutral-400 text-[9px] tracking-[0.2em] uppercase max-w-md opacity-0 group-hover:opacity-100 transition-opacity duration-500 translate-y-4 group-hover:translate-y-0 line-clamp-2">
                        <?php echo htmlspecialchars($desc); ?>
                    </p>
                </div>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full py-20 text-center text-neutral-600">
                <p class="text-[10px] tracking-[0.3em] uppercase">No artifacts found in the void.</p>
            </div>
        <?php endif; ?>

    </div>
</div>