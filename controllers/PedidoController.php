<?php

require_once __DIR__ . "/../models/Pedido.php";

class PedidoController
{

    private $modelo;

    public function __construct($conexion)
    {

        $this->modelo = new Pedido($conexion);

    }

    public function crear($datos)
    {
        return $this->modelo->crear($datos);
    }

    public function detalle($pedido, $producto, $cantidad, $precio)
    {

        return $this->modelo->detalle(

            $pedido,
            $producto,
            $cantidad,
            $precio

        );

    }

    public function listarPorUsuario($usuario)
    {

        return $this->modelo->listarPorUsuario($usuario);

    }

    public function detallePedido($pedido)
    {

        return $this->modelo->detallePedido($pedido);

    }

    public function listarTodos()
    {

        return $this->modelo->listarTodos();

    }

    public function actualizarEstado($id, $estado)
    {

        return $this->modelo->actualizarEstado(

            $id,

            $estado

        );

    }

    public function buscarPorId($id)
    {
        return $this->modelo->buscarPorId($id);
    }


    public function actualizarPago($id, $paymentId, $estado)
    {
        return $this->modelo->actualizarPago(
            $id,
            $paymentId,
            $estado
        );
    }

}