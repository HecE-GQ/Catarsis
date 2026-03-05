<?php
require_once __DIR__ . '/../config/Database.php';
//Modelo 
class Post{

    private PDO $db;
    //Conexion global de la bd 
    private function __construct()
    {
        $this->db = Database::getConnection();
    }

    //Obtener posts por id

    public function getById(){

    }

    // Obtener 

}