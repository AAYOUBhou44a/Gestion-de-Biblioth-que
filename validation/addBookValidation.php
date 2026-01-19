<?php

require_once __DIR__ . "/../models/admin.php" ;
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_book"])){
    $erreur = [];
    $title = trim($_POST["title"]);
    $author = trim($_POST["author"]);
    $year = trim($_POST["year"]);

    if(empty($title)){
        $erreur["erreurTitle"] = "Il faut citer le titre";
    }
    if(empty($author)){
        $erreur["erreurAuthor"] = "Il faut citer l'auteur";
    }
    if(empty($year)){
        $erreur["erreurYear"] = "Il faut citer l'année de publication";
    }

    if(count($erreur) === 0){
        $admin = new admin();
        $succes = $admin->addbook($title, $author, $year);
        if($succes){
            echo "livre ajouté avec succès";
            header("Location: /library/views/books_list");
        }else{
            echo "un problème a survenu";
        }
    }
}

?>