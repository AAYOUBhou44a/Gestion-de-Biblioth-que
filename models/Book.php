<?php
class Book{
    public int $id;
    public string $title ;
    public string $author;

    public int $year;
    public string $status;

    public function __construct($id , $title, $author, $year, $status = 'disponible'){
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->status = $status;
    }

    // getters 

    public function getId(){ return $this->id; }
    public function getTitle(){ return $this->title; }
    public function getAuthor(){ return $this->author; }
    public function getYear(){ return $this->year; }
    public function getStatus(){ return $this->status;}

    // setters 

    public function setTitle($id){$this->title = $title;}
    public function setAuthor($author){$this->author = $author;}
    public function setYear($year){$this->year = $year;}
    public function setStatus($status){$this->status = $status;}

    // public function isAvailable():bool{
    //     return $this->status === 'available';
    // }

    
}

?>