<?php
if (!class_exists('PedidosDatabase'))
{
    class PedidosDatabase
    {
        private $host = "localhost";
        private $dbname = "pedidos_db";
        private $user = "microservicios";
        private $password = "123456";

        public function connect()
        {
            try
            {
                $pdo = new PDO(
                    "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                    $this->user,
                    $this->password
                );

                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                return $pdo;
            }
            catch(PDOException $e)
            {
                die("Error de conexión: " . $e->getMessage());
            }
        }
    }
}