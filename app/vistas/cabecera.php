<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Game Companion</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">Game Companion</a>

        <div id="barraLogin">
            <?php
                // si hay un usuario conectado muestro su nombre y el enlace para cerrar sesion
                if ($acceso->hayUsuario()) {
                    ?>
                    Bienvenido, <?php echo htmlspecialchars($acceso->getNick()) ?>
                    <a href="index.php?accion=logout">Cerrar sesión</a>
                    <?php
                }
                else {
                    ?>
                    <a href="index.php?accion=login">Iniciar sesión</a>
                    <a href="index.php?accion=registro">Registrarse</a>
                    <?php
                }
            ?>
        </div>
    </header>

    <main>