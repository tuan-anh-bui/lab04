<?php
class Product {
    private $productId;
    private $name;
    private $price;
    private $qty;
    
    public function __construct($productId, $name, $price, $qty) {
        $this->productId = $productId;
        $this->name = $name;
        $this->price = $price;
        $this->qty = $qty;
    }
    
    public function getProductId() {
        return $this->productId;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function getPrice() {
        return $this->price;
    }
    
    public function getQty() {
        return $this->qty;
    }
    
    public function amount() {
        return $this->price * $this->qty;
    }
    
    public function isValidQty() {
        return $this->qty > 0;
    }
}
?>

