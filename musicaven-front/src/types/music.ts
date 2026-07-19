export interface Artist {
  id: number
  name: string
  bio?: string | null
  imageUrl?: string | null
}

export interface AlbumSummary {
  id: number
  title: string
  coverUrl?: string | null
  artist: Artist
}

export interface Album {
  id: number
  title: string
  releaseYear?: number | null
  coverUrl?: string | null
  artist: Artist
  tracks?: Track[]
}

export interface Track {
  id: number
  title: string
  duration?: number | null
  trackNumber?: number | null
  streamUrl?: string | null
  album: AlbumSummary
}

export interface HydraCollection<T> {
  member: T[]
  totalItems: number
}
