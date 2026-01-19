<?php
require_once __DIR__ . "/../models/admin.php";

if($_SERVER["REQUEST_METHOD" ]=== "POST" && isset($_POST["btn_delete"])){
    $bookId = $_POST["id_book"];

    $admin = new Admin();
    $isDeleted = $admin->deleteBook($bookId);
    if($isDeleted){
        header("Location: /library/views/books_list");
        echo "livre supprimé avec succès";
    }else{
        header("Location: /library/views/books_list");
        echo "erreur lors de la suppression du livre ";
    }
}

?>