import prisma from "@/lib/prisma";
import LibraryGrid from "@/components/LibraryGrid";
import { MediaItem } from "@/types";

// Force dynamic rendering so we always get the latest DB state
export const dynamic = 'force-dynamic';

export default async function LibraryPage() {
  const images = await prisma.image.findMany({
    orderBy: { createdAt: 'desc' },
  });

  // Convert Date objects to strings for serialization
  const serializedItems: MediaItem[] = images.map(img => ({
    ...img,
    date: img.createdAt.toISOString(),
    // Ensure thumbnails are safe strings
    thumbnail: img.thumbnail ?? null,
    note: img.note ?? null,
    filters: img.filters ?? null
  }));

  return (
    <div className="w-full min-h-screen">
      <div className="pt-10 px-10 pb-4 border-b border-neutral-900 mb-4 flex justify-between items-end">
          <div>
            <h1 className="text-4xl font-black uppercase tracking-widest text-white mb-2">Library</h1>
            <p className="text-neutral-500 text-xs tracking-[0.2em] uppercase">
                Total Assets: <span className="text-white font-mono">{serializedItems.length}</span>
            </p>
          </div>
          {/* We can add a refresh/import button here later */}
      </div>
      
      {serializedItems.length === 0 ? (
          <div className="p-20 text-center text-neutral-500 tracking-widest uppercase text-sm">
              No artifacts found in the archive.
          </div>
      ) : (
          <LibraryGrid initialItems={serializedItems} />
      )}
    </div>
  );
}
