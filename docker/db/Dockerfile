FROM mysql:8.4

# Los .sql de esta carpeta se ejecutan solo la primera vez (volumen vacío)
COPY docker/db/init/ /docker-entrypoint-initdb.d/