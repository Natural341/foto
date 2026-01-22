import { NextResponse } from 'next/server';
import prisma from '@/lib/prisma';
import fs from 'fs';
import path from 'path';

// Disable timeout for long running import
export const maxDuration = 60; // 60 seconds (Vercel limit, but locally it's fine)

export async function POST() {
  const response = { imported: 0, skipped: 0, errors: [] as string[] };
  
  try {
    // Determine paths
    // process.cwd() is '.../aura-archive'
    // Source is '.../nayinom' which is sibling to aura-archive
    const sourceDir = path.resolve(process.cwd(), '..', 'nayinom'); 
    const uploadDir = path.join(process.cwd(), 'public', 'uploads');

    // Ensure upload directory exists
    if (!fs.existsSync(uploadDir)) {
      fs.mkdirSync(uploadDir, { recursive: true });
    }

    if (!fs.existsSync(sourceDir)) {
      return NextResponse.json({ error: `Source directory not found at ${sourceDir}` }, { status: 404 });
    }

    const files = fs.readdirSync(sourceDir);
    const validExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.mp4', '.webm', '.ogg', '.mov'];
    
    // Cache existing titles to avoid N+1 DB calls
    const existingImages = await prisma.image.findMany({
        select: { title: true }
    });
    const existingTitles = new Set(existingImages.map(img => img.title));

    for (const file of files) {
        const ext = path.extname(file).toLowerCase();
        if (!validExtensions.includes(ext)) continue;
        
        const title = path.basename(file, ext); // Filename without extension
        
        if (existingTitles.has(title)) {
            response.skipped++;
            continue;
        }

        const sourcePath = path.join(sourceDir, file);
        // Generate unique filename for storage
        const newFilename = `import_${Date.now()}_${Math.floor(Math.random() * 1000)}${ext}`;
        const destPath = path.join(uploadDir, newFilename);

        try {
            // Copy File
            fs.copyFileSync(sourcePath, destPath);
            
            // Metadata
            const stats = fs.statSync(sourcePath);
            let createdAt = stats.birthtime; // Default to file creation time
            
            // Try to parse date from filename (YYYY-MM-DD or similar)
            // Matches 2024-05-21 or 20240521
            const dateMatch = file.match(/(20\d{2})[-_]?(\d{2})[-_]?(\d{2})/);
            if (dateMatch) {
                const dateStr = `${dateMatch[1]}-${dateMatch[2]}-${dateMatch[3]}`;
                const parsedDate = new Date(dateStr);
                if (!isNaN(parsedDate.getTime())) {
                    // Set to noon to avoid timezone shift issues
                    parsedDate.setHours(12, 0, 0, 0);
                    createdAt = parsedDate;
                }
            }

            const type = ['.mp4', '.webm', '.ogg', '.mov'].includes(ext) ? 'video' : 'image';
            const publicUrl = `/uploads/${newFilename}`;
            const thumbnail = type === 'video' ? 'https://picsum.photos/seed/video_placeholder/1200/800' : publicUrl;

            // Insert to DB
            await prisma.image.create({
                data: {
                    type,
                    url: publicUrl,
                    title: title,
                    author: 'Imported',
                    aspectRatio: 1.5, // Default aspect ratio
                    createdAt: createdAt,
                    thumbnail: thumbnail,
                    note: 'Imported from nayinom folder'
                }
            });

            response.imported++;

        } catch (err: any) {
            console.error(`Failed to import ${file}:`, err);
            response.errors.push(`Failed to import ${file}: ${err.message}`);
        }
    }

    return NextResponse.json(response);

  } catch (error: any) {
    console.error("Critical Import Error:", error);
    return NextResponse.json({ error: error.message }, { status: 500 });
  }
}
