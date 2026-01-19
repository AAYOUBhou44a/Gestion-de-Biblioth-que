
<?php
session_start();

include "views/layout/header.php"; 


$name = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$name = trim($name, '/');

$parts = explode('/', $name);

if($name === "" || $name === "library"){
    include "views/home.php";
    include "views/layout/footer.php"; 
    exit;
}

if(count($parts) === 2 && $parts[0]==="library" && $parts[1]==="views"){
    include "views/home.php";
    include "views/layout/footer.php"; 
    exit;
}

$validePages = ["books_list", "home", "login", "my_borrows", "register", "updateBook"];
if(count($parts) > 2 && $parts[0]==="library" && $parts[1]==="views"){
    if(in_array($parts[2], $validePages)){
        include "views/$parts[2].php";
    }else{
        include "views/404.php";
    }
    include "views/layout/footer.php"; 
    exit;
}

include 'views/404.php';
include "views/layout/footer.php";
?>


