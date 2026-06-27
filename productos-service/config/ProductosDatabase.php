<?php
if (!class_exists('ProductosDatabase'))
{
    class ProductosDatabase
    {
        private $host = "localhost";
        private $dbname = "productos_db";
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