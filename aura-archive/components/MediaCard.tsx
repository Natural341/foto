'use client';

import { MediaItem } from "@/types";
import { Play, Star } from "lucide-react";
import clsx from "clsx";

interface MediaCardProps {
    item: MediaItem;
    onClick: (item: MediaItem) => void;
    index: number;
}

export default function MediaCard({ item, onClick, index }: MediaCardProps) {
    // Stagger animation based on index
    const staggerClass = index < 20 ? `stagger-${(index % 4) + 1}` : '';

    return (
        <div 
            className={`group relative mb-8 break-inside-avoid animate-fade-in opacity-0 ${staggerClass} cursor-pointer`}
            onClick={() => onClick(item)}
        >
            <div className="relative overflow-hidden rounded-aura bg-neutral-900 transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-[0_20px_40px_-15px_rgba(255,255,255,0.1)]">
                
                {/* Image / Thumbnail */}
                <img 
                    src={item.type === 'video' ? (item.thumbnail || item.url) : item.url} 
                    alt={item.title}
                    loading="lazy"
                    className={clsx(
                        "w-full h-auto object-cover transition-transform duration-700 group-hover:scale-105",
                        item.filters ? "" : "filter-none" // Filters are applied in modal, but maybe here too? Original app didn't apply to grid, only modal editing.
                    )}
                    style={{
                        filter: item.filters ? 
                            `brightness(${JSON.parse(item.filters).brightness}%) contrast(${JSON.parse(item.filters).contrast}%) saturate(${JSON.parse(item.filters).saturate}%)` 
                            : 'none'
                    }}
                />

                {/* Overlays */}
                <div className="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <h3 className="text-sm font-bold text-white tracking-wider uppercase truncate">{item.title}</h3>
                    <p className="text-[10px] text-neutral-400 tracking-widest uppercase mt-1">{item.author}</p>
                </div>

                {/* Type Indicator */}
                {item.type === 'video' && (
                    <div className="absolute top-4 right-4 w-8 h-8 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center">
                        <Play className="w-3 h-3 text-white fill-current" />
                    </div>
                )}
                
                 {/* Rating Indicator */}
                 {item.rating > 0 && (
                    <div className="absolute top-4 left-4">
                        <Star className="w-4 h-4 text-yellow-500 fill-current drop-shadow-lg" />
                    </div>
                )}
            </div>
        </div>
    );
}
