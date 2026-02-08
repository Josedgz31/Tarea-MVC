<?php
require_once __DIR__ . '/../models/Producto.php';

class ProductoController {

    public function index() {
        $producto = new Producto();
        $productos = $producto->obtenerTodos();

        require_once __DIR__ . '/../views/productos/index.php';
    }
}
