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

    public function obtenerPorGoogleId($googleId)
    {
        $sql = "SELECT *
            FROM usuarios
            WHERE google_id=?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$googleId]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function registrarGoogle($datos)
    {
        $sql = "INSERT INTO usuarios(
                nombre,
                email,
                google_id,
                password
            )
            VALUES(?,?,?,?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $datos["nombre"],
            $datos["email"],
            $datos["google_id"],
            $datos["password"]
        ]);
    }

    public function crearTokenRecuperacion($usuarioId, $token, $expira)
    {
        $sql = "INSERT INTO recuperacion_password(
                usuario_id,
                token,
                expira
            )
            VALUES (?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $usuarioId,
            $token,
            $expira
        ]);
    }

    public function invalidarTokensRecuperacion($usuarioId)
    {
        $sql = "UPDATE recuperacion_password
            SET usado = 1
            WHERE usuario_id = ?
            AND usado = 0";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $usuarioId
        ]);
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT
                id,
                nombre,
                email
            FROM usuarios
            WHERE email = ?";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute([$email]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

}