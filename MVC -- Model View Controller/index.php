<?php

// MODELO
class TaskModel {
    private array $tasks = [
        ['id' => 1, 'title' => 'Estudiar Arquitecturas', 'done' => false]
    ];
    public function all(): array { return $this->tasks; }
    public function save(array $data): void {
        $this->tasks[] = ['id' => 2, 'title' => $data['title'], 'done' => false];
    }
}

// VISTA
class TaskView {
    public function renderList(array $tasks): string {
        $html = "<h3>Lista de Tareas</h3><ul>";
        foreach ($tasks as $task) {
            $icon = $task['done'] ? "✓" : "✗";
            $html .= "<li>$icon {$task['title']}</li>";
        }
        return $html . "</ul>";
    }
    public function renderForm(): string {
        return "<form>Formulario de Creación de Tareas</form>\n";
    }
}

// CONTROLADOR
class TaskController {
    private TaskModel $model;
    private TaskView $view;

    public function __construct() {
        $this->model = new TaskModel();
        $this->view = new TaskView();
    }

    public function index(): void {
        echo $this->view->renderList($this->model->all());
        echo $this->view->renderForm();
    }

    public function store(array $data): void {
        if (!isset($data['title']) || empty(trim($data['title']))) {
            echo "❌ Error: El título es obligatorio.\n";
            return;
        }
        $this->model->save($data);
        echo "✓ Tarea guardada.\n";
    }
}

$mvc = new TaskController();
$mvc->index();