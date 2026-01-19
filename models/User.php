<?php
// include __DIR__ . "/../config/db.php";
// $db = new Database();
// $db->getConnection();
abstract class User {
    // private int $id;
    // private string $firstName;
    // private string $lastName;
    // private string $email;
    // function __construct($id, $firstName, $lastName, $email){
    //     $this->id = $id;
    //     $this->firstName = $firstName;
    //     $this->lastName = $lastName;
    //     $this->email = $email;
    // }

    // public function login(): bool{
    //     return true;
    // }

    public function logout(){
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}


?>


