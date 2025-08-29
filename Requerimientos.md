Aplicación web para gestionar productos un conjunto de productos con funcionalidades de CRUD.

Puntos a tener en cuenta:
Frontend Simple si es posible con vue y tailwind
Backend en php: API RESTfui
Persistencia: Guardar en mysql
Dockerizacion
Buenas practicas: validacion de entrandas, gestion de secretos. etc
Seguridad: implementacion basica de seguridad(validacion de entradas, uso de HTTPS, etc)

Requisitos:
Frontend:
Listar productos con nombre y precio
Permitir agregar nuevos
Permitir eliminar
Permidir Editar
Debe interactuar con el backend usando fetch o axios para realizar peticiones

backend:
Api restful en php con todas las rutas
se deben de guardar en una base de datos mysql

docker:
crear un archivo docker-compose.yml para levantar un contenedor para php, otro para mysql, y si es necesario para el front
y debe correr docker-compose up

usar .env
validar datos
manejo de errores
uso de https
manejo de contraseñas (autenticacion basica)