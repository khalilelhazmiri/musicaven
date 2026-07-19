import { API_BASE_URL } from '@/api/client'

/**
 * Resolves a relative media path (e.g. from streamUrl/coverUrl/imageUrl) into an
 * absolute URL pointing at the backend, since the frontend and backend run on
 * different origins in development.
 */
export function mediaUrl(path?: string | null): string | null {
  if (!path) return null
  if (/^https?:\/\//i.test(path)) return path
  return `${API_BASE_URL}${path}`
}

export function formatDuration(seconds?: number | null): string {
  if (!seconds || seconds <= 0) return '--:--'
  const mins = Math.floor(seconds / 60)
  const secs = Math.floor(seconds % 60)
  return `${mins}:${secs.toString().padStart(2, '0')}`
}
