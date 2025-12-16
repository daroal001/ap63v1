<?php
class armeria {
    private $id;
    private $nombre;
    private $precio;

    public function __construct($id, $nombre, $precio) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    // Getters para acceder a las propiedades
    public function getId() {
        return $this->id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getPrecio() {
        return $this->precio;
    }

}

class Gestor_de_armas {
    private $productos = [];

    // Método para agregar un nuevo producto al array
    public function agregar(armeria $arma) {
        $this->armas[$arma->getId()] = $arma;
    }

    // Método para actualizar un producto existente por su ID
    public function actualizar($id, $nuevoNombre, $nuevoPrecio) {
        if (isset($this->productos[$id])) {
            $this->armas[$id]->setNombre($nuevoNombre);
            $this->armas[$id]->setPrecio($nuevoPrecio);
            return true;
        }
        return false; // No se encontró el producto
    }

    // Método para eliminar un producto por su ID
    public function eliminar($id) {
        if (isset($this->armas[$id])) {
            unset($this->armas[$id]);
            return true;
        }
        return false;
    }

    // Método para listar todos los productos almacenados
    public function listar() {
        // Devolvemos los valores del array, que son objetos arma
        return array_values($this->armas);
    }
}


?>