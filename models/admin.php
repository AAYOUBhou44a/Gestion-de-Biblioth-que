<?php
require_once __DIR__ . "/../config/db.php";
require_once 'User.php';
class Admin extends User{
    public function addBook($title, $author, $year){
        try{
            $sql = "INSERT INTO books(title, author, year)
            VALUES(:title, :author, :year)
            ";

            $db = new DATABASE();
            $pdo = $db->getConnection();
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":title" => $title,
                ":author" => $author,
                ":year" => $year,
            ]);
            return true;
        }catch(PDOException $e){
            return false;
        }



        
    }

    public function updateBook($title, $author, $year, $id){
        try{
            $db = new Database();
            $pdo = $db->getConnection();
            $sql = "UPDATE books SET title = :title ,author = :author, year = :year where id = :id";
    
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":title" => $title,
                ":author" => $author,
                ":year" => $year,
                ":id" => $id
            ]);
            return true;
        }catch(PDOException $e){
            return false;
        }


    }

    public function deleteBook($bookId){
        try{
            $db = new Database();
            $pdo = $db->getConnection();
            $stmt = $pdo->prepare("DELETE FROM books where id = :id");
            $stmt->execute([":id" => $bookId]);
            return true;
        }catch(PDOException $e){
            return false;
        }
    }
}

?>