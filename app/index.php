<?php
// prueba temporal de los modelos
require_once __DIR__ . '/modelo/Usuario.php';
require_once __DIR__ . '/modelo/Catalogo.php';
require_once __DIR__ . '/modelo/Personaje.php';

$usuarios   = new Usuario();
$catalogo   = new Catalogo();
$personajes = new Personaje();

$sergio = $usuarios->buscarNombre("Sergio");

echo "<pre>";
echo "== Usuario Sergio ==\n";
print_r($sergio);
echo "\n== Razas ==\n";
print_r($catalogo->obtenerRazas());
echo "\n== Clases ==\n";
print_r($catalogo->obtenerClases());
echo "\n== Rulesets ==\n";
print_r($catalogo->obtenerRulesets());
echo "\n== Personajes de Sergio ==\n";
print_r($personajes->obtenerPersonajesUsuario($sergio["id"]));
echo "</pre>";