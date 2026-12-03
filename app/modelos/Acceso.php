<?php

/**
 * Clase acceso para guardar en la sesion el usuario que ha iniciado sesion y recuperarlo en cada pagina
 */
class Acceso {

    // propiedades privadas con si hay un usuario validado, su id y su nombre de usuario
    private $_validado;
    private $_id;
    private $_nick;

    /**
     * Constructor que inicializa las propiedades y recoge de la sesion el usuario conectado si lo hay
     */
    public function __construct() {

        $this->_validado = false;
        $this->_id = 0;
        $this->_nick = "";

        // recupero el usuario de la sesion
        $this->recogerDeSesion();
    }

    /**
     * Funcion privada para guardar en la sesion los datos del usuario
     *
     * @return boolean devuelve true si se ha podido guardar en la sesion, false si no hay sesion iniciada
     */
    private function escribirASesion(): bool {

        // si no se ha iniciado la sesion no puedo guardar nada
        if (!isset($_SESSION))
            return false;

        // si el usuario esta validado guardo sus datos, si no solo indico que no esta validado
        if ($this->_validado) {
            $_SESSION["acceso"]["validado"] = true;
            $_SESSION["acceso"]["id"] = $this->_id;
            $_SESSION["acceso"]["nick"] = $this->_nick;
        }
        else {
            $_SESSION["acceso"]["validado"] = false;
        }

        return true;
    }

    /**
     * Funcion privada para recoger de la sesion los datos del usuario conectado
     *
     * @return boolean devuelve true cuando ha terminado de recoger los datos
     */
    private function recogerDeSesion(): bool {

        // si no hay datos en la sesion o el usuario no esta validado lo marco como no validado
        if (!isset($_SESSION) ||
            !isset($_SESSION["acceso"]) ||
            !isset($_SESSION["acceso"]["validado"]) ||
            $_SESSION["acceso"]["validado"] == false) {

            $this->_validado = false;
        }
        else {
            // si esta validado recojo su id y su nombre de usuario
            $this->_validado = true;
            $this->_id = $_SESSION["acceso"]["id"];
            $this->_nick = $_SESSION["acceso"]["nick"];
        }

        return true;
    }

    /**
     * Funcion para registrar en la sesion el usuario que ha iniciado sesion
     *
     * @param integer $id entero con el id del usuario en la base de datos
     * @param string $nick cadena con el nombre de usuario
     * @return boolean devuelve true si se ha podido guardar en la sesion, false de lo contrario
     */
    public function registrarUsuario(int $id, string $nick): bool {

        // solo lo marco como validado si llega un nombre y un id correctos
        if ($nick == "" || $id <= 0)
            $this->_validado = false;
        else
            $this->_validado = true;

        $this->_id = $id;
        $this->_nick = $nick;

        // guardo los datos en la sesion
        if (!$this->escribirASesion())
            return false;

        return true;
    }

    /**
     * Funcion para quitar el usuario de la sesion cuando cierra sesion
     *
     * @return boolean devuelve true si se ha podido quitar, false de lo contrario
     */
    public function quitarRegistroUsuario(): bool {

        // marco el usuario como no validado y lo guardo en la sesion
        $this->_validado = false;
        if (!$this->escribirASesion())
            return false;

        return true;
    }

    /**
     * Funcion para saber si hay un usuario conectado
     *
     * @return boolean devuelve true si hay un usuario conectado, false si no
     */
    public function hayUsuario(): bool {

        return $this->_validado;
    }

    /**
     * Funcion para obtener el id del usuario conectado
     *
     * @return integer|false devuelve el id del usuario o false si no hay usuario conectado
     */
    public function getId(): int|false {

        if (!$this->hayUsuario())
            return false;

        return $this->_id;
    }

    /**
     * Funcion para obtener el nombre de usuario del usuario conectado
     *
     * @return string|false devuelve el nombre de usuario o false si no hay usuario conectado
     */
    public function getNick(): string|false {

        if (!$this->hayUsuario())
            return false;

        return $this->_nick;
    }

    /**
     * Metodo magico get, lo redefino para que de error si se intenta leer una propiedad que no existe
     *
     * @param string $name nombre de la propiedad
     * @return mixed
     */
    public function __get(string $name): mixed {
        throw new Exception("No existe la propiedad $name");
    }

    /**
     * Metodo magico set, lo redefino para que de error si se intenta dar valor a una propiedad que no existe
     *
     * @param string $name nombre de la propiedad
     * @param mixed $value valor que se quiere asignar
     * @return void
     */
    public function __set(string $name, mixed $value): void {
        throw new Exception("No existe la propiedad $name por lo que no se puede asignar el valor");
    }

    /**
     * Metodo magico isset, devuelvo false para que no se pueda comprobar ninguna propiedad desde fuera
     *
     * @param string $name nombre de la propiedad
     * @return boolean
     */
    public function __isset(string $name): bool {
        return false;
    }

    /**
     * Metodo magico unset, lo redefino para que de error si se intenta quitar una propiedad
     *
     * @param string $name nombre de la propiedad
     * @return void
     */
    public function __unset(string $name): void {
        throw new Exception("No existe la propiedad $name");
    }
}
