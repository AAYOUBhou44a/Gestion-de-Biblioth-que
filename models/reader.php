<?php
require_once __DIR__ . "/../config/db.php";
require_once 'User.php';
class Reader extends User{
    public function borrowBook($readerId, $bookId, $returnDate = null){
        try{
            $sql = "INSERT INTO borrows (readerId , bookId, borrowDate, returnDate) 
            VALUES (:readerId , :bookId, NOW(), :returnDate) 
            ";
    
            $db = new Database();
            $pdo = $db->getConnection();
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":readerId" => $readerId,
                ":bookId" => $bookId,
                ":returnDate" => $returnDate
            ]);

            $sql = "UPDATE books SET status = 'borrowed' WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $bookId]);
            return true;
        }catch(PDOException $e){
            return false;
        }
    }

    public function returnBook(int $bookId){
        try{
            $db = new Database();
            $pdo = $db->getConnection();

            $sql = "DELETE FROM borrows WHERE bookId = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $bookId]);

            $sql = "UPDATE books SET status = 'available' WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([":id" => $bookId]);
        }catch(PDOException $e){
            echo "Erreur"  . $e->getMessage();
        }
    }
}

?>
