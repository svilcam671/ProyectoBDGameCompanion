<?php

require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Acceso.php';
require_once __DIR__ . '/../librerias/validacion.php';

class AutenticacionControlador {

    public function login(): void {
        $acceso = new Acceso();

        // variable para guardar el error en caso de fallo al iniciar sesion
        $error = "";

        // variable para guardar el usuario que llega del formulario
        $usuario = "";

        // compruebo que llega la peticion del formulario de inicio de sesion
        if (isset($_POST["login"])) {

            $usuario = isset($_POST["usuario"]) ? trim($_POST["usuario"]) : "";
            $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

            $modelo = new Usuario();

            // si el usuario existe y la contraseña es correcta
            if ($modelo->esValido($usuario, $contrasena)) {

                // recupero los datos del usuario para guardar su id y su nombre en la sesion
                $datos = $modelo->buscarNombre($usuario);
                $acceso->registrarUsuario($datos["id"], $datos["nombre"]);

                header("Location: index.php?accion=personajes");
                exit;
            }
            else {
                $error = "* Usuario o contraseña no válidos";
            }
        }

        require __DIR__ . '/../vistas/login.php';
    }

    public function registro(): void {
        $acceso = new Acceso();

        $error = "";
        $nombre = "";
        $email = "";

        // compruebo que llega la peticion del formulario de registro
        if (isset($_POST["registrar"])) {

            $nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
            $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
            $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

            $modelo = new Usuario();

            if ($nombre == "" || !validaCadena($nombre, 50, "")) {
                $error = "* El nombre es obligatorio y no puede tener más de 50 caracteres";
            }
            else if (!validaEmail($email, "")) {
                $error = "* El email no es válido";
            }
            else if (mb_strlen($contrasena) < 4) {
                $error = "* La contraseña debe tener al menos 4 caracteres";
            }
            else if ($modelo->existe($nombre, $email)) {
                $error = "* Ese nombre de usuario o email ya está registrado";
            }
            else {
                // todo correcto: creo el usuario y le mando al login
                $modelo->crear($nombre, $email, $contrasena);

                header("Location: index.php?accion=login");
                exit;
            }
        }

        require __DIR__ . '/../vistas/registro.php';
    }

    public function logout(): void {
        $acceso = new Acceso();

        // quito el usuario que esta actualmente conectado
        $acceso->quitarRegistroUsuario();

        header("Location: index.php?accion=login");
        exit;
    }
}