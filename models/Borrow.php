<?php
class Borrow{
    public $bookId;
    public $readerId;
    public $borrowDate;
    public $returnDate;


        public function __construct($bookId , $readerId, $borrowDate){
        $this->bookId = $bookId;
        $this->readerId = $readerId;
        $this->borrowDate = $borrowDate;
        $this->returnDate = null;
    }
    public function isBorrowed():bool{
        return $this->borrowDate == null;
    }
}

?>