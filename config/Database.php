<?php
class Database{
    private string $host = 'localhost';
    private string $db = 'pasteleria_db';
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function conectar(): PDO{
        try{
            $dns = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
            return new PDO($dns, $this->username, $this->password,[
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
    
        }catch(PDOException $e){
            die('erros de conexion a la base de datos: '. $e->getMessage());
        }

    }
}

?> 