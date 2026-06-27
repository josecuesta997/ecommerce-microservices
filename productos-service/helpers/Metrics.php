<?php
if (!class_exists('Metrics'))
{
    class Metrics
    {
        public static function registrarLatencia(
            $servicio,
            $latencia
        )
        {
            file_put_contents(
                __DIR__ . '/../metricas.log',
                date('Y-m-d H:i:s')
                . " | {$servicio}"
                . " | {$latencia} ms"
                . PHP_EOL,
                FILE_APPEND
            );
        }

        public static function registrarError(
            $servicio,
            $mensaje
        )
        {
            file_put_contents(
                __DIR__ . '/../errores.log',
                date('Y-m-d H:i:s')
                . " | {$servicio}"
                . " | {$mensaje}"
                . PHP_EOL,
                FILE_APPEND
            );
        }
    }
}