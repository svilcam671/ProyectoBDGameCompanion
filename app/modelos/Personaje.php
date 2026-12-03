<?php

/**
 * Clase personaje con las operaciones CRUD para obtener, crear, actualizar y borrar personajes
 */
class Personaje {

    // propiedad privada con la conexion de la base de datos
    private mysqli $_bd;

    /**
     * Constructor que crea la conexion a la base de datos
     */
    public function __construct() {
        
        $this->_bd = BD::conectar();
    }

    /**
     * Funcion para obtener un array con los personajes que tiene un usuario indicado por su id
     *
     * @param integer $usuarioID recibe el id de un usuario
     * @return array devuelve un array asociativo con los personajes que le pertenecen al usuario
     */
    public function obtenerPersonajesUsuario(int $usuarioID): array {

        // creo la sentencia para obtener los datos de los personajes cuya id de usuario corresponda a la indicada como parametro en la funcion
        $sentencia = $this->_bd->prepare(
            "SELECT p.id, p.nombre, p.apellido, p.nivel, r.nombre AS raza, r.faccion, c.nombre AS clase, rs.nombre AS ruleset
            FROM personajes p
            JOIN razas r ON r.id = p.raza_id
            JOIN clases c ON c.id = p.clase_id
            JOIN rulesets rs ON rs.id = p.ruleset_id
            WHERE p.usuario_id = ?
            ORDER BY p.nivel DESC, p.nombre"
        );

        // indico que se va a sustituir la ? por el entero correspondiente a la ID que llega por parametro
        $sentencia->bind_param("i", $usuarioID);

        // ejecuto la consulta
        $sentencia->execute();

        // guardo los datos obtenidos por la consulta
        $consulta = $sentencia->get_result();

        // devuelvo un array asociativo con los datos de los personajes del usuario
        return $consulta->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Funcion para obtener un personaje en concreto de un usuario indicando el id de personaje y el id de usuario
     *
     * @param integer $id entero con el id de un personaje
     * @param integer $usuarioID entero con el id de un usuario
     * @return array|null devuelve un array asociativo con el personaje si lo encuentra o null si no
     */
    public function obtenerPersonaje(int $id, int $usuarioID): ?array {

        //Creo la sentencia para obtener los datos del personaje si el id del personaje y el id del usuario coinciden con los indicados
        $sentencia = $this->_bd->prepare(
            "SELECT * 
            FROM personajes
            WHERE id = ? AND usuario_id = ?"
        );

        // indico que se va a sustituir la primera ? por el id de personaje y la segunda ? por el id del usuario
        $sentencia->bind_param("ii", $id, $usuarioID);

        // ejecuto la consulta
        $sentencia->execute();

        // guardo los datos obtenidos por la consulta
        $consulta = $sentencia->get_result();

        // devuelvo solo la fila del personaje como array asociativo, si no lo encuentra fetch_assoc devuelve null
        return $consulta->fetch_assoc();

    }

    /**
     * Funcion para crear un personaje y registrarlo en la base de datos para un usuario indicado por id
     *
     * @param integer $usuarioID entero con el id correspondiente a un usuario
     * @param array $datos array con los datos del personaje
     * @return boolean devuelve verdadero si se ha podido crear correctamente el personaje, false de lo contrario
     */
    public function crearPersonaje(int $usuarioID, array $datos): bool {

        // creo la sentencia para insertar un nuevo personaje en la tabla de personajes con el id del usuario y los datos del personaje
        $sentencia = $this->_bd->prepare(
            "INSERT INTO personajes (usuario_id, nombre, apellido, raza_id, clase_id, ruleset_id, nivel)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        // indico que se van a sustituir las ? por los parametros dados en el array en orden entero, string, string, entero, entero, entero, entero
        $sentencia->bind_param("issiiii", $usuarioID, $datos["nombre"], $datos["apellido"], $datos["raza_id"], $datos["clase_id"], $datos["ruleset_id"], $datos["nivel"]);

        // devuelvo el resultado boolean de ejecutar la sentencia
        return $sentencia->execute();
    }

    /**
     * Funcion para modificar un personaje existente
     *
     * @param integer $personajeID entero con el id del personaje
     * @param integer $usuarioID entero con el id del usuario
     * @param array $datos array con los datos del personaje
     * @return boolean devuelve verdadero si se ha modificado correctamente o false de lo contrario
     */
    public function modificarPersonaje(int $personajeID, int $usuarioID, array $datos): bool {

        // creo la sentencia para modificar un personaje con los datos nuevos para el personaje indicado por su id y el id del usuario
        $sentencia = $this->_bd->prepare(
            "UPDATE personajes
            SET nombre = ?, apellido = ?, raza_id = ?, clase_id = ?, ruleset_id = ?, nivel = ?
            WHERE id = ? AND usuario_id = ?"
        );

        // indico que se van a sustituir las ? por los parametros dados en el array en orden string, string, entero, entero, entero, entero, entero, entero
        $sentencia->bind_param("ssiiiiii", $datos["nombre"], $datos["apellido"], $datos["raza_id"], $datos["clase_id"], $datos["ruleset_id"], $datos["nivel"], $personajeID, $usuarioID);

        // ejecuto la sentencia y devuelvo true si ha ido bien o false si ha fallado
        return $sentencia->execute();
    }

    /**
     * Funcion para borrar un personaje indicado por su id y el id del usuario
     *
     * @param integer $personajeID entero con el id del personaje
     * @param integer $usuarioID entero con el id del usuario
     * @return boolean devuelve true si se ha borrado correctamente o false si no se ha podido borrar
     */
    public function borrarPersonaje(int $personajeID, int $usuarioID):bool {

        // creo la sentencia para borrar de la tabla personajes el personaje que coincida con el id de personaje y id de usuario indicado
        $sentencia = $this->_bd->prepare(
            "DELETE FROM personajes WHERE id = ? AND usuario_id = ?"
        );

        // indico que se va a sustituir la primera ? por el entero con el id de personaje y la segunda ? por el entero con el id de usuario
        $sentencia->bind_param("ii", $personajeID, $usuarioID);

        // devuelvo el resultado de ejecutar la sentencia
        return $sentencia->execute();
    }
}