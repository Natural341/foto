'use client';

import { useEffect, useState, useRef } from "react";
import { MediaItem, FilterState } from "@/types";
import { X, Star, SlidersHorizontal, Share2, Check } from "lucide-react";

interface MediaModalProps {
    item: MediaItem | null;
    onClose: () => void;
    onUpdate: (updatedItem: MediaItem) => void;
}

export default function MediaModal({ item, onClose, onUpdate }: MediaModalProps) {
    const [filters, setFilters] = useState<FilterState>({ brightness: 100, contrast: 100, saturate: 100 });
    const [isEditing, setIsEditing] = useState(false);
    const [isSaving, setIsSaving] = useState(false);
    const [isDownloading, setIsDownloading] = useState(false);
    const [downloadPercent, setDownloadPercent] = useState(0);
    const [localItem, setLocalItem] = useState<MediaItem | null>(null);

    // Sync local item when prop changes
    useEffect(() => {
        if (item) {
            setLocalItem(item);
            if (item.filters) {
                try {
                    setFilters(JSON.parse(item.filters));
                } catch (e) {
                    setFilters({ brightness: 100, contrast: 100, saturate: 100 });
                }
            } else {
                setFilters({ brightness: 100, contrast: 100, saturate: 100 });
            }
        }
    }, [item]);

    // Keyboard escape
    useEffect(() => {
        const handleEsc = (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
        };
        window.addEventListener('keydown', handleEsc);
        return () => window.removeEventListener('keydown', handleEsc);
    }, [onClose]);

    if (!item || !localItem) return null;

    const filterString = `brightness(${filters.brightness}%) contrast(${filters.contrast}%) saturate(${filters.saturate}%)`;

    const handleToggleStar = async () => {
        if (!localItem) return;
        const newRating = localItem.rating > 0 ? 0 : 1;
        const newItem = { ...localItem, rating: newRating };
        setLocalItem(newItem);
        onUpdate(newItem);

        // API Call
        try {
            await fetch(`/api/images/${localItem.id}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ rating: newRating })
            });
        } catch (error) {
            console.error("Failed to update rating", error);
        }
    };

    const handleSaveFilters = async () => {
        if (!localItem) return;
        setIsSaving(true);
        const filterJson = JSON.stringify(filters);
        const newItem = { ...localItem, filters: filterJson };
        setLocalItem(newItem);
        onUpdate(newItem);

        try {
            await fetch(`/api/images/${localItem.id}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ filters: filterJson })
            });
            setIsEditing(false);
        } catch (error) {
            console.error("Failed to save filters", error);
        } finally {
            setIsSaving(false);
        }
    };

    const handleDownload = async () => {
        setIsDownloading(true);
        setDownloadPercent(0);
        try {
            const response = await fetch(localItem.url);
            if (!response.ok) throw new Error('Download failed');
            
            const contentLength = response.headers.get('Content-Length');
            const total = contentLength ? parseInt(contentLength, 10) : 0;
            
            const reader = response.body?.getReader();
            if (!reader) throw new Error('No reader available');
            
            const chunks = [];
            let loaded = 0;

            while(true) {
                const { done, value } = await reader.read();
                if (done) break;
                chunks.push(value);
                loaded += value.length;
                if (total > 0) {
                    setDownloadPercent(Math.round((loaded / total) * 100));
                }
            }
            
            const blob = new Blob(chunks);
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            const ext = localItem.url.split('.').pop() || 'jpg';
            a.download = `${localItem.title.replace(/[^a-z0-9]/gi, '_').toLowerCase()}.${ext}`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);

        } catch (e) {
            console.error(e);
        } finally {
            setIsDownloading(false);
        }
    };

    const handleShare = () => {
        const url = `${window.location.origin}/library?view=${localItem.id}`;
        navigator.clipboard.writeText(url);
        // Toast logic could go here
    };

    return (
        <div className="fixed inset-0 z-[100] flex items-center justify-center p-4">
             <div className="absolute inset-0 bg-black/95 backdrop-blur-md" onClick={onClose}></div>
             
             <button onClick={onClose} className="absolute top-6 right-6 text-white/50 hover:text-white z-[110]">
                <X className="w-8 h-8" />
             </button>

             <div className="relative max-w-5xl w-full max-h-[90vh] flex flex-col md:flex-row gap-8 pointer-events-auto z-[105]">
                
                {/* Media Container */}
                <div className="flex-1 flex flex-col items-center justify-center bg-neutral-900/20 rounded-lg overflow-hidden relative group/frame min-h-[50vh]">
                    {localItem.type === 'video' ? (
                        <video 
                            src={localItem.url} 
                            poster={localItem.thumbnail || undefined}
                            controls 
                            className="max-w-full max-h-[80vh] shadow-2xl w-full"
                            style={{ filter: filterString }}
                        />
                    ) : (
                        <img 
                            src={localItem.url} 
                            alt={localItem.title} 
                            className="max-w-full max-h-[80vh] object-contain shadow-2xl transition-all duration-300"
                            style={{ filter: filterString }}
                        />
                    )}

                    {/* Edit Controls */}
                    {isEditing && (
                        <div className="absolute bottom-6 left-1/2 -translate-x-1/2 bg-black/80 backdrop-blur-md border border-neutral-800 p-4 rounded-lg flex items-center gap-4 z-20">
                            {['brightness', 'contrast', 'saturate'].map((f) => (
                                <div key={f} className="space-y-1">
                                    <label className="text-[8px] uppercase tracking-widest text-neutral-500 block">{f}</label>
                                    <input 
                                        type="range" 
                                        min={f === 'saturate' ? 0 : 50} 
                                        max={f === 'saturate' ? 200 : 150} 
                                        value={filters[f as keyof FilterState]} 
                                        onChange={(e) => setFilters(prev => ({...prev, [f]: parseInt(e.target.value)}))}
                                        className="w-24 h-1 bg-neutral-700 rounded-lg appearance-none cursor-pointer accent-white"
                                    />
                                </div>
                            ))}
                            <button onClick={handleSaveFilters} className="ml-4 p-2 bg-white text-black rounded hover:bg-neutral-200">
                                {isSaving ? <span className="animate-spin block w-4 h-4 border-2 border-black border-t-transparent rounded-full"/> : <Check className="w-4 h-4" />}
                            </button>
                        </div>
                    )}
                </div>

                {/* Info Panel */}
                <div className="w-full md:w-80 flex flex-col justify-end pb-4 bg-black/50 md:bg-transparent p-4 md:p-0 rounded-lg md:rounded-none">
                    <div className="flex justify-between items-start mb-2">
                        <h2 className="text-2xl font-black uppercase tracking-widest text-white">{localItem.title}</h2>
                        <button onClick={handleToggleStar} className={clsx("hover:text-yellow-500 transition-colors p-1", localItem.rating > 0 ? "text-yellow-500" : "text-neutral-600")}>
                            <Star className="w-6 h-6 fill-current" />
                        </button>
                    </div>
                    <p className="text-neutral-500 text-xs tracking-[0.3em] uppercase mb-4">{localItem.author}</p>
                    <p className="text-neutral-400 text-[10px] italic leading-relaxed mb-8 border-l border-neutral-800 pl-4">
                        {localItem.note || "No additional note."}
                    </p>
                    
                    <div className="space-y-6 border-t border-neutral-800 pt-6">
                        <div>
                            <span className="text-[8px] tracking-[0.3em] uppercase text-neutral-600 block mb-2">Context</span>
                            <p className="text-neutral-400 text-xs leading-relaxed font-mono">
                                {localItem.note ? localItem.note : "No additional context data available for this asset."}
                            </p>
                        </div>
                        <div className="flex gap-2">
                             <button 
                                onClick={handleDownload}
                                disabled={isDownloading}
                                className="flex-1 py-3 border border-white/20 text-white text-[9px] font-black tracking-[0.3em] uppercase hover:bg-white hover:text-black transition-colors disabled:opacity-50 flex justify-center items-center gap-2"
                             >
                                {isDownloading ? (
                                    <>
                                        <span className="animate-spin block w-3 h-3 border-2 border-current border-t-transparent rounded-full"/> 
                                        {downloadPercent}%
                                    </>
                                ) : "DOWNLOAD"}
                             </button>
                             <button onClick={handleShare} className="px-4 border border-white/20 text-white hover:bg-white hover:text-black transition-colors relative group">
                                <Share2 className="w-4 h-4" />
                             </button>
                        </div>
                        <button onClick={() => setIsEditing(!isEditing)} className="w-full py-2 text-neutral-500 hover:text-white text-[9px] tracking-[0.3em] uppercase transition-colors flex items-center justify-center gap-2">
                            <SlidersHorizontal className="w-3 h-3" /> Adjust Visuals
                        </button>
                    </div>
                </div>

             </div>
        </div>
    );
}
