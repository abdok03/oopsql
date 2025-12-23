<?php
class users {
    private $coon;
    private $table ="users";
    public $id;
    public $name;
    public $email;
    public function __construct($db_name) {
        $this->coon = $db_name;
    }
    public function create(){
        $query="INSERT INTO users (name, email) VALUES (:name, :email)";

        $stmt= $this->coon->prepare($query);
        $stmt->bindParam(":name", htmlspecialchars(strip_tags($this->name))) ;
        $stmt->bindParam(":email", htmlspecialchars(strip_tags($this->email))) ;
        return $stmt->execute() ;
    }
    public function readOne(){
    $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
    $stmt = $this->coon->prepare($query);
    $stmt->bindParam(":id", $this->id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function read(){
        $query= "SELECT * FROM  {$this->table} ORDER BY id DESC";
        $stmt= $this->coon->prepare($query);
        $stmt->execute() ;
        return $stmt;
    }
    public function update(){
        $query= "UPDATE {$this->table}
        SET name =:name , email=:email
        WHERE id=:id";
        $stmt= $this->coon->prepare($query);
        $stmt->bindParam(":name", htmlspecialchars(strip_tags($this->name))) ;
        $stmt->bindParam(":email", htmlspecialchars(strip_tags($this->email))) ;
        $stmt->bindParam(":id", $this->id) ;
        return $stmt->execute() ;
    }
    public function delete(){
        $query= "DELETE FROM {$this->table} WHERE id=:id";
        $stmt= $this->coon->prepare($query);
        $stmt->bindParam(":id", $this->id) ;
        return $stmt->execute() ;
    }
}
?>