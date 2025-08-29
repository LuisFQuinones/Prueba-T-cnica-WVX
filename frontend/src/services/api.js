import axios from 'axios'

const API_BASE_URL = import.meta.env.VITE_API_URL || 'http://localhost:8080'

// Create axios instance
const api = axios.create({
  baseURL: `${API_BASE_URL}/api`,
  headers: {
    'Content-Type': 'application/json',
  },
  withCredentials: true, // Important for session cookies
})

// Auth API
export const authAPI = {
  login: (username, password) => 
    api.post('/auth/login', { username, password }),
  
  register: (username, password) => 
    api.post('/auth/register', { username, password }),
  
  logout: () => 
    api.post('/auth/logout'),
  
  checkAuth: () => 
    api.get('/auth/check'),
}

// Products API
export const productsAPI = {
  getAll: () => 
    api.get('/products'),
  
  getById: (id) => 
    api.get(`/products/${id}`),
  
  create: (product) => 
    api.post('/products', product),
  
  update: (id, product) => 
    api.put(`/products/${id}`, product),
  
  delete: (id) => 
    api.delete(`/products/${id}`),
}

// Response interceptor for error handling
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Redirect to login or show auth error
      console.log('Authentication required')
    }
    return Promise.reject(error)
  }
)

export default api
