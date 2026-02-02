<?php
require_once 'models/Task.php';

class TaskController {
    private $model;

    public function __construct($pdo) {
        $this->model = new Task($pdo);
    }

    public function index() {
        $tasks = $this->model->getAll();
        require 'views/index.php';
    }

    public function add() {
        if (!empty($_POST['title'])) {
            $this->model->add($_POST['title']);
        }
        header('Location: index.php');
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
        }
        header('Location: index.php');
    }

    public function toggle() {
        if (isset($_GET['id'])) {
            $this->model->toggleStatus($_GET['id']);
        }
        header('Location: index.php');
    }

    public function edit() {
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST['title']);
            header('Location: index.php');
        } else {
            $task = $this->model->getById($id);
            require 'views/edit.php';
        }
    }
}