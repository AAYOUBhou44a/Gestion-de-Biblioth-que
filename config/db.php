<?php
class Database{
    private $host = "localhost";
    private $db_name = "library";
    private $db_user = "root";
    private $password = "";
    private $connection = null;

    public function getConnection(){
        
        if($this->connection !== null){
            return $this->connection;
        }
        try{
            $this->connection = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->db_user,
                $this->password
            );   
            
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->connection;
        }catch(PDOException $e){
            echo  "Erreur : " . $e->getMessage();
        }

    }
}
?>


