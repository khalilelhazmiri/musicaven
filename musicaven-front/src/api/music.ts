import { apiClient } from './client'
import type { Album, Artist, HydraCollection, Track } from '@/types/music'

export interface FetchTracksParams {
  title?: string
  albumId?: number
  artistId?: number
  itemsPerPage?: number
  page?: number
}

export async function fetchTracks({ albumId, artistId, ...rest }: FetchTracksParams = {}): Promise<Track[]> {
  const params: Record<string, unknown> = { ...rest }
  if (albumId) params.album = albumId
  if (artistId) params['album.artist'] = artistId
  const { data } = await apiClient.get<HydraCollection<Track>>('/api/tracks', { params })
  return data.member
}

export interface FetchAlbumsParams {
  title?: string
  artistId?: number
  itemsPerPage?: number
  page?: number
}

export async function fetchAlbums({ artistId, ...rest }: FetchAlbumsParams = {}): Promise<Album[]> {
  const params: Record<string, unknown> = { ...rest }
  if (artistId) params.artist = artistId
  const { data } = await apiClient.get<HydraCollection<Album>>('/api/albums', { params })
  return data.member
}

export async function fetchAlbum(id: number): Promise<Album> {
  const { data } = await apiClient.get<Album>(`/api/albums/${id}`)
  return data
}

export interface FetchArtistsParams {
  name?: string
  itemsPerPage?: number
  page?: number
}

export async function fetchArtists(params: FetchArtistsParams = {}): Promise<Artist[]> {
  const { data } = await apiClient.get<HydraCollection<Artist>>('/api/artists', { params })
  return data.member
}

export async function fetchArtist(id: number): Promise<Artist> {
  const { data } = await apiClient.get<Artist>(`/api/artists/${id}`)
  return data
}
