<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require_once __DIR__ . '/controllers/TaskController.php';
$method = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];
error_log("Full URI: " . $requestUri);
$basePath = '/task-api';
if (strpos($requestUri, $basePath) === 0) {
    $path = substr($requestUri, strlen($basePath));
} else {
    $path = $requestUri;
}
$path = strtok($path, '?');
$path = trim($path, '/');
$parts = empty($path) ? [] : explode('/', $path);
$resource = $parts[0] ?? '';
$id = isset($parts[1]) && is_numeric($parts[1]) ? (int)$parts[1] : null;
$input = [];
if ($method === 'POST' || $method === 'PUT') {
    $rawInput = file_get_contents('php://input');
    if (!empty($rawInput)) {
        $input = json_decode($rawInput, true) ?? [];
    }
    if ($method === 'POST' && empty($input)) {
        $input = $_POST;
    }
}
if ($resource === 'tasks') {
    switch ($method) {
        case 'GET':
            if ($id) {
                TaskController::show($id);
            } else {
                TaskController::index();
            }
            break;
        case 'POST':
            TaskController::store($input);
            break;
        case 'PUT':
            if ($id) {
                TaskController::update($id, $input);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'ID не указан для обновления']);
            }
            break;
        case 'DELETE':
            if ($id) {
                TaskController::destroy($id);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'ID не указан для удаления']);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Метод не поддерживается']);
    }
} else {
    if (empty($resource)) {
        echo json_encode([
            'success' => true,
            'message' => 'Task API работает',
            'endpoints' => [
                'GET /tasks' => 'Получить все задачи',
                'GET /tasks/{id}' => 'Получить задачу по ID',
                'POST /tasks' => 'Создать новую задачу (title, description, status)',
                'PUT /tasks/{id}' => 'Обновить задачу',
                'DELETE /tasks/{id}' => 'Удалить задачу'
            ],
            'database' => 'test-api (таблица tasks)'
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Маршрут не найден',
            'debug' => [
                'request_uri' => $_SERVER['REQUEST_URI'],
                'path' => $path,
                'resource' => $resource,
                'method' => $method
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
}