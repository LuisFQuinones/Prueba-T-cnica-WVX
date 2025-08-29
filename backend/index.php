<?php
// Simple landing page for the backend
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products API</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .endpoint { background: #f5f5f5; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .method { font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <h1>Products API - Backend</h1>
    <p>API RESTful para gestión de productos</p>
    
    <h2>Endpoints Disponibles:</h2>
    
    <div class="endpoint">
        <div class="method">POST</div>
        <strong>/api/auth/login</strong>
        <p>Autenticación de usuario</p>
        <code>{"username": "admin", "password": "admin123"}</code>
    </div>
    
    <div class="endpoint">
        <div class="method">POST</div>
        <strong>/api/auth/register</strong>
        <p>Registro de nuevo usuario</p>
        <code>{"username": "nuevo_usuario", "password": "contraseña123"}</code>
    </div>
    
    <div class="endpoint">
        <div class="method">POST</div>
        <strong>/api/auth/logout</strong>
        <p>Cerrar sesión</p>
    </div>
    
    <div class="endpoint">
        <div class="method">GET</div>
        <strong>/api/auth/check</strong>
        <p>Verificar estado de autenticación</p>
    </div>
    
    <div class="endpoint">
        <div class="method">GET</div>
        <strong>/api/products</strong>
        <p>Obtener todos los productos</p>
    </div>
    
    <div class="endpoint">
        <div class="method">GET</div>
        <strong>/api/products/{id}</strong>
        <p>Obtener producto por ID</p>
    </div>
    
    <div class="endpoint">
        <div class="method">POST</div>
        <strong>/api/products</strong>
        <p>Crear nuevo producto (requiere autenticación)</p>
        <code>{"nombre": "Producto", "precio": 99.99}</code>
    </div>
    
    <div class="endpoint">
        <div class="method">PUT</div>
        <strong>/api/products/{id}</strong>
        <p>Actualizar producto (requiere autenticación)</p>
        <code>{"nombre": "Producto Actualizado", "precio": 149.99}</code>
    </div>
    
    <div class="endpoint">
        <div class="method">DELETE</div>
        <strong>/api/products/{id}</strong>
        <p>Eliminar producto (requiere autenticación)</p>
    </div>
    
    <h3>Usuario de prueba:</h3>
    <p><strong>Username:</strong> admin</p>
    <p><strong>Password:</strong> admin123</p>
</body>
</html>
