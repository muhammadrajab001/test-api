<?php
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../config/database.php';
class TaskController {
    public static function index() {
        global $pdo;
        $task = new Task($pdo);
        $tasks = $task->getAll();
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $tasks
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    public static function show($id) {
        global $pdo;
        if (!is_numeric($id)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Некорректный ID задачи'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $task = new Task($pdo);
        $taskData = $task->getById($id);
        if (!$taskData) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Задача не найдена'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $taskData
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    public static function store($data) {
        global $pdo;
        $errors = [];
        if (!isset($data['title']) || trim($data['title']) === '') {
            $errors['title'] = 'Поле title обязательно для заполнения';
        }
        if (isset($data['status'])) {
            $validStatuses = ['pending', 'in_progress', 'completed'];
            if (!in_array($data['status'], $validStatuses)) {
                $errors['status'] = 'Статус должен быть одним из: pending, in_progress, completed';
            }
        }
        if (!empty($errors)) {
            http_response_code(422);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'errors' => $errors
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $task = new Task($pdo);
        $newTask = $task->create($data);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $newTask
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    public static function update($id, $data) {
        global $pdo;
        if (!is_numeric($id)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Некорректный ID задачи'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $errors = [];
        if (isset($data['status'])) {
            $validStatuses = ['pending', 'in_progress', 'completed'];
            if (!in_array($data['status'], $validStatuses)) {
                $errors['status'] = 'Статус должен быть одним из: pending, in_progress, completed';
            }
        }
        if (!empty($errors)) {
            http_response_code(422);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'errors' => $errors
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $task = new Task($pdo);
        $updatedTask = $task->update($id, $data);
        if (!$updatedTask) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Задача не найдена'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $updatedTask
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    public static function destroy($id) {
        global $pdo;
        if (!is_numeric($id)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Некорректный ID задачи'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $task = new Task($pdo);
        $taskData = $task->getById($id);
        if (!$taskData) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'error' => 'Задача не найдена'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        $task->delete($id);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Задача успешно удалена'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}