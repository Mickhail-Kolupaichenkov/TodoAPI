<?php
require_once 'Task.php';

class TaskController
{
    private $task;
    
    public function __construct()
    {
        $this->task = new Task();
    }
    
    public function handleRequest()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $_SERVER['REQUEST_URI'];
        
        $pathParts = explode('/', trim($path, '/'));

        if ($pathParts[0] === 'tasks' || $pathParts[0] === 'index.php') {
            if ($pathParts[0] === 'index.php') {
                array_shift($pathParts);
            }
            
            try {
                switch ($method) {
                    case 'GET':
                        $this->handleGet($pathParts);
                        break;
                    case 'POST':
                        $this->handlePost();
                        break;
                    case 'PUT':
                        $this->handlePut($pathParts);
                        break;
                    case 'DELETE':
                        $this->handleDelete($pathParts);
                        break;
                    default:
                        $this->sendResponse(405, ['error' => 'Method not allowed']);
                }
            } catch (Exception $e) {
                $this->sendResponse(400, ['error' => $e->getMessage()]);
            }
        } else {
            $this->sendResponse(404, ['error' => 'Endpoint not found']);
        }
    }
    
    private function handleGet($pathParts)
    {
        if (count($pathParts) === 1) {
            $tasks = $this->task->getAll();
            $this->sendResponse(200, $tasks);
        }
        elseif (count($pathParts) === 2 && is_numeric($pathParts[1])) {
            $task = $this->task->getById($pathParts[1]);
            if ($task) {
                $this->sendResponse(200, $task);
            } else {
                $this->sendResponse(404, ['error' => 'Task not found']);
            }
        } else {
            $this->sendResponse(404, ['error' => 'Invalid endpoint']);
        }
    }
    
    private function handlePost()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $this->sendResponse(400, ['error' => 'Invalid JSON data']);
            return;
        }
        
        if (empty($input['title'])) {
            $this->sendResponse(400, ['error' => 'Title is required']);
            return;
        }
        
        $title = $input['title'] ?? '';
        $description = $input['description'] ?? '';
        $status = $input['status'] ?? 'pending';
        
        $id = $this->task->create($title, $description, $status);
        $this->sendResponse(201, [
            'message' => 'Task created successfully',
            'id' => $id
        ]);
    }
    
    private function handlePut($pathParts)
    {
        if (count($pathParts) !== 2 || !is_numeric($pathParts[1])) {
            $this->sendResponse(404, ['error' => 'Invalid endpoint']);
            return;
        }
        
        $id = $pathParts[1];
        
        $existingTask = $this->task->getById($id);
        if (!$existingTask) {
            $this->sendResponse(404, ['error' => 'Task not found']);
            return;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $this->sendResponse(400, ['error' => 'Invalid JSON data']);
            return;
        }
        
        $updated = $this->task->update($id, $input);
        $this->sendResponse(200, [
            'message' => 'Task updated successfully',
            'affected_rows' => $updated
        ]);
    }
    
    private function handleDelete($pathParts)
    {
        if (count($pathParts) !== 2 || !is_numeric($pathParts[1])) {
            $this->sendResponse(404, ['error' => 'Invalid endpoint']);
            return;
        }
        
        $id = $pathParts[1];
        
        $existingTask = $this->task->getById($id);
        if (!$existingTask) {
            $this->sendResponse(404, ['error' => 'Task not found']);
            return;
        }
        
        $deleted = $this->task->delete($id);
        $this->sendResponse(200, [
            'message' => 'Task deleted successfully',
            'affected_rows' => $deleted
        ]);
    }
    
    private function sendResponse($statusCode, $data)
    {
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }
}
?>