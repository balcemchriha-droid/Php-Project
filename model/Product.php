<?php
class Product{
    private string $id;
    private string $name;
    private float $price;
    private int $quantity;
    private string $image;
    public function __construct(string $id,string $name,float $price,int $quantity,string $image){
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->image = $image;
    }
    public function getName(){
        return ($this->name);
    }
    public function getId(){
        return ($this->id);
    }
    public function getPrice(){
        return ($this->price);
    }
    public function getQuantity(){
        return ($this->quantity);
    }
    public function getImage(){
        return  ($this->image);
    }
    public function setQuantity(int $quantity){
        $this->quantity = $quantity;
    }
    public function setName(string $name){
        $this->name = $name;
    }
    public function setPrice(float $price){
        $this->price = $price;
    }
    public function setImage(string $image){
        $this->image = $image;
    }
    public function isAvailable(){
        return($this->quantity ===0);
    }
    

    
}
?>