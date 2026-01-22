export interface MediaItem {
  id: number;
  type: string;
  url: string;
  thumbnail: string | null;
  title: string;
  author: string;
  aspectRatio: number;
  date: string; // ISO String from serialized Date
  note: string | null;
  rating: number;
  filters: string | null;
}

export interface FilterState {
    brightness: number;
    contrast: number;
    saturate: number;
}
