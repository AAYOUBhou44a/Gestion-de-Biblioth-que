<?php
include __DIR__ . "/../config/db.php";


Class Auth{

    public function register($firstName, $lastName, $email, $password){

        $db = new Database();
        $pdo = $db->getConnection();
        try{
        $sql = "INSERT INTO users
        (firstName, lastName, email, password, role) 
        VALUES (:firstName, :lastName, :email, :password, 'reader')
        ";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ":firstName" => $firstName,
            ":lastName" => $lastName,
            ":email" => $email,
            ":password" => password_hash($password, PASSWORD_DEFAULT)
        ]);
        return true;
    }catch(PDOException $e){
        return false;
    }
    }

    public function login($email, $password){
        $db = new Database();
        $pdo = $db->getConnection();
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        $user = $stmt->fetch();
        if($user && password_verify($password, $user["password"])){
            return $user;
        }
        else{
            return false;
        }
    }
}

?>
