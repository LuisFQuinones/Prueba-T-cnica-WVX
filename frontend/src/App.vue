<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <h1 class="text-2xl font-bold text-gray-900">Gestión de Productos</h1>
          
          <div class="flex items-center space-x-4">
            <span v-if="user" class="text-sm text-gray-600">
              Bienvenido, {{ user }}
            </span>
            <button 
              v-if="user" 
              @click="logout"
              class="btn btn-secondary text-sm"
            >
              Cerrar Sesión
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Login/Register Form -->
      <div v-if="!isAuthenticated" class="max-w-md mx-auto">
        <div class="card">
          <div class="flex justify-center mb-6">
            <div class="flex bg-gray-100 rounded-lg p-1">
              <button 
                @click="authMode = 'login'"
                :class="[
                  'px-4 py-2 rounded-md text-sm font-medium transition-colors',
                  authMode === 'login' 
                    ? 'bg-white text-primary-600 shadow-sm' 
                    : 'text-gray-600 hover:text-gray-800'
                ]"
              >
                Iniciar Sesión
              </button>
              <button 
                @click="authMode = 'register'"
                :class="[
                  'px-4 py-2 rounded-md text-sm font-medium transition-colors',
                  authMode === 'register' 
                    ? 'bg-white text-primary-600 shadow-sm' 
                    : 'text-gray-600 hover:text-gray-800'
                ]"
              >
                Registrarse
              </button>
            </div>
          </div>
          
          <h2 class="text-xl font-semibold mb-6 text-center">
            {{ authMode === 'login' ? 'Iniciar Sesión' : 'Crear Cuenta' }}
          </h2>
          
          <form @submit.prevent="authMode === 'login' ? login() : register()">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Usuario
              </label>
              <input 
                v-model="loginForm.username"
                type="text" 
                class="input"
                required
                minlength="3"
              />
            </div>
            
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Contraseña
              </label>
              <input 
                v-model="loginForm.password"
                type="password" 
                class="input"
                required
                :minlength="authMode === 'register' ? 6 : 1"
              />
              <div v-if="authMode === 'register'" class="mt-1 text-xs text-gray-500">
                Mínimo 6 caracteres
              </div>
            </div>
            
            <button 
              type="submit" 
              class="btn btn-primary w-full"
              :disabled="loading"
            >
              {{ loading ? (authMode === 'login' ? 'Iniciando...' : 'Registrando...') : (authMode === 'login' ? 'Iniciar Sesión' : 'Crear Cuenta') }}
            </button>
          </form>
        </div>
      </div>

      <!-- Products Management -->
      <div v-else>
        <!-- Add Product Form -->
        <div class="card mb-8">
          <h2 class="text-xl font-semibold mb-4">
            {{ editingProduct ? 'Editar Producto' : 'Agregar Producto' }}
          </h2>
          
          <form @submit.prevent="saveProduct" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Nombre del Producto
              </label>
              <input 
                v-model="productForm.nombre"
                type="text" 
                class="input"
                required
              />
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Precio
              </label>
              <input 
                v-model="productForm.precio"
                type="number" 
                step="0.01"
                min="0"
                class="input"
                required
              />
            </div>
            
            <div class="flex items-end space-x-2">
              <button 
                type="submit" 
                class="btn btn-primary"
                :disabled="loading"
              >
                {{ editingProduct ? 'Actualizar' : 'Agregar' }}
              </button>
              
              <button 
                v-if="editingProduct"
                type="button"
                @click="cancelEdit"
                class="btn btn-secondary"
              >
                Cancelar
              </button>
            </div>
          </form>
        </div>

        <!-- Products List -->
        <div class="card">
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Lista de Productos</h2>
            <button @click="loadProducts" class="btn btn-secondary text-sm">
              Actualizar
            </button>
          </div>
          
          <div v-if="loading && products.length === 0" class="text-center py-8">
            <div class="text-gray-500">Cargando productos...</div>
          </div>
          
          <div v-else-if="products.length === 0" class="text-center py-8">
            <div class="text-gray-500">No hay productos registrados</div>
          </div>
          
          <div v-else class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    ID
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nombre
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Precio
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Creado por
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Fecha
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Acciones
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="product in products" :key="product.id" class="hover:bg-gray-50">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ product.id }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ product.nombre }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    ${{ parseFloat(product.precio).toFixed(2) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ product.created_by || '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ formatDate(product.created_at) }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                    <button 
                      @click="editProduct(product)"
                      class="text-primary-600 hover:text-primary-800 font-medium"
                    >
                      Editar
                    </button>
                    <button 
                      @click="deleteProduct(product.id)"
                      class="text-red-600 hover:text-red-800 font-medium"
                    >
                      Eliminar
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>

    <!-- Toast Notifications -->
    <div v-if="toast.show" class="fixed top-4 right-4 z-50">
      <div 
        :class="[
          'px-6 py-4 rounded-lg shadow-lg text-white font-medium',
          toast.type === 'success' ? 'bg-green-500' : 'bg-red-500'
        ]"
      >
        {{ toast.message }}
      </div>
    </div>
  </div>
</template>

<script>
import { authAPI, productsAPI } from './services/api.js'

export default {
  name: 'App',
  data() {
    return {
      isAuthenticated: false,
      user: null,
      loading: false,
      authMode: 'login', // 'login' or 'register'
      
      // Login form
      loginForm: {
        username: '',
        password: ''
      },
      
      // Product form
      productForm: {
        nombre: '',
        precio: ''
      },
      
      // Products list
      products: [],
      editingProduct: null,
      
      // Toast notifications
      toast: {
        show: false,
        message: '',
        type: 'success'
      }
    }
  },
  
  watch: {
    // Limpiar formulario cuando cambiamos entre login y registro
    authMode() {
      this.loginForm = { username: '', password: '' }
    }
  },
  
  async mounted() {
    await this.checkAuth()
    if (this.isAuthenticated) {
      await this.loadProducts()
    }
  },
  
  methods: {
    async checkAuth() {
      try {
        const response = await authAPI.checkAuth()
        if (response.data.authenticated) {
          this.isAuthenticated = true
          this.user = response.data.user
        }
      } catch (error) {
        console.log('Not authenticated')
      }
    },
    
    async login() {
      this.loading = true
      try {
        const response = await authAPI.login(
          this.loginForm.username, 
          this.loginForm.password
        )
        
        this.isAuthenticated = true
        this.user = response.data.user
        this.showToast('Inicio de sesión exitoso', 'success')
        
        // Reset form
        this.loginForm = { username: '', password: '' }
        
        // Load products
        await this.loadProducts()
        
      } catch (error) {
        let errorMessage = 'Error al iniciar sesión'
        if (error.response?.data?.error) {
          // Traducir mensajes del backend
          const backendError = error.response.data.error
          if (backendError === 'Invalid credentials') {
            errorMessage = 'Credenciales inválidas'
          } else if (backendError === 'Username and password required') {
            errorMessage = 'Usuario y contraseña son requeridos'
          } else {
            errorMessage = backendError
          }
        }
        this.showToast(errorMessage, 'error')
      } finally {
        this.loading = false
      }
    },
    
    async register() {
      this.loading = true
      try {
        const response = await authAPI.register(
          this.loginForm.username, 
          this.loginForm.password
        )
        
        this.isAuthenticated = true
        this.user = response.data.user
        this.showToast('Registro exitoso. ¡Bienvenido!', 'success')
        
        // Reset form
        this.loginForm = { username: '', password: '' }
        this.authMode = 'login'
        
        // Load products
        await this.loadProducts()
        
      } catch (error) {
        let errorMessage = 'Error al registrarse'
        if (error.response?.data?.error) {
          // Traducir mensajes del backend
          const backendError = error.response.data.error
          if (backendError === 'Registration failed. Username may already exist.') {
            errorMessage = 'El registro falló. El usuario ya existe'
          } else if (backendError === 'Username and password required') {
            errorMessage = 'Usuario y contraseña son requeridos'
          } else {
            errorMessage = backendError
          }
        }
        this.showToast(errorMessage, 'error')
      } finally {
        this.loading = false
      }
    },
    
    async logout() {
      try {
        await authAPI.logout()
        this.isAuthenticated = false
        this.user = null
        this.products = []
        this.showToast('Sesión cerrada', 'success')
      } catch (error) {
        console.error('Logout error:', error)
      }
    },
    
    async loadProducts() {
      this.loading = true
      try {
        const response = await productsAPI.getAll()
        this.products = response.data
      } catch (error) {
        let errorMessage = 'Error al cargar productos'
        if (error.response?.data?.error) {
          const backendError = error.response.data.error
          if (backendError === 'Authentication required') {
            errorMessage = 'Autenticación requerida'
          } else {
            errorMessage = backendError
          }
        }
        this.showToast(errorMessage, 'error')
      } finally {
        this.loading = false
      }
    },
    
    async saveProduct() {
      this.loading = true
      try {
        if (this.editingProduct) {
          // Update existing product
          await productsAPI.update(this.editingProduct.id, this.productForm)
          this.showToast('Producto actualizado exitosamente', 'success')
        } else {
          // Create new product
          await productsAPI.create(this.productForm)
          this.showToast('Producto creado exitosamente', 'success')
        }
        
        // Reset form and reload products
        this.productForm = { nombre: '', precio: '' }
        this.editingProduct = null
        await this.loadProducts()
        
      } catch (error) {
        let errorMessage = 'Error al guardar producto'
        if (error.response?.data?.error) {
          const backendError = error.response.data.error
          if (backendError === 'Authentication required') {
            errorMessage = 'Autenticación requerida'
          } else if (backendError === 'Name and price are required') {
            errorMessage = 'Nombre y precio son requeridos'
          } else if (backendError.includes('Product name cannot be empty')) {
            errorMessage = 'El nombre del producto no puede estar vacío'
          } else if (backendError.includes('Price must be a positive number')) {
            errorMessage = 'El precio debe ser un número positivo'
          } else {
            errorMessage = backendError
          }
        }
        this.showToast(errorMessage, 'error')
      } finally {
        this.loading = false
      }
    },
    
    editProduct(product) {
      this.editingProduct = product
      this.productForm = {
        nombre: product.nombre,
        precio: product.precio
      }
    },
    
    cancelEdit() {
      this.editingProduct = null
      this.productForm = { nombre: '', precio: '' }
    },
    
    async deleteProduct(id) {
      if (!confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        return
      }
      
      try {
        await productsAPI.delete(id)
        this.showToast('Producto eliminado exitosamente', 'success')
        await this.loadProducts()
      } catch (error) {
        let errorMessage = 'Error al eliminar producto'
        if (error.response?.data?.error) {
          const backendError = error.response.data.error
          if (backendError === 'Authentication required') {
            errorMessage = 'Autenticación requerida'
          } else {
            errorMessage = backendError
          }
        }
        this.showToast(errorMessage, 'error')
      }
    },
    
    showToast(message, type = 'success') {
      this.toast = { show: true, message, type }
      setTimeout(() => {
        this.toast.show = false
      }, 3000)
    },
    
    formatDate(dateString) {
      if (!dateString) return '-'
      return new Date(dateString).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }
  }
}
</script>
