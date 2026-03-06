<?php
class Task {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create($data) {
        $sql = "INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $status = $data['status'] ?? 'pending';
        $stmt->execute([$data['title'], $data['description'] ?? null, $status]);
        return $this->getById($this->pdo->lastInsertId());
    }
    public function update($id, $data) {
        $task = $this->getById($id);
        if (!$task) {
            return false;
        }
        $sql = "UPDATE tasks SET 
                title = COALESCE(?, title),
                description = COALESCE(?, description),
                status = COALESCE(?, status),
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['title'] ?? null,
            $data['description'] ?? null,
            $data['status'] ?? null,
            $id
        ]);
        return $this->getById($id);
    }
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }
}