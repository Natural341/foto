'use client';

import { useState, useEffect } from "react";
import { MediaItem } from "@/types";
import MediaCard from "./MediaCard";
import MediaModal from "./MediaModal";
import { useSearchParams } from "next/navigation";

interface LibraryGridProps {
    initialItems: MediaItem[];
}

export default function LibraryGrid({ initialItems }: LibraryGridProps) {
    const [items, setItems] = useState<MediaItem[]>(initialItems);
    const [selectedItem, setSelectedItem] = useState<MediaItem | null>(null);
    const searchParams = useSearchParams();

    // Deep linking support
    useEffect(() => {
        const viewId = searchParams.get('view');
        if (viewId) {
            const item = items.find(i => i.id === parseInt(viewId));
            if (item) setSelectedItem(item);
        }
    }, [searchParams, items]);

    const handleUpdateItem = (updatedItem: MediaItem) => {
        setItems(prev => prev.map(item => item.id === updatedItem.id ? updatedItem : item));
        setSelectedItem(updatedItem); // Update modal content too
    };

    return (
        <>
            <div className="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-8 space-y-8 p-10 min-h-screen w-full">
                {items.map((item, index) => (
                    <MediaCard 
                        key={item.id} 
                        item={item} 
                        index={index} 
                        onClick={setSelectedItem} 
                    />
                ))}
            </div>

            {selectedItem && (
                <MediaModal 
                    item={selectedItem} 
                    onClose={() => {
                        setSelectedItem(null);
                        // Clean URL without refresh
                        const url = new URL(window.location.href);
                        url.searchParams.delete('view');
                        window.history.replaceState({}, '', url);
                    }} 
                    onUpdate={handleUpdateItem} 
                />
            )}
        </>
    );
}
