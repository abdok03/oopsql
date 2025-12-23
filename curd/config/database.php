<?php
class database{
    private $db_name="user_system";
    private $host="localhost";
    private $name="";
    private $email="";
    private $password="";
    private $username="root";
    public $coon;
    public function connecte(){
        // $this->coon=null;
        try{
            $this->coon=new PDO("mysql:host=".$this->host .";dbname=".$this->db_name . ";charset=utf8", $this->username, $this->password);
            $this->coon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            echo"connection error: ". $e->getMessage();
    }
    return $this->coon;

}
}
?>