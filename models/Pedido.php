<?php

class Pedido
{

    private $conexion;

    public function __construct($conexion)
    {

        $this->conexion = $conexion;

    }

    public function crear($datos)
    {
        $this->conexion->beginTransaction();
        try {
            $sql = "INSERT INTO pedidos(
        usuario_id,
        nombre_completo,
        correo,
        celular,
        departamento_id,
        municipio_id,
        barrio,
        direccion,
        observaciones,
        subtotal,
        envio,
        total,
        estado,
        mercadopago_payment_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $consulta = $this->conexion->prepare($sql);

            $consulta->execute([
                $datos["usuario_id"],
                $datos["nombre_completo"],
                $datos["correo"],
                $datos["celular"],
                $datos["departamento_id"],
                $datos["municipio_id"],
                $datos["barrio"],
                $datos["direccion"],
                $datos["observaciones"],
                $datos["subtotal"],
                $datos["envio"],
                $datos["total"],
                "Pendiente",
                $datos["mercadopago_payment_id"]
            ]);

            return $this->conexion->lastInsertId();
        } catch (Exception $e) {
            $this->conexion->rollback();
            throw $e;
        }
    }

    public function detalle($pedido, $producto, $cantidad, $precio)
    {

        $this->conexion->beginTransaction();

        try {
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
            $conexion->commit();

        } catch (Exception $e) {

            $this->conexion->rollBack();

            throw $e;
        }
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

    public function buscarPorId($id)
    {
        $sql = "SELECT *
            FROM pedidos
            WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }


    public function actualizarPago($id, $paymentId, $estado)
    {
        $sql = "UPDATE pedidos
            SET mercadopago_payment_id=?,
                estado=?
            WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $paymentId,
            $estado,
            $id
        ]);
    }

}