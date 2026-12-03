<?php
class Order {
    private int $id;
    private string $name;
    private array $products = [];
    private int $total;
    public function __construct(int $id,string $name,array $products = []){
        $this->id = $id;
        $this->name = $name;
        $this->products = $products;
        $this->total = 0;
    }
    public function displayOrder(){
        echo("<div>");
        echo ("<h2>your order ".$this->id."</h2>");
        echo("<ol>");
        foreach($this->products as $product){
            echo("<li><div>");
            echo($product->name);
            echo($product->quantity);
            echo($product->price);
            echo("</div></li>");
        }
        echo("</ol>");
        echo("</div>");
    }
    public function deleteOrder(int $id){
        foreach($this->products as $index => $product){
            if($product->getId() === $id){
                unset($this->products[$index]);
                $this->products = array_values($this->products);
            }
        }
    }
  
}