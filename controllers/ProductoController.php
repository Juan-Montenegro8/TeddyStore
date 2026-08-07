<?php

require_once __DIR__ . "/../models/Producto.php";

class ProductoController
{

    private $modelo;

    public function __construct($conexion)
    {

        $this->modelo = new Producto($conexion);

    }

    public function listar()
    {

        return $this->modelo->listar();

    }
    public function categorias()
    {

        return $this->modelo->listarCategorias();

    }

    public function guardar($datos)
    {

        return $this->modelo->guardar($datos);

    }
    public function listarAdmin()
    {

        return $this->modelo->listarAdmin();

    }
    public function eliminar($id)
    {

        return $this->modelo->eliminar($id);

    }

    public function buscarPorId($id)
    {

        return $this->modelo->buscarPorId($id);

    }

    public function actualizar($datos)
    {

        return $this->modelo->actualizar($datos);

    }

    public function buscar($texto = "", $categoria = "", $orden = "nombre")
    {

        return $this->modelo->buscar($texto, $categoria, $orden);

    }

    public function obtenerPorId($id)
    {

        return $this->modelo->obtenerPorId($id);

    }

    public function relacionados($categoria, $id)
    {

        return $this->modelo->relacionados($categoria, $id);

    }

    public function buscarPaginado($texto, $categoria, $orden, $pagina)
    {

        return $this->modelo->buscarPaginado($texto, $categoria, $orden, $pagina);

    }

    public function totalProductos($texto, $categoria)
    {

        return $this->modelo->totalProductos($texto, $categoria);

    }

    public function descontarStock($id, $cantidad)
    {

        return $this->modelo->descontarStock(

            $id,

            $cantidad

        );

    }

    public function obtenerPrecio($id)
    {

        return $this->modelo->obtenerPrecio($id);

    }

}