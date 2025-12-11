<?php
require_once 'config.php';

class Database 
{
    private $pdo;

    public function __construct()
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            
            $this->pdo = new PDO(
                $dsn, 
                DB_USER, 
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    public function findAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function find($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();
        $stmt->closeCursor();
        return $result;
    }

    public function getValue($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchColumn();
    }
    
    public function execute($sql, $params = [])
    {
        return $this->query($sql, $params)->rowCount();
    }
    
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}
?>