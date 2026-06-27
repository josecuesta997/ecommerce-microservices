<?php

require_once __DIR__ . '/../helpers/Metrics.php';

class NotificacionController
{
    public function enviar($data)
    {
        if(!isset($data['usuario_id']) || !isset($data['mensaje']))
        {
            Metrics::registrarError(
                'notificaciones-service',
                'Datos incompletos'
            );

            return $this->json([
                "status" => "error",
                "mensaje" => "Datos incompletos"
            ]);
        }

        $registro = [
            "usuario_id" => $data['usuario_id'],
            "mensaje" => $data['mensaje'],
            "fecha" => date("Y-m-d H:i:s")
        ];

        file_put_contents(
            "notificaciones.log",
            json_encode($registro) . PHP_EOL,
            FILE_APPEND
        );

        return $this->json([
            "status" => "ok",
            "mensaje" => "Notificación enviada correctamente",
            "data" => $registro
        ]);
    }

    private function json($data)
    {
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }

        echo json_encode($data);
    }
}