<?php
require_once __DIR__ . "/../models/reader.php";

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["borrow_id"])){
    $id = $_POST["borrow_id"];
    $readerId = $_SESSION["user_id"];
    $bookId = $_POST["borrow_id"];
    $returnDate = null;

    $reader = new Reader();
    $succes = $reader->borrowBook($readerId, $bookId, $returnDate);
    if($succes){
        echo "livre emrunté avec succès";
        header("Location: /library/views/my_borrows");
    }else{
        echo "un problème a survenu lors de l'emrunte";
    }
}

?>