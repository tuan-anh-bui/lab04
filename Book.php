<?php
class Book {
    private $bookId;
    private $title;
    private $qty;
    
    public function __construct($bookId, $title, $qty) {
        $this->bookId = $bookId;
        $this->title = $title;
        $this->qty = $qty;
    }
    
    public function getBookId() {
        return $this->bookId;
    }
    
    public function getTitle() {
        return $this->title;
    }
    
    public function getQty() {
        return $this->qty;
    }
    
    public function getStatus() {
        return $this->qty > 0 ? "Available" : "Out of stock";
    }
}
?>

