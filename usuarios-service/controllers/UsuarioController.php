<?php

require_once __DIR__ . '/../config/UsuariosDatabase.php';
require_once __DIR__ . '/../helpers/Metrics.php';

class UsuarioController
{
    // REGISTRO
    public function registro($data)
    {
        $db = new UsuariosDatabase();
        $conn = $db->connect();

        $sql = "INSERT INTO usuarios (nombre, email, password)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);

        try
        {
            $stmt->execute([
                $data['nombre'],
                $data['email'],
                password_hash($data['password'], PASSWORD_DEFAULT)
            ]);
        }
        catch(Exception $e)
        {
            Metrics::registrarError(
                'usuarios-service',
                'Error registrando usuario'
            );

            return $this->json([
                "error" => "No fue posible registrar el usuario"
            ]);
        }

        return $this->json([
            "status" => "ok",
            "mensaje" => "Usuario registrado"
        ]);
    }

    // LOGIN
    public function login($data)
    {
        $db = new UsuariosDatabase();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$data['email']]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$usuario)
        {
            Metrics::registrarError('usuarios-service', 'Usuario incorrecto');

            return $this->json([
                "error" => "Usuario no encontrado"
            ]);
        }

        if(!password_verify($data['password'], $usuario['password']))
        {
            Metrics::registrarError('usuarios-service', 'Contraseña incorrecta');

            return $this->json([
                "error" => "Contraseña incorrecta"
            ]);
        }

        return $this->json([
            "status" => "ok",
            "mensaje" => "Login exitoso",
            "usuario_id" => $usuario['id']
        ]);
    }

    // PERFIL
    public function perfil($id)
    {
        $db = new UsuariosDatabase();
        $conn = $db->connect();

        $stmt = $conn->prepare(
            "SELECT id, nombre, email FROM usuarios WHERE id = ?"
        );

        $stmt->execute([$id]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$usuario)
        {
            Metrics::registrarError('usuarios-service', 'Usuario no encontrado');

            return $this->json([
                "error" => "Usuario no encontrado"
            ]);
        }

        return $this->json($usuario);
    }

    // LISTAR
    public function listar()
    {
        $db = new UsuariosDatabase();
        $conn = $db->connect();

        $stmt = $conn->query(
            "SELECT id, nombre, email FROM usuarios"
        );

        return $this->json(
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    private function json($data)
    {
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }

        echo json_encode($data);
    }
}