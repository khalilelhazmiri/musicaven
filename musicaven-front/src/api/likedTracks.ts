import { apiClient } from './client'
import type { Track } from '@/types/music'

export async function fetchLikedTracks(): Promise<Track[]> {
  const { data } = await apiClient.get<Track[]>('/api/liked-tracks')
  return data
}

export async function likeTrack(trackId: number): Promise<void> {
  await apiClient.post('/api/liked-tracks', { trackId })
}

export async function unlikeTrack(trackId: number): Promise<void> {
  await apiClient.delete(`/api/liked-tracks/${trackId}`)
}
