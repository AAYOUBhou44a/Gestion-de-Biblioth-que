<?php 
require_once __DIR__ . "/../config/db.php";

try{
    $db = new Database();
    $pdo = $db->getConnection();

    $sql = "SELECT books.title, books.author, books.year, borrows.borrowDate 
    FROM books INNER JOIN borrows ON books.id = borrows.bookId WHERE borrows.readerId = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $_SESSION["user_id"]]);
    return $borrows = $stmt->fetchAll();
}catch(PDOException $e){
    "erreur s'est produit lors de la connexion au base de données";
}
?>