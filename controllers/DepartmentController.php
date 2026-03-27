<?php
require_once dirname(__DIR__) . "/models/Department.php";
class DepartmentController{
    private $model;
    public function __construct($db){
        $this->model = new Department($db);
    }
    public function index(){
        return $this->model->read();
    }
    public function create($data){
        $this->model->name = trim($data['name']);
        $this->model->description = trim($data['description']);
        return $this->model->create();
    }
    public function edit($id, $data){
        $this->model->id = $id;
        $this->model->name = trim($data['name']);
        $this->model->description = trim($data['description']);
        return $this->model->update();
    }
    public function show($id){
        $this->model->id = $id;
        return $this->model->readOne();
    }
    public function delete($id){
        $this->model->id = $id;
        return $this->model->delete();
    }

}


