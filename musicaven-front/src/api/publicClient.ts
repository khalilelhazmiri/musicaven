import axios from 'axios'
import { API_BASE_URL } from './client'

export const publicClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
  },
})
