<?php
class Task {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lire toutes les tâches
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter une tâche
    public function add($title) {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (title) VALUES (?)");
        return $stmt->execute([$title]);
    }

    // Supprimer une tâche
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Changer le statut (fait/non fait)
    public function toggleStatus($id) {
        $stmt = $this->pdo->prepare("UPDATE tasks SET status = 1 - status WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Récupérer une tâche par son ID (pour la modif)
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mettre à jour le titre
    public function update($id, $title) {
        $stmt = $this->pdo->prepare("UPDATE tasks SET title = ? WHERE id = ?");
        return $stmt->execute([$title, $id]);
    }
}