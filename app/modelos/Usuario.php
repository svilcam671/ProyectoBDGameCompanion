<?php

// cargamos la clase BD
require_once __DIR__ . "/BD.php";

/**
 * Clase usuario para la gestion de usuarios de la base de datos
 */
class Usuario {

    // propiedad privada con la conexion de la base de datos
    private mysqli $_bd;

    /**
     * Constructor que crea la conexion a la base de datos
     */
    public function __construct() {
        
        $this->_bd = BD::conectar();

    }

    /**
     * Funcion para buscar usuarios por su nombre de usuario en la base de datos
     *
     * @param string $nombre recibe una cadena con el nombre de usuario
     * @return array|null devuelve un array con los usuarios encontrados o null
     */
    public function buscarNombre(string $nombre): ?array {

        // creamos una sentencia para buscar todas las filas de la tabla usuarios donde coincida el nombre
        $sentencia = $this->_bd->prepare("SELECT * FROM usuarios WHERE nombre = ?");

        // indicamos que se sustituye el parametro ? por el string que llega como parametro
        $sentencia->bind_param("s", $nombre);

        // ejecutamos la sentencia
        $sentencia->execute();

        // recuperamos el resultado
        $consulta = $sentencia->get_result();

        // guardamos el resultado de la consulta en un array asociativo
        $fila = $consulta->fetch_assoc();

        // devolvemos el resultado
        return $fila;
    }

    /**
     * Comprueba que existe un usuario con ese nombre y que la contraseña es correcta
     *
     * @param string $nombre nombre de usuario
     * @param string $contrasenia contraseña sin cifrar que llega del formulario
     * @return boolean true si existe el usuario y la contraseña es correcta, false en otro caso
     */
    public function esValido(string $nombre, string $contrasenia): bool {
        $usuario = $this->buscarNombre($nombre);

        if ($usuario === null)
            return false;

        if (!password_verify($contrasenia, $usuario["password_hash"]))
            return false;

        return true;
    }

    /**
     * Funcion para comprobar que existe un usuario, comprobando que exista el nombre o el email en la base de datos
     *
     * @param string $nombre cadena con el nombre de usuario
     * @param string $email cadena con el email del usuario
     * @return boolean devuelve true si se encuentra un usuario que coincida o false si no
     */
    public function existe(string $nombre, string $email): bool {

        // creamos la sentencia para buscar el usuario si coincide el nombre o el email
        $sentencia = $this->_bd->prepare("SELECT id FROM usuarios WHERE nombre = ? OR email = ?");

        // sustituimos el primer ? por el nombre y el segundo ? por el email
        $sentencia->bind_param("ss", $nombre, $email);

        // ejecutamos la sentencia
        $sentencia->execute();

        // recuperamos el resultado
        $consulta = $sentencia->get_result();

        // devolvemos el resultado, true si el numero de filas que se devuelve de la consulta es mayor que 0, false de lo contrario
        return $consulta->num_rows > 0;

    }

    /**
     * Funcion para crear un nuevo usuario en la base de datos
     *
     * @param string $nombre cadena con el nombre del usuario
     * @param string $email cadena con email del usuario
     * @param string $contrasenia cadena con la contraseña del usuario
     * @return boolean devolvemos true si se ha podido crear el usuario correctamente, false de lo contrario
     */
    public function crear(string $nombre, string $email, string $contrasenia): bool {

        // creamos el hash de la contraseña
        $hash = password_hash($contrasenia, PASSWORD_DEFAULT);

        // creamos la sentencia para inserta el usuario en la base de datos con los datos 
        $sentencia = $this->_bd->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?,?,?)");

        // sustituimos los ? en orden por el nombre, email y hash
        $sentencia->bind_param("sss", $nombre, $email, $hash);

        // ejecutamos la sentencia y devolvemos true si es correcta o false si ha habido algun problema
        return $sentencia->execute();

    }

}