<?php
require_once __DIR__ . "/../models/reader.php";

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["return_id"])){
    $id = $_POST["return_id"];
    
    $reader = new Reader();
    $succes = $reader->returnBook($id);
    if($succes){
        echo "livre retourné avec succès";
    }

}

?>