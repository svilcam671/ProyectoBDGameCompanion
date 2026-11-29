-- indicamos que los datos van en UTF8 para aceptar Ñ y acentos 
SET NAMES utf8mb4;

-- insertamos primero los datos de las tablas que no dependen de otras

-- insertamos los rulesets disponibles en la tabla de rulesets
INSERT INTO rulesets (nombre) VALUES
    ('Normal'),
    ('PvP'),
    ('Roleplay'),
    ('Roleplay-PvP'),
    ('Hardcore');

-- insertamos las clases disponibles en la tabla de clases
INSERT INTO clases (nombre) VALUES
    ('Warrior'),
    ('Paladin'),
    ('Hunter'),
    ('Rogue'),
    ('Priest'),
    ('Shaman'),
    ('Mage'),
    ('Warlock'),
    ('Druid');

-- insertamos las razas disponibles de cada faccion en la tabla de razas
INSERT INTO razas (nombre, faccion) VALUES
    ('Human',            'Alliance'),
    ('Dwarf',            'Alliance'),
    ('Gnome',            'Alliance'),
    ('Night Elf',        'Alliance'),
    ('Skyborne',         'Alliance'),
    ('Orc',              'Horde'),
    ('Undead',           'Horde'),
    ('Tauren',           'Horde'),
    ('Troll',            'Horde'),
    ('Skyborne',         'Horde');

-- insertamos en la tabla de usuarios un usuario de prueba (sergio 1234)
INSERT INTO usuarios (nombre, email, password_hash) VALUES
    ('Sergio', 'sergio@gmail.com', '$2y$12$taZIdw9zGe2ghP99/BI1euemHeMpp/./N0v9DeKOlSjS5T9Eyk6AS');

-- insertamos dos personajes de prueba en la tabla de personajes
INSERT INTO personajes (usuario_id, nombre, apellido, raza_id, clase_id, ruleset_id, nivel) VALUES
    (1, 'Klys', 'Pendragon', 1, 2, 2, 60),
    (1, 'Klys', 'Nouzen',    4, 3, 2, 60);