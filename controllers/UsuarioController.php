<?php

require_once __DIR__ . "/../models/Usuario.php";

class UsuarioController
{

    private $modelo;

    public function __construct($conexion)
    {

        $this->modelo = new Usuario($conexion);

    }

    public function registrar($datos)
    {

        return $this->modelo->registrar($datos);

    }

    public function login($email)
    {

        return $this->modelo->login($email);

    }

    public function obtenerPorId($id)
    {

        return $this->modelo->obtenerPorId($id);

    }

    public function actualizarPerfil($datos)
    {

        return $this->modelo->actualizarPerfil($datos);

    }

    public function obtenerPorGoogleId($googleId)
    {
        return $this->modelo->obtenerPorGoogleId($googleId);
    }

    public function registrarGoogle($datos)
    {
        return $this->modelo->registrarGoogle($datos);
    }

    public function crearTokenRecuperacion($usuarioId, $token, $expira)
    {
        return $this->modelo->crearTokenRecuperacion(
            $usuarioId,
            $token,
            $expira
        );
    }

    public function invalidarTokensRecuperacion($usuarioId)
    {
        return $this->modelo->invalidarTokensRecuperacion(
            $usuarioId
        );
    }

    public function buscarPorEmail($email)
    {
        return $this->modelo->buscarPorEmail($email);
    }
}