<?php
namespace App\Controllers;
use App\Models\GatoModel;

class GatoController {
    private $model;

    public function __construct() {
        $this->model = new GatoModel();
    }

    public function index() {
        $gatos = $this->model->obtenerTodos();
        require '../app/Views/gato/index.php';
    }

    public function crear() {
        require '../app/Views/gato/crear.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/gato');
    }

    public function editar($id) {
        $gato = $this->model->obtenerPorId($id);
        require '../app/Views/gato/editar.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/gato');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/gato');
    }
}
