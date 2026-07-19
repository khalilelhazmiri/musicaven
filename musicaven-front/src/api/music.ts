import { apiClient } from './client'
import type { Album, Artist, HydraCollection, Track } from '@/types/music'

export interface FetchTracksParams {
  title?: string
  itemsPerPage?: number
  page?: number
}

export async function fetchTracks(params: FetchTracksParams = {}): Promise<Track[]> {
  const { data } = await apiClient.get<HydraCollection<Track>>('/api/tracks', { params })
  return data.member
}

export interface FetchAlbumsParams {
  title?: string
  itemsPerPage?: number
  page?: number
}

export async function fetchAlbums(params: FetchAlbumsParams = {}): Promise<Album[]> {
  const { data } = await apiClient.get<HydraCollection<Album>>('/api/albums', { params })
  return data.member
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
