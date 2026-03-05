<?php
require_once __DIR__ . '/../../vendor/autoload.php';

// Conexion con pdo, patron singlenton para una sola conexion global 
//Codigo robusto 

class Database{

    private static ?PDO $instance = null;

    private function __construct()
    {
        
    }

    private function __clone()
    {
        
    }

    private function __wakeup(){

    }

    public static function getConnection(): PDO{
        if(self::$instance === null){
            $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
            $dotenv->load();
            $dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER','DB_CHARSET', 'DB_PORT']);

            $dsn = "mysql:host=" . $_ENV['DB_HOST'] 
            . ";port=" . $_ENV['DB_PORT']
            . ";dbname=" . $_ENV['DB_NAME'] 
            . ";charset=" . $_ENV['DB_CHARSET'];

            $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try{
                self::$instance = new PDO(
                    $dsn,
                    $_ENV['DB_USER'],
                    $_ENV['DB_PASSWORD'] ?? '',
                    $options
                );
            }catch(PDOException $e){
                error_log(
                    "[ " . date('Y-m-d H:i:s') .  "] "
                    . "[Database] "
                    . $e->getMessage()
                    . " en " . $e->getFile()
                    . " linea " . $e->getLine() 
                );

                // lanzar excepcion en lugar de null, el error aparecera aqui y no en el modelo
                throw new \RuntimeException(
                    'No se pudo conectar a la Base de datos, revisar el log para mas detalles'
                );
            }
        }
        return self::$instance; // Retorna la instancia, si ya existe se reutiizza
    }

    

}