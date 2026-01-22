<div class="flex flex-col items-center justify-center min-h-[80vh] text-center p-6 animate-in zoom-in duration-700">
    
    <div class="w-full max-w-2xl bg-neutral-950 border border-neutral-900 p-8 rounded-lg shadow-2xl relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-neutral-800 via-white to-neutral-800"></div>

        <h2 class="text-xl font-black tracking-[0.4em] uppercase text-white mb-8">Batch Ingestion</h2>

        <form id="upload-form" class="flex flex-col gap-6 text-left">
            
            <!-- Type Selection -->
            <div class="grid grid-cols-2 gap-4">
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="image" checked class="peer hidden">
                    <div class="border border-neutral-800 p-4 text-center rounded text-neutral-500 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all uppercase text-[10px] tracking-[0.2em] font-bold hover:border-neutral-600">
                        Image
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="video" class="peer hidden">
                    <div class="border border-neutral-800 p-4 text-center rounded text-neutral-500 peer-checked:bg-white peer-checked:text-black peer-checked:border-white transition-all uppercase text-[10px] tracking-[0.2em] font-bold hover:border-neutral-600">
                        Video
                    </div>
                </label>
            </div>

            <!-- Common Metadata -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[9px] uppercase tracking-[0.2em] text-neutral-500 font-bold">Author</label>
                    <input type="text" name="author" required value="Unit-1" class="w-full bg-neutral-900 border border-neutral-800 text-white text-xs p-3 rounded focus:outline-none focus:border-white transition-colors" placeholder="UNIT ID / NAME">
                </div>
                <div class="space-y-1">
                    <label class="text-[9px] uppercase tracking-[0.2em] text-neutral-500 font-bold">Title / Context</label>
                    <input type="text" name="note" class="w-full bg-neutral-900 border border-neutral-800 text-white text-xs p-3 rounded focus:outline-none focus:border-white transition-colors" placeholder="ENTER CONTEXT...">
                </div>
            </div>

            <!-- File Input Area -->
            <div class="relative border border-dashed border-neutral-800 rounded-lg p-8 text-center hover:bg-neutral-900/50 transition-colors cursor-pointer group" id="drop-zone">
                <input type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-50" multiple accept="image/*,video/*,.json,.txt" id="file-input">
                <div class="pointer-events-none">
                    <i data-lucide="layers" class="w-8 h-8 text-neutral-600 mx-auto mb-4 group-hover:text-white transition-colors"></i>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-white font-bold block mb-2">Select Files</span>
                    <span class="text-[8px] uppercase tracking-[0.1em] text-neutral-600 block">Images, Videos, JSON, Text accepted</span>
                </div>
            </div>

            <!-- Previews Container -->
            <div id="preview-grid" class="grid grid-cols-3 sm:grid-cols-4 gap-4 hidden max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                <!-- JS Populates this -->
            </div>

            <button type="submit" id="submit-btn" class="w-full bg-white text-black font-black uppercase text-[10px] tracking-[0.4em] py-4 rounded hover:bg-neutral-200 transition-colors mt-2 disabled:opacity-50 disabled:cursor-not-allowed">
                Initialize Upload
            </button>
        </form>

        <div id="upload-status" class="mt-4 text-center text-[10px] tracking-[0.2em] uppercase hidden"></div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #1a1a1a; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #444; border-radius: 2px; }
</style>

<script>
    const fileInput = document.getElementById('file-input');
    const previewGrid = document.getElementById('preview-grid');
    const uploadForm = document.getElementById('upload-form');
    const status = document.getElementById('upload-status');
    const submitBtn = document.getElementById('submit-btn');

    let selectedFiles = [];

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            // Append new files to existing array or replace? Let's replace for simplicity as per standard input behavior
            selectedFiles = Array.from(e.target.files);
            renderPreviews();
        }
    });

    function renderPreviews() {
        previewGrid.innerHTML = '';
        if (selectedFiles.length > 0) {
            previewGrid.classList.remove('hidden');
        } else {
            previewGrid.classList.add('hidden');
        }

        selectedFiles.forEach((file, index) => {
            const div = document.createElement('div');
            div.className = 'relative group bg-neutral-900 aspect-square rounded overflow-hidden border border-neutral-800';
            
            let content = '';
            
            if (file.type.startsWith('image/')) {
                const url = URL.createObjectURL(file);
                content = `<img src="${url}" class="w-full h-full object-cover opacity-70 group-hover:opacity-100 transition-opacity">`;
            } else if (file.type.startsWith('video/')) {
                content = `<div class="w-full h-full flex items-center justify-center text-neutral-500"><i data-lucide="film" class="w-6 h-6"></i></div>`;
            } else {
                content = `<div class="w-full h-full flex items-center justify-center text-neutral-500"><i data-lucide="file-text" class="w-6 h-6"></i></div>`;
            }

            div.innerHTML = `
                ${content}
                <div class="absolute inset-x-0 bottom-0 bg-black/80 p-1 text-[7px] text-white truncate text-center font-mono">
                    ${file.name}
                </div>
            `;
            previewGrid.appendChild(div);
        });
        
        lucide.createIcons();
    }

    uploadForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (selectedFiles.length === 0) {
            alert("NO DATA SELECTED");
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerText = 'TRANSMITTING...';
        status.classList.remove('hidden');
        status.className = "mt-4 text-center text-[10px] tracking-[0.2em] uppercase text-neutral-400 animate-pulse";
        status.innerText = `UPLOADING ${selectedFiles.length} ASSETS...`;

        // Simulate upload for each file
        const formData = new FormData(e.target);
        const baseTitle = "Batch Upload"; // Simple title logic
        const author = formData.get('author');
        const note = formData.get('note');
        const type = formData.get('type');

        let successCount = 0;

        for (let i = 0; i < selectedFiles.length; i++) {
            const file = selectedFiles[i];
            
            const formData = new FormData();
            formData.append('file', file);
            
            // Generate Thumbnail for Video
            if (file.type.startsWith('video/')) {
                try {
                    status.innerText = `GENERATING PREVIEW FOR ${file.name}...`;
                    const thumbBlob = await generateVideoThumbnail(file);
                    if (thumbBlob) {
                        formData.append('thumbnail', thumbBlob, 'thumbnail.jpg');
                    }
                } catch (e) {
                    console.warn("Thumbnail generation failed, using default.", e);
                }
                 status.innerText = `UPLOADING ${selectedFiles.length} ASSETS...`;
            }

            // Use Note as Title if provided, otherwise filename
            let finalTitle = note.trim() ? note.trim() : file.name;
            if (selectedFiles.length > 1 && note.trim()) {
                finalTitle += ` (${i + 1})`; // Append counter for uniqueness in batch
            }
            formData.append('title', finalTitle);
            
            formData.append('author', author);
            formData.append('note', note); // Keep note in note field as well
            
            // Determine type based on file mime type
            const fileType = file.type.startsWith('video/') ? 'video' : 'image';
            formData.append('type', fileType);

            try {
                const res = await fetch('api/create_image.php', {
                    method: 'POST',
                    body: formData // Browser sets Content-Type to multipart/form-data automatically
                });
                const json = await res.json();
                if (json.success) successCount++;
            } catch (err) {
                console.error(err);
            }
        }

        status.className = "mt-4 text-center text-[10px] tracking-[0.2em] uppercase text-green-500";
        status.innerText = `COMPLETE. ${successCount}/${selectedFiles.length} INDEXED.`;
        
        setTimeout(() => {
            window.location.href = '?page=library';
        }, 1500);
    });

    // Helper: Generate Video Thumbnail
    function generateVideoThumbnail(file) {
        return new Promise((resolve, reject) => {
            const video = document.createElement('video');
            video.preload = 'metadata';
            video.src = URL.createObjectURL(file);
            video.muted = true;
            video.playsInline = true;

            // Wait for metadata to know duration
            video.onloadedmetadata = () => {
                // Set to middle of video, or 1s if very short
                if (video.duration && video.duration > 0) {
                    video.currentTime = video.duration / 2;
                } else {
                    video.currentTime = 1;
                }
            };

            video.onseeked = () => {
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob((blob) => {
                        URL.revokeObjectURL(video.src);
                        resolve(blob);
                    }, 'image/jpeg', 0.8);
                } catch (e) {
                    reject(e);
                }
            };

            video.onerror = (e) => {
                reject(e);
            };
            
            // Trigger load
            video.load();
        });
    }
</script>