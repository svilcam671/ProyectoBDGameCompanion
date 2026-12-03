# Game Companion — PHP + MySQL con Docker

Prototipo de aplicación web para gestionar los personajes de las cuentas de
**World of Warcraft: Forever**, hecho con PHP puro y MySQL usando Docker.

Hace tres cosas:

1. **Registro e inicio de sesión** de usuarios, con la contraseña cifrada.
2. **Zona privada** protegida con la sesión: solo se entra con un usuario conectado.
3. **CRUD de personajes**: cada usuario puede crear, ver, modificar y borrar sus personajes.

## Estructura

```
.
├── docker-compose.yml
├── docker/
│   ├── php/Dockerfile
│   ├── php/php.ini
│   ├── db/Dockerfile
│   └── db/init/                  # 01-schema.sql, 02-seed.sql
└── app/
    ├── index.php                 # pagina de inicio
    ├── cabecera.php              # autocarga de clases, sesion y usuario conectado
    ├── modelos/                  # clases de acceso a la base de datos
    ├── vistas/
    │   └── plantilla.php         # cabecera, menu y pie de todas las paginas
    ├── librerias/
    │   └── validacion.php        # funciones para validar los formularios
    ├── aplicacion/
    │   ├── acceso/               # login, registro y cerrar sesion
    │   └── personajes/           # listar, nuevo, modificar y borrar personajes
    └── css/
        └── base.css              # estilos
```

## Arrancar

```powershell
docker-compose up -d --build
```

Abre <http://localhost:8080>.

phpMyAdmin (para ver la base de datos): <http://localhost:8081>, usuario `usuario` y contraseña `usuario1234`.

## Usuario de prueba

| Usuario  | Contraseña |
|----------|------------|
| `Sergio` | `1234`     |

También se puede crear un usuario nuevo desde **Registrarse**.

## Parar

```powershell
docker-compose down
```

## Reiniciar la base de datos desde cero

Los scripts de `docker/db/init` solo se ejecutan cuando el volumen está vacío:

```powershell
docker-compose down -v
docker-compose up -d --build
```

## Credenciales de la base de datos

| Dato            | Valor            |
|-----------------|------------------|
| Host            | `db`             |
| Base de datos   | `game_companion` |
| Usuario         | `usuario`        |
| Contraseña      | `usuario1234`    |
| Root (MySQL)    | `root1234`       |

Se definen como variables de entorno en `docker-compose.yml` y la aplicación
las lee con `getenv()` en `app/modelos/BD.php`.

## Cambiar el código

El código se copia dentro de la imagen al construirla, así que después de
modificar cualquier fichero de `app/` hay que reconstruir:

```powershell
docker-compose up -d --build
```
