<?php
class Acceso {

    // Variables de instancia
    private $_validado;
    private $_id;
    private $_nick;

    // Constructor
    public function __construct() {

        $this->_validado = false;
        $this->_id = 0;
        $this->_nick = "";

        $this->recogerDeSesion();
    }

    /**
     * Funcion privada para guardar la información en la sesión
     *
     * @return boolean Devuelve true si se ha podido hacer. False en cualquier otro caso
     */
    private function escribirASesion(): bool
    {
        if (!isset($_SESSION))
            return false;

        if ($this->_validado)
        {
            $_SESSION["acceso"]["validado"] = true;
            $_SESSION["acceso"]["id"] = $this->_id;
            $_SESSION["acceso"]["nick"] = $this->_nick;
        }
        else
        {
            $_SESSION["acceso"]["validado"] = false;
        }

        return true;
    }

    /**
     * Función privada que recoge la información de la sesión
     *
     * @return boolean Devuelve true si se ha podido recoger
     */
    private function recogerDeSesion(): bool
    {
        if (!isset($_SESSION) ||
            !isset($_SESSION["acceso"]) ||
            !isset($_SESSION["acceso"]["validado"]) ||
            $_SESSION["acceso"]["validado"] == false)
        {
            $this->_validado = false;
        }
        else
        {
            $this->_validado = true;
            $this->_id = $_SESSION["acceso"]["id"];
            $this->_nick = $_SESSION["acceso"]["nick"];
        }

        return true;
    }

    /**
     * Registra un usuario en la aplicación. Almacena los valores en las
     * propiedades y en la sesión.
     *
     * @param integer $id id del usuario en la base de datos
     * @param string $nick nombre de usuario
     * @return boolean Devuelve true si ha podido registrar el usuario
     */
    public function registrarUsuario(int $id, string $nick): bool
    {
        if ($nick == "" || $id <= 0)
            $this->_validado = false;
        else
            $this->_validado = true;

        $this->_id = $id;
        $this->_nick = $nick;

        if (!$this->escribirASesion())
            return false;

        return true;
    }

    /**
     * Elimina la información de registro de un usuario
     *
     * @return boolean Devuelve true si ha podido hacerlo
     */
    public function quitarRegistroUsuario(): bool {
        $this->_validado = false;
        if (!$this->escribirASesion())
            return false;

        return true;
    }

    /**
     * Función que devuelve si hay o no un usuario registrado
     *
     * @return boolean Devuelve true si hay usuario registrado. False en caso contrario
     */
    public function hayUsuario(): bool {
        return $this->_validado;
    }

    /**
     * Devuelve el id del usuario registrado o false si no hay usuario
     *
     * @return integer|false
     */
    public function getId(): int|false
    {
        if (!$this->hayUsuario())
            return false;

        return $this->_id;
    }

    /**
     * Devuelve el nick del usuario registrado o false si no hay usuario
     *
     * @return string|false
     */
    public function getNick(): string|false
    {
        if (!$this->hayUsuario())
            return false;

        return $this->_nick;
    }

    public function __get(string $name): mixed {
        throw new Exception("No existe la propiedad $name");
    }

    public function __set(string $name, mixed $value): void {
        throw new Exception("No existe la propiedad $name por lo que no se puede asignar el valor");
    }

    public function __isset(string $name): bool {
        return false;
    }

    public function __unset(string $name): void {
        throw new Exception("No existe la propiedad $name");
    }
}