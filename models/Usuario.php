<?php

class Usuario
{

    private $conexion;

    public function __construct($conexion)
    {

        $this->conexion = $conexion;

    }

    public function registrar($datos)
    {

        $sql = "INSERT INTO usuarios(

            nombre,
            email,
            password

        )VALUES(?,?,?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([

            $datos["nombre"],
            $datos["email"],
            password_hash($datos["password"], PASSWORD_DEFAULT)

        ]);

    }

    public function login($email)
    {

        $sql = "SELECT * FROM usuarios WHERE email=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$email]);

        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    public function obtenerPorId($id)
    {

        $sql = "SELECT

                    id,
                    nombre,
                    email,
                    telefono,
                    ciudad,
                    direccion

                FROM usuarios

                WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);

    }

    public function actualizarPerfil($datos)
    {

        $sql = "UPDATE usuarios SET

                    nombre=?,
                    telefono=?,
                    ciudad=?,
                    direccion=?

                WHERE id=?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([

            $datos["nombre"],
            $datos["telefono"],
            $datos["ciudad"],
            $datos["direccion"],
            $datos["id"]

        ]);

    }

}