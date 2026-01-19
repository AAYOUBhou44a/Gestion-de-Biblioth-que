<?php
require_once __DIR__ . "/../models/admin.php";

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"]) && isset($_POST["update_id"])){
    $id = $_POST["update_id"];
    $newTitle = trim($_POST["title"]);
    $newAuthor = trim($_POST["author"]);
    $newYear = trim($_POST["year"]);

    $admin = new Admin();
    $succes = $admin->updateBook($newTitle, $newAuthor, $newYear, $id);
    if($succes){
        header("Location: /library/views/books_list");
        echo "livre modifié avec succès";
    }else{
        echo "un problème a survenu lors de la modification";
    }
}


?>