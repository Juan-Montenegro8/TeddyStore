<?php

class Pedido
{

    private $conexion;

    public function __construct($conexion)
    {

        $this->conexion = $conexion;

    }

    public function crear($usuario, $total)
    {

        $sql = "INSERT INTO pedidos(

            usuario_id,
            total

        )VALUES(?,?)";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([

            $usuario,
            $total

        ]);

        return $this->conexion->lastInsertId();

    }

    public function detalle($pedido, $producto, $cantidad, $precio)
    {

        $sql = "INSERT INTO detalle_pedido(

            pedido_id,
            producto_id,
            cantidad,
            precio,
            subtotal

        )VALUES(?,?,?,?,?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([

            $pedido,
            $producto,
            $cantidad,
            $precio,
            $precio * $cantidad

        ]);

    }

    public function listarPorUsuario($usuario)
    {

        $sql = "SELECT *

            FROM pedidos

            WHERE usuario_id=?

            ORDER BY fecha DESC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$usuario]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function detallePedido($pedido)
    {

        $sql = "SELECT

                d.*,

                p.nombre,

                p.imagen

            FROM detalle_pedido d

            INNER JOIN productos p

                ON d.producto_id=p.id

            WHERE d.pedido_id=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$pedido]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function listarTodos()
    {

        $sql = "SELECT

                p.*,

                u.nombre AS cliente

            FROM pedidos p

            INNER JOIN usuarios u

                ON p.usuario_id=u.id

            ORDER BY p.fecha DESC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function actualizarEstado($id, $estado)
    {

        $sql = "UPDATE pedidos

            SET estado=?

            WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([

            $estado,

            $id

        ]);

    }

}