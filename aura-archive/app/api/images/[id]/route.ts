import { NextResponse } from 'next/server';
import prisma from '@/lib/prisma';

export async function PATCH(
  request: Request,
  { params }: { params: { id: string } }
) {
  try {
    const id = parseInt(params.id);
    const body = await request.json();
    
    // Whitelist allowed fields to update
    const updateData: any = {};
    if (body.rating !== undefined) updateData.rating = body.rating;
    if (body.filters !== undefined) updateData.filters = body.filters;
    if (body.note !== undefined) updateData.note = body.note;

    const updated = await prisma.image.update({
      where: { id },
      data: updateData,
    });

    return NextResponse.json(updated);
  } catch (error) {
    return NextResponse.json({ error: 'Failed to update item' }, { status: 500 });
  }
}
