# Game Companion

Prototipo de aplicación web para gestionar los personajes de las cuentas de **World of Warcraft: Forever**.
Cada usuario se registra, inicia sesión y puede crear, ver, modificar y borrar sus personajes.

Proyecto de la práctica evaluable de Docker y PHP (2º DAW) - Sergio Vilchez.

## Tecnologías

- **Frontend:** HTML y CSS
- **Backend:** PHP 8.4 puro (sin frameworks) con Apache, conexión a la base de datos con `mysqli`
- **Base de datos:** MySQL 8.4
- **Infraestructura:** Docker y Docker Compose (dos contenedores: `web` y `db`)

## Requisitos

Solo hace falta tener instalado **Docker Desktop**.

## Despliegue

Desde la carpeta raíz del proyecto (donde está `docker-compose.yml`):

```bash
docker-compose up -d --build
```

La primera vez tarda un poco porque se construyen las imágenes y se crea la base de datos.
Cuando termine, abrir en el navegador:

**http://localhost:8080**

Comprobar el estado de los contenedores (la base de datos tiene que aparecer como `healthy`):

```bash
docker-compose ps
```

## Credenciales de prueba

| Usuario | Contraseña |
|---------|------------|
| `Sergio` | `1234` |

También se puede crear un usuario nuevo desde la opción **Registrarse**.

## Datos iniciales

La base de datos se crea automáticamente la primera vez que se levanta el contenedor `db`, con los scripts de `docker/db/init/`:

- `01-schema.sql`: crea las tablas `usuarios`, `rulesets`, `clases`, `razas` y `personajes`.
- `02-seed.sql`: inserta los rulesets, clases y razas del juego, el usuario de prueba y dos personajes de ejemplo.

## Parar y reiniciar

```bash
# parar los contenedores (los datos se conservan en el volumen)
docker-compose down

# parar y borrar tambien el volumen (la base de datos se vuelve a crear desde cero con los datos iniciales)
docker-compose down -v
```

## Estructura del proyecto

```
docker-compose.yml          orquestacion de los servicios web y db
docker/
  php/Dockerfile            imagen de php 8.4 con apache y la extension mysqli
  php/php.ini               configuracion de php
  db/Dockerfile             imagen de mysql 8.4 con los scripts de inicio
  db/init/                  scripts sql (tablas y datos iniciales)
app/                        codigo de la aplicacion (se copia en /var/www/html)
  cabecera.php              autocarga de clases, plantilla, sesion y usuario conectado
  index.php                 pagina de inicio
  modelos/                  clases de acceso a datos (BD, Usuario, Personaje, Catalogo, Acceso)
  vistas/plantilla.php      funciones para dibujar la cabecera, el menu y el pie
  librerias/validacion.php  funciones de validacion de formularios
  aplicacion/acceso/        login, registro y cierre de sesion
  aplicacion/personajes/    CRUD de personajes (listar, nuevo, modificar, borrar)
  css/base.css              estilos
```

## Seguridad

- Contraseñas cifradas con `password_hash()` (bcrypt) y comprobadas con `password_verify()`.
- Consultas preparadas con `mysqli` para evitar la inyección SQL.
- `htmlspecialchars()` al mostrar datos escritos por el usuario para evitar XSS.
- Las páginas de personajes solo son accesibles con sesión iniciada, y cada usuario solo puede ver y modificar sus propios personajes.
- Credenciales de la base de datos mediante variables de entorno en `docker-compose.yml`.
