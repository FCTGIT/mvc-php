<?php

require_once __DIR__ . '/../model/User.php';

class UserController {

    private $model;

    public function __construct() {

        $this->model = new User();
    }

    public function index() {

        $users = $this->model->getAll();
        require_once __DIR__ . '/../views/user/list.php';
    }

    public function create() {

        if($_POST){

            $this->model->create($_POST['name'],$_POST['email']);
            header("Location: index.php");
        }

        require_once __DIR__ . '/../views/user/create.php';
    }

    public function edit() {

        $id = $_GET['id'];

        if($_POST){

            $this->model->update($id,$_POST['name'],$_POST['email']);
            header("Location: index.php");
        }

        $user = $this->model->getById($id);

        require_once __DIR__ . '/../views/user/edit.php';
    }

    public function delete() {

        $id = $_GET['id'];

        $this->model->delete($id);

        header("Location: index.php");
    }
}