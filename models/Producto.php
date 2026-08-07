<?php

class Producto
{

    private $conexion;

    public function __construct($conexion)
    {

        $this->conexion = $conexion;

    }

    public function listar()
    {

        $sql = "SELECT * FROM productos";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function listarCategorias()
    {

        $sql = "SELECT * FROM categorias WHERE estado = 1";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function guardar($datos)
    {

        $sql = "INSERT INTO productos(

                    categoria_id,
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    imagen

                )

                VALUES(?,?,?,?,?,?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([

            $datos['categoria'],
            $datos['nombre'],
            $datos['descripcion'],
            $datos['precio'],
            $datos['stock'],
            $datos['imagen']

        ]);

    }

    public function listarAdmin()
    {

        $sql = "SELECT

                p.*,

                c.nombre AS categoria

            FROM productos p

            INNER JOIN categorias c

            ON p.categoria_id=c.id

            ORDER BY p.id DESC";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function eliminar($id)
    {

        $sql = "DELETE FROM productos WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$id]);

    }
    public function buscarPorId($id)
    {

        $sql = "SELECT * FROM productos WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    public function actualizar($datos)
    {

        $sql = "UPDATE productos SET

                categoria_id=?,
                nombre=?,
                descripcion=?,
                precio=?,
                stock=?,
                imagen=?

                WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([

            $datos["categoria"],
            $datos["nombre"],
            $datos["descripcion"],
            $datos["precio"],
            $datos["stock"],
            $datos["imagen"],
            $datos["id"]

        ]);

    }

    public function buscar($texto = "", $categoria = "", $orden = "nombre")
    {

        $sql = "SELECT *
                FROM productos
                WHERE 1=1";

        $parametros = [];

        if ($texto != "") {

            $sql .= " AND nombre LIKE ?";

            $parametros[] = "%" . $texto . "%";

        }

        if ($categoria != "") {

            $sql .= " AND categoria_id=?";

            $parametros[] = $categoria;

        }

        if ($orden == "precio") {

            $sql .= " ORDER BY precio ASC";

        } else {

            $sql .= " ORDER BY nombre ASC";

        }

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute($parametros);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function obtenerPorId($id)
    {

        $sql = "SELECT
                    p.*,
                    p.categoria_id,
                    c.nombre AS categoria
                FROM productos p
                INNER JOIN categorias c
                    ON p.categoria_id = c.id
                WHERE p.id = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    public function relacionados($categoria, $id)
    {

        $sql = "SELECT *
                FROM productos
                WHERE categoria_id=?
                AND id!=?
                LIMIT 4";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$categoria, $id]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function buscarPaginado($texto = "", $categoria = "", $orden = "nombre", $pagina = 1, $limite = 8)
    {

        $inicio = ($pagina - 1) * $limite;

        $sql = "SELECT *
                FROM productos
                WHERE 1=1";

        $parametros = [];

        if ($texto != "") {

            $sql .= " AND nombre LIKE ?";

            $parametros[] = "%" . $texto . "%";

        }

        if ($categoria != "") {

            $sql .= " AND categoria_id=?";

            $parametros[] = $categoria;

        }

        if ($orden == "precio") {

            $sql .= " ORDER BY precio ASC";

        } else {

            $sql .= " ORDER BY nombre ASC";

        }

        $sql .= " LIMIT $inicio,$limite";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute($parametros);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);

    }

    public function totalProductos($texto = "", $categoria = "")
    {

        $sql = "SELECT COUNT(*) total
                FROM productos
                WHERE 1=1";

        $parametros = [];

        if ($texto != "") {

            $sql .= " AND nombre LIKE ?";

            $parametros[] = "%" . $texto . "%";

        }

        if ($categoria != "") {

            $sql .= " AND categoria_id=?";

            $parametros[] = $categoria;

        }

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute($parametros);

        return $consulta->fetch(PDO::FETCH_ASSOC)["total"];

    }

    public function descontarStock($id, $cantidad)
    {

        $sql = "UPDATE productos

            SET stock=stock-?

            WHERE id=?
            AND stock>=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([

            $cantidad,

            $id,

            $cantidad

        ]);

        return $consulta->rowCount();

    }

    public function obtenerPrecio($id)
    {

        $sql = "SELECT precio FROM productos WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

}