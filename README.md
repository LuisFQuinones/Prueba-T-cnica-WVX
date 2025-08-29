# Gestión de Productos - Prueba Técnica

Aplicación web completa para gestionar productos con funcionalidades CRUD, desarrollada con Vue.js, PHP vanilla y MySQL, completamente dockerizada.

## 🚀 Características

- **Frontend**: Vue.js 3 + Tailwind CSS
- **Backend**: PHP 8.2 vanilla con API RESTful
- **Base de datos**: MySQL 8.0
- **Autenticación**: Sistema simple con sessions PHP
- **Dockerización**: Completamente containerizada
- **Responsive**: Diseño moderno y adaptable

## 📋 Funcionalidades

### Frontend
- ✅ Listar productos con nombre y precio
- ✅ Agregar nuevos productos
- ✅ Editar productos existentes
- ✅ Eliminar productos
- ✅ Autenticación de usuario
- ✅ Interfaz moderna con Tailwind CSS
- ✅ Notificaciones toast
- ✅ Manejo de errores

### Backend
- ✅ API RESTful completa
- ✅ Autenticación con sessions
- ✅ Validación de datos
- ✅ Manejo de errores
- ✅ Log de cambios (created_by, updated_by, timestamps)
- ✅ CORS configurado

### Base de Datos
- ✅ Tabla de productos con campos de auditoría
- ✅ Tabla de usuarios para autenticación
- ✅ Datos de prueba incluidos

## 🛠️ Instalación y Uso

### Prerrequisitos
- Docker
- Docker Compose

### Pasos para ejecutar

1. **Clonar el repositorio** (si aplica) o asegurarse de tener todos los archivos

2. **Ejecutar la aplicación**:
   ```bash
   docker-compose up --build
   ```

3. **Acceder a la aplicación**:
   - **Frontend**: http://localhost:3000
   - **Backend API**: http://localhost:8080
   - **Base de datos**: localhost:3306

### Credenciales de prueba
- **Usuario**: admin
- **Contraseña**: admin123

**O puedes crear tu propia cuenta usando la opción "Registrarse"**

## 📚 API Endpoints

### Autenticación
- `POST /api/auth/login` - Iniciar sesión
- `POST /api/auth/register` - Registro de usuario
- `POST /api/auth/logout` - Cerrar sesión
- `GET /api/auth/check` - Verificar autenticación

### Productos
- `GET /api/products` - Listar todos los productos
- `GET /api/products/{id}` - Obtener producto por ID
- `POST /api/products` - Crear producto (requiere auth)
- `PUT /api/products/{id}` - Actualizar producto (requiere auth)
- `DELETE /api/products/{id}` - Eliminar producto (requiere auth)

## 🏗️ Estructura del Proyecto

```
├── docker-compose.yml          # Configuración de contenedores
├── .env                        # Variables de entorno
├── README.md                   # Este archivo
├── backend/                    # API PHP
│   ├── Dockerfile
│   ├── .htaccess              # Configuración Apache
│   ├── index.php              # Página de documentación
│   ├── api/
│   │   └── index.php          # Router principal de la API
│   ├── config/
│   │   └── database.php       # Configuración de BD
│   └── models/
│       ├── Product.php        # Modelo de productos
│       └── User.php           # Modelo de usuarios
├── frontend/                   # Aplicación Vue.js
│   ├── Dockerfile
│   ├── package.json
│   ├── vite.config.js
│   ├── tailwind.config.js
│   ├── index.html
│   └── src/
│       ├── main.js
│       ├── App.vue            # Componente principal
│       ├── style.css          # Estilos Tailwind
│       └── services/
│           └── api.js         # Cliente API con Axios
└── database/
    └── init.sql               # Script de inicialización
```

## 🔒 Seguridad Implementada

- ✅ Validación de datos de entrada
- ✅ Autenticación basada en sessions
- ✅ Sanitización de inputs
- ✅ Manejo seguro de contraseñas (bcrypt)
- ✅ Protección CORS configurada
- ✅ Validación de tipos de datos

## 🧪 Datos de Prueba

La aplicación incluye datos de ejemplo:
- Usuario: `admin` / `admin123`
- 3 productos de muestra (Laptop Dell, Mouse Logitech, Teclado Mecánico)

## 🐛 Troubleshooting

### Si los contenedores no inician:
```bash
docker-compose down
docker-compose up --build --force-recreate
```

### Si hay problemas de permisos:
```bash
sudo chown -R $USER:$USER .
```

### Para ver logs:
```bash
docker-compose logs -f [service_name]
```

## 📝 Notas Técnicas

- **PHP**: Vanilla PHP 8.2 sin frameworks adicionales
- **Autenticación**: Sessions PHP simples (sin JWT por simplicidad)
- **HTTPS**: No implementado (desarrollo local)
- **Validación**: Implementada tanto en frontend como backend
- **Responsive**: Diseño completamente adaptable
- **Error Handling**: Manejo consistente de errores en toda la aplicación
