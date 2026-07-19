import { apiClient } from './client'
import { publicClient } from './publicClient'
import type { HydraCollection, Playlist, SharePlaylistState } from '@/types/music'

export async function fetchPlaylists(): Promise<Playlist[]> {
  const { data } = await apiClient.get<HydraCollection<Playlist>>('/api/playlists')
  return data.member
}

export async function fetchPlaylist(id: number): Promise<Playlist> {
  const { data } = await apiClient.get<Playlist>(`/api/playlists/${id}`)
  return data
}

export async function createPlaylist(name: string, description?: string): Promise<Playlist> {
  const { data } = await apiClient.post<Playlist>(
    '/api/playlists',
    { name, description },
    { headers: { 'Content-Type': 'application/ld+json' } },
  )
  return data
}

export async function updatePlaylist(
  id: number,
  changes: { name?: string; description?: string | null },
): Promise<Playlist> {
  const { data } = await apiClient.patch<Playlist>(`/api/playlists/${id}`, changes, {
    headers: { 'Content-Type': 'application/merge-patch+json' },
  })
  return data
}

export async function deletePlaylist(id: number): Promise<void> {
  await apiClient.delete(`/api/playlists/${id}`)
}

export async function addTrackToPlaylist(playlistId: number, trackId: number): Promise<void> {
  await apiClient.post(`/api/playlists/${playlistId}/tracks`, { trackId })
}

export async function removeTrackFromPlaylist(playlistId: number, trackId: number): Promise<void> {
  await apiClient.delete(`/api/playlists/${playlistId}/tracks/${trackId}`)
}

export async function reorderPlaylistTracks(playlistId: number, order: number[]): Promise<void> {
  await apiClient.put(`/api/playlists/${playlistId}/tracks/order`, { order })
}

export async function getShareStatus(playlistId: number): Promise<SharePlaylistState> {
  const { data } = await apiClient.get<SharePlaylistState>(`/api/playlists/${playlistId}/share`)
  return data
}

export async function enableSharing(playlistId: number): Promise<SharePlaylistState> {
  const { data } = await apiClient.post<SharePlaylistState>(`/api/playlists/${playlistId}/share`)
  return data
}

export async function disableSharing(playlistId: number): Promise<SharePlaylistState> {
  const { data } = await apiClient.delete<SharePlaylistState>(`/api/playlists/${playlistId}/share`)
  return data
}

export async function fetchSharedPlaylist(token: string): Promise<Playlist> {
  const { data } = await publicClient.get<Playlist>(`/api/shared/${token}`)
  return data
}
