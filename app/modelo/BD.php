<?php

/**
 * Clase BD para la conexion a la base de datos
 */
class BD {

    // guarda la conexion a la bd de forma static para que sea de toda la clase y no de cada objeto. Puede ser null por eso ?
    private static ?mysqli $_conexion = null;

    // se llama sin crear un objeto, la primera llamada crea la conexion, las siguientes devuelven la misma
    public static function conectar(): mysqli {

        if (self::$_conexion === null) {

            // quitamos las excepciones de mysql para controlarlos con connect_errno
            mysqli_report(MYSQLI_REPORT_OFF);

            // abrimos la conexion recuperando los datos de las variables del docker-compose.yaml
            $conexion = new mysqli(

                getenv("DB_HOST"),
                getenv("DB_USER"),
                getenv("DB_PASSWORD"),
                getenv("DB_NAME"),

            );
        
            // si la conexion da error mostramos el numero y mensaje de error y paramos con exit
            if ($conexion->connect_errno) {

                echo "ERROR al conectar nº {$conexion->connect_errno}: {$conexion->connect_errno}";
                exit;
            }

            // ponemos la conexion con utf8
            $conexion->set_charset("utf8mb4");

            self::$_conexion = $conexion;

        }

        // devolvemos la conexion
        return self::$_conexion;

    }
}