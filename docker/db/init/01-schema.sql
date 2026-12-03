-- indicamos que los datos van en UTF8 para aceptar Ñ y acentos 
SET NAMES utf8mb4;

-- creamos la tabla con los usuarios de la aplicacion y campos:
-- id entero clave primaria con auto incremento
-- nombre cadena de hasta 50 caracteres que no puede ser nulo y unique
-- email cadena de hasta 150 caracteres que no puede ser nulo y unique
-- hash contraseña cadena de hasta 255 caracteres y no puede ser nula
-- creado_en fecha y hora del momento de creacion
CREATE TABLE usuarios (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    creado_en     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- creamos la tabla donde iran los ruleset (servidor al que pertenece cada personaje)
-- id entero clave primaria con autoincremento
-- nombre cadena de hasta 30 caracteres que no puede ser null y es unique
CREATE TABLE rulesets (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE
);

-- creamos la tabla con las clases disponibles
-- id entero clave primaria con autoincremento
-- nombre cadena de hasta 30 caracteres que no puede ser null y es unique
CREATE TABLE clases (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE
);

-- creamos la tabla para las razas disponibles
-- id entero clave primaria con autoincremento
-- nombre cadena de hasta 30 caracteres que no puede ser null (no es unique por si solo)
-- faccion enum (para que solo se pueda tener uno de los dos valores que son las facciones del juego) y no puede ser null
-- unique compuesto de nombre y faccion para que la misma raza pueda estar en las dos facciones (skyborne) pero no repetida en la misma
CREATE TABLE razas (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(30) NOT NULL,
    faccion ENUM('Alliance', 'Horde') NOT NULL,
    UNIQUE (nombre, faccion)
);

-- creamos la tabla con los personajes 
-- id entero clave primaria con autoincremento
-- usuario_id entero con la id del usuario al que pertenece el personaje
-- nombre cadena de hasta 30 caracteres que no puede ser null
-- apellido cadena de hasta 30 caracteres que no puede ser null
-- raza_id entero con el id de la raza que es el personaje
-- clase_id entero con el id de la clase que es el personaje
-- ruleset_id entero con el del ruleset al cual pertenece el personaje
-- nivel entero no null y valor por defecto 1
-- creado_en fecha y hora del momento de creacion
-- check para que el nivel solo pueda ser entre 1 y 60
-- clave foranea con delete en cascada para que si se borra el usuario se borren los personajes que le pertenecen
-- claves foraneas para que solo se puedan crear personajes de las razas, clases y rulesets guardados
CREATE TABLE personajes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT         NOT NULL,
    nombre     VARCHAR(30) NOT NULL,
    apellido   VARCHAR(30) NOT NULL,
    raza_id    INT         NOT NULL,
    clase_id   INT         NOT NULL,
    ruleset_id INT         NOT NULL,
    nivel      INT         NOT NULL DEFAULT 1,
    creado_en  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (nivel BETWEEN 1 AND 60),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (raza_id)    REFERENCES razas(id),
    FOREIGN KEY (clase_id)   REFERENCES clases(id),
    FOREIGN KEY (ruleset_id) REFERENCES rulesets(id)
);