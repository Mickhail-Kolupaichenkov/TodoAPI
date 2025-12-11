<?php
require_once 'Database.php';

class Task
{
    private $db;
    
    public function __construct()
    {
        $this->db = new Database();
    }
    
    public function create($title, $description, $status = 'pending')
    {
        if (empty(trim($title))) {
            throw new Exception("Title cannot be empty");
        }
        
        $sql = "INSERT INTO tasks (title, description, status, created_at) 
                VALUES (?, ?, ?, NOW())";
        
        $this->db->execute($sql, [$title, $description, $status]);
        return $this->db->lastInsertId();
    }
    
    public function getAll()
    {
        return $this->db->findAll("SELECT * FROM tasks ORDER BY created_at DESC");
    }
    
    public function getById($id)
    {
        return $this->db->find("SELECT * FROM tasks WHERE id = ?", [$id]);
    }
    
    public function update($id, $data)
    {
        if (isset($data['title']) && empty(trim($data['title']))) {
            throw new Exception("Title cannot be empty");
        }
        
        $fields = [];
        $params = [];
        
        if (isset($data['title'])) {
            $fields[] = "title = ?";
            $params[] = $data['title'];
        }
        
        if (isset($data['description'])) {
            $fields[] = "description = ?";
            $params[] = $data['description'];
        }
        
        if (isset($data['status'])) {
            $fields[] = "status = ?";
            $params[] = $data['status'];
        }
        
        if (empty($fields)) {
            return 0; 
        }
        
        $params[] = $id;
        $sql = "UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params);
    }
    
    public function delete($id)
    {
        return $this->db->execute("DELETE FROM tasks WHERE id = ?", [$id]);
    }
}
?>