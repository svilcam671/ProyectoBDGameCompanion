<?php
// cargamos la clase BD
require_once __DIR__ . "/BD.php";

/**
 * Clase catalogo para obtener las razas, clases y rulesets guardados en la base de datos
 */
class Catalogo {

    // propiedad privada con la conexion de la base de datos
    private mysqli $_bd;

    /**
     * Constructor que crea la conexion a la base de datos
     */
    public function __construct() {
        
        $this->_bd = BD::conectar();
    }

    /**
     * Funcion para obtener las razas de la base de datos en un array
     *
     * @return array devuelve un array con las razas guardadas en la base de datos ordenando primero por faccion a la que pertenecen y luego por el nombre de la raza
     */
    public function obtenerRazas(): array {

        // creamos la consulta con query (no lleva parametro) para obtener el id, nombre y faccion de las razas
        $consulta = $this->_bd->query("SELECT id, nombre, faccion FROM razas ORDER BY faccion, nombre");

        // obtenemos un array con todos los datos que ha devuelto la consulta
        return $consulta->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Funcion para obtener las clases de la base de datos en un array
     *
     * @return array devuelve un array con las clases guardadas en la base de datos ordenadas por nombre
     */
    public function obtenerClases(): array {

        // creamos la consulta con query (no lleva parametro) para obtener el id y nombre de las clases
        $consulta = $this->_bd->query("SELECT id, nombre FROM clases ORDER BY nombre");

        // obtenemos un array con todos los datos que ha devuelto la consulta
        return $consulta->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Funcion para obtener un array con los rulesets guardados en la base de datos
     *
     * @return array devuelve un array con los rulesets guardados en la base de datos ordenados por id
     */
    public function obtenerRulesets(): array {

        // creamos la consulta con query (no lleva parametro) para obtener el id y nombre de los rulesets
        $consulta = $this->_bd->query("SELECT id, nombre FROM rulesets ORDER BY id");

        // obtenemos un array con todos los datos que ha devuelto la consulta
        return $consulta->fetch_all(MYSQLI_ASSOC);
    }
}