<?php
require_once dirname(__DIR__) . "/models/Course.php";
class CourseController{
    private $model;
    public function __construct($db){
        $this->model = new Course($db);
    }

    public function index(){
        return $this->model->read();
    }
    public function create($data){
        $this->model->code = trim($data['code']);
        $this->model->name = trim($data['name']);
        $this->model->credits = trim($data['credits']);
        $this->model->department_id = trim($data['department_id']);
        return $this->model->create();
    }
    public function show($id){
        $this->model->id = $id;
        return $this->model->show();
    }
    public function edit($id, $data){
        $this->model->id = $id;
        $this->model->code = trim($data['code']);
        $this->model->name = trim($data['name']);
        $this->model->credits = trim($data['credits']);
        $this->model->department_id = trim($data['department_id']);
        return $this->model->update();
    }
    public function delete($id){
        $this->model->id = $id;
        return $this->model->delete();
    }


}





