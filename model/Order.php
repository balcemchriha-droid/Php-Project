<?php
class Order {
    private int $id;
    private string $name;
    private array $products = [];
    private string $status;

    public function __construct(int $id, string $name, array $products = [], string $status = "pending") {
        $this->id = $id;
        $this->name = $name;
        $this->products = $products;
        $this->status = $status;
    }
    public function displayOrder(): void {
        echo "<div><h2>Your order " . $this->id . "</h2><ol>";
        foreach ($this->products as $product) {
            echo "<li>" . htmlspecialchars($product->getName()) . " | Quantity: " . $product->getQuantity()
               . " | Price: " . $product->getPrice() . "</li>";
        }
        echo "</ol></div>";
    }
    public function deleteOrder(int $id): void {
        foreach ($this->products as $index => $product) {
            if ((int) $product->getId() === $id) {
                unset($this->products[$index]);
                $this->products = array_values($this->products);
                return;
            }
        }
    }
    public function getTotal(): float {
        $sum = 0;
        foreach ($this->products as $product) {
            $sum += $product->getPrice() * $product->getQuantity();
        }
        return $sum;
    }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): void { $this->status = $status; }
    public function clear(): void { $this->products = []; }
    public function isEmpty(): bool { return empty($this->products); }
    public function getProductCounts(): int { return count($this->products); }
}