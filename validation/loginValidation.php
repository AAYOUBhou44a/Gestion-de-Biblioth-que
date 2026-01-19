<?php
require_once __DIR__ . "/../Controller/authController.php";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $erreur = [];
    $email = $_POST["email"];
    $password = trim($_POST["password"]);

    if(empty($password)){
        $erreur["erreurPassword"] = "Il faut entrer un password";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erreur["erreurEmail"] = "Email Invalid";
    }

    if(count($erreur) === 0){
        $auth = new Auth();
        $user = $auth->login($email, $password);
        if($user){
        session_start();
        $_SESSION["user_firstName"] = $user["firstName"];
        $_SESSION["user_lastName"] = $user["lastName"];
        $_SESSION["user_role"] = $user["role"];
        $_SESSION["user_id"] = $user["id"];

        header("Location: /library/views/home");
        exit();
        }else{
            $erreur["erreurDB"] = "Email ou Password incorrect";
        }
    }
}

?>