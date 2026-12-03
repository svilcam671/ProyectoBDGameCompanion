<?php

/**
 * Funcion que muestra una pagina de error con el mensaje indicado
 *
 * @param string $mensaje cadena con el mensaje de error que se muestra
 * @return void
 */
function paginaError(string $mensaje) {

    // envio la cabecera http de pagina no encontrada
    header("HTTP/1.0 404 $mensaje");

    inicioCabecera("Error");
    finCabecera();
    inicioCuerpo();
    ?>
        <h2>Error</h2>
        <p><?php echo $mensaje ?></p>
        <a class="boton" href="/index.php">Ir a la página principal</a>
    <?php
    finCuerpo();
}

/**
 * Funcion que abre el html y el head de la pagina con el titulo y la hoja de estilos
 *
 * @param string $titulo cadena con el titulo de la pestaña del navegador
 * @return void
 */
function inicioCabecera(string $titulo) {
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">
        <title><?php echo $titulo ?> - Game Companion</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="/css/base.css">
    <?php
}

/**
 * Funcion que cierra el head de la pagina
 *
 * @return void
 */
function finCabecera() {
    ?>
    </head>
<?php
}

/**
 * Funcion que abre el body con la cabecera (nombre de la aplicacion y login), el menu de navegacion y el contenedor del contenido
 *
 * @return void
 */
function inicioCuerpo() {

    // uso el objeto acceso creado en cabecera.php para saber si hay un usuario conectado
    global $acceso;

?>

    <body>
        <div id="documento">
            <header>
                <div class="contenedor">

                    <a href="/index.php" id="titulo">Game Companion</a>

                    <div id="barraLogin">
                        <?php
                            // si hay un usuario conectado muestro su nombre y el enlace para cerrar sesion
                            if ($acceso->hayUsuario()) {
                                ?>
                                <span>Hola, <?php echo htmlspecialchars($acceso->getNick()) ?></span>
                                <a href="/aplicacion/acceso/loggout.php">Cerrar sesión</a>
                                <?php
                            }
                            else {
                                // si no muestro los enlaces para iniciar sesion y registrarse
                                ?>
                                <a href="/aplicacion/acceso/login.php">Iniciar sesión</a>
                                <a href="/aplicacion/acceso/registro.php">Registrarse</a>
                                <?php
                            }
                        ?>
                    </div>

                </div>
            </header>

            <nav id="barraMenu">
                <div class="contenedor">
                    <a href="/index.php">Inicio</a>
                    <?php
                        // si hay un usuario conectado muestro el enlace a sus personajes
                        if ($acceso->hayUsuario()) {
                            ?><a href="/aplicacion/personajes/index.php">Mis personajes</a><?php
                        }
                    ?>
                </div>
            </nav>

            <div id="contenido" class="contenedor">
    <?php
}

/**
 * Funcion que cierra el contenedor del contenido, añade el pie y cierra el html
 *
 * @return void
 */
function finCuerpo() {
    ?>
            </div>
            <footer>
                &copy; Game Companion - Sergio Vilchez
            </footer>
        </div>
    </body>

    </html>
<?php
}
