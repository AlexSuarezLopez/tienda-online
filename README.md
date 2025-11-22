
PROYECTO:

Tienda con funcionalidad CRUD simple

-------------------------------------------------------------------------------------

DESCRIPCIÓN:

Este proyecto consiste en una tienda online conectada a una base de datos PostgreSQL,
desde la que se manejan los datos de los productos en función del perfil y se
visualizan por varios métodos. Contiene las funciones principales de un CRUD
(crear, leer, editar y eliminar).

-------------------------------------------------------------------------------------

CARACTERÍSTICAS PRINCIPALES:

- Gestor de cuentas con autenticación y permisos de administrador
- Capacidad de crear, editar o eliminar productos de la base de datos
- Listado de productos y sus características
- Filtro de productos por nombre o categoría
- Expansión de los detalles de un producto

-------------------------------------------------------------------------------------

TECNOLOGÍAS UTILIZADAS:

- PHP 8.0.30
- PostgreSQL 12-alpine
- Bootstrap 4.5.2
- Docker 27.2.0
- Composer 2.0+

-------------------------------------------------------------------------------------

ESTRUCTURA DEL PROYECTO:

- database/init -> Contiene el archivo sql que genera la base de datos

- img -> Carpeta sugerida para almacenar las imágenes que se quieren usar en la tienda

- src -> Carpeta principal del proyecto que contiene el código PHP

- vendor -> Contiene todas las dependencias instaladas con Composer. No modificar.

- Dockerfile y docker-compose.yml -> facilitan levantar el entorno de desarrollo y los servicios necesarios

- composer.json y composer.lock -> gestionan las dependencias de PHP y aseguran que todos los que trabajen con el proyecto tengan las mismas versiones.

- .env -> Archivo de configuración con variables de entorno. No subir información sensible a repositorios públicos.

-------------------------------------------------------------------------------------

INSTRUCCIONES DE INSTALACIÓN - REQUISITOS PREVIOS:

- PHP 8.0+
- Composer 2.x
- PostgreSQL 12+
- Docker 20+/Compose v2+
- Git

Puedes comprobar si están instalados con los comandos:

- `php -v`
- `composer -V` o `composer --version`
- `psql --version` (verifica el servicio: `systemctl status postgresql`, solo en Linux)
- `docker --version` o `docker-compose --version` en la versión independiente
- `git --version`

-------------------------------------------------------------------------------------

INSTALACIÓN CON DOCKER:

1. Clonar el repositorio:

`git clone https://github.com/AlexSuarezLopez/tienda-online.git`
`cd tienda-online`


2. Ajusta las variables del fichero `.env` si fuera necesario. Por defecto la configuración usa los valores en `src/config/config.php` y variables de entorno.

`nano .env`      en Linux / macOS / WSL / Git Bash
`notepad .env`   en Windows PowerShell / CMD


3. Construir y levantar los contenedores:

`docker compose up -d --build`


4. Abre la aplicación en el navegador:

Tienda online:
http://localhost:8082

Adminer (para manejar base de datos):
http://localhost:8083


5. Apagar los servicios:

`docker compose down` o parando el contenedor "proyecto_tienda" desde Docker


6. Reconstruir desde cero (si hay cambios importantes):

`docker compose build --no-cache`
`docker compose up -d`


-------------------------------------------------------------------------------------

LOGIN:

- Adminer (puerto 8083)
    Motor de base da datos: PostgreSQL
    Servidor: postgres-db
    Usuario: admin
    Contraseña: admin1
    Base de datos: tienda


- Usuarios de tienda (puerto 8082)
    usuario administrador: admin
    contraseña: Admin1

    usuario 1: user
    contraseña: User1
    
    usuario 2: test
    contraseña: Test1
    
    usuario 3: otro
    contraseña: Otro1


-------------------------------------------------------------------------------------

NAVEGACIÓN PRINCIPAL:

- Para Invitado:
Un usuario invitado puede descender por el listado de productos o utilizar la barra de búsqueda superior, que filtra tanto por la cateoría de los productos como por su nombre. También puede pulsar el botón "Detalles" a la derecha de cada producto, lo que los expande en una página diferente. Se puede regresar al listado con el botón "Volver" inferior.
La opción "Login" en la barra de navegación dirige al menú de login, donde se puede introducir el usuario y la contraseña.


- Para usuario registrado:
Las mismas funcionalidades que para un usuario invitado, excepto que la opción "Login" de la barra de navegación es sustituída por la opción "Cerrar sesión", que te devuelve al estado de usuario invitado.


- Para usuario Administrador:
El usuario administrador tiene acceso a todas las funcionalidades anteriores, además del sistema CRUD de la tienda.
Con el botón "Eliminar" bajo la columna "Acciones", puede eliminar cualquier producto del listado y la base de datos.
Con "Editar" puede navegar a una página donde editar el nombre, categoría, descripción y precio de cualquier producto, y guardar o cancelar los cambios. Al selector de imágenes se accede desde "Imagen", donde se puede elegir un archivo .jpg, .png o .webp y actualizar la imagen de un producto.
Finalmente, desde "Nuevo Producto" en la barra de navegación, puede ingresar todos los datos necesarios para añadir un nuevo producto a la base de datos de la tienda.


-------------------------------------------------------------------------------------

AUTOR Y CRÉDITOS:

- Alejandro Suárez López - https://github.com/AlexSuarezLopez/tienda-online

-------------------------------------------------------------------------------------

LICENCIA:

[Creative Commons Attribution 4.0 International (CC BY 4.0)](https://creativecommons.org/licenses/by/4.0/).