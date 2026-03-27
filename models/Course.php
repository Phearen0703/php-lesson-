<?php
include_once dirname(__DIR__) . "/config/database.php";
class Course{
    private $conn;
    private $table = "courses";

    public $id;
    public $code;
    public $name;
    public $credits;
    public $department_id;
    

    public function __construct($db){
        $this->conn = $db;
    }

    public function read(){
        $query = "SELECT c.id, c.course_code, c.name, c.credits, d.name as departement_name
                  FROM " . $this->table . " c
                  LEFT JOIN departements d ON c.departement_id = d.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create(){
        $query = "INSERT INTO ".$this->table." SET course_code=:code, name=:name, credits=:credits, departement_id=:department_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":code", $this->code);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":credits", $this->credits);
        $stmt->bindParam(":department_id", $this->department_id);
        return $stmt->execute();
    }
    public function show(){
        $query = "SELECT * FROM " . $this->table . " WHERE id=:id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update(){
        $query = "UPDATE " . $this->table . " SET course_code=:code, name=:name, credits=:credits, departement_id=:department_id WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":code", $this->code);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":credits", $this->credits);
        $stmt->bindParam(":department_id", $this->department_id);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
    public function delete(){
        $query = "DELETE FROM " . $this->table . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }




}
