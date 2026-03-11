<?php
require_once __DIR__ . '/../model/Cliente.php';

class ClienteController {

    private $model;

    public function __construct() {
        $this->model = new Cliente();
    }

    public function index() {
        $clientes = $this->model->getAll();
        require_once __DIR__ . '/../views/clientes/list.php';
    }

    public function create() {
        if($_POST){
            $this->model->create($_POST);
            header("Location: index.php?resource=clientes");
        }
        require_once __DIR__ . '/../views/clientes/create.php';
    }

    public function edit() {
        $id = $_GET['id'];
        if($_POST){
            $this->model->update($id, $_POST);
            header("Location: index.php?resource=clientes");
        }
        $cliente = $this->model->getById($id);
        require_once __DIR__ . '/../views/clientes/edit.php';
    }

    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?resource=clientes");
    }
}