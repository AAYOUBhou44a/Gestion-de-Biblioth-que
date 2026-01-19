<?php
require_once __DIR__ . "/../Controller/authController.php";


if($_SERVER["REQUEST_METHOD"] === "POST"){
    $erreur = [];
    $firstName = htmlspecialchars(trim($_POST["firstName"]))  ;
    $lastName = htmlspecialchars(trim($_POST["lastName"]))  ;
    $email = $_POST["email"];
    $password = trim($_POST["password"]);

    if(empty($firstName)) {
        $erreur["erreurFirstName"] = "il faut saisir un nom";
    }
    if(empty($lastName)) {
        $erreur["erreurLastName"] = "il faut saisir un nom";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erreur["erreurEmail"] = "Email Invalid";
    }
    if(empty($password)){
        $erreur["erreurPassword"] = "Il faut saisir un password";
    }

    if(count($erreur) === 0){
        $auth = new Auth();
        $succes = $auth->register($firstName, $lastName, $email, $password);
        if(!$succes){
            header("Location: /library/views/register");
            echo "Email déja utilisé";
        }
        else{
            header("Location : /library/views/login");
            echo "connecté";
            exit();
        }
    }

}
    



?>

