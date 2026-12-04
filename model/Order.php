
<?php

class Order {

    private int $id;
    private string $name;
    private array $products = [];
    private string $status;

    public function __construct(
        int $id,
        string $name,
        array $products = [],
        string $status = "pending"
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->products = $products;
        $this->status = $status;
    }

    public function displayOrder(): void {
        echo "<div>";
        echo "<h2>Your order " . $this->id . "</h2>";
        echo "<ol>";

        foreach ($this->products as $product) {
            echo "<li><div>";
            echo $product->getName();
            echo " | Quantity: " . $product->getQuantity();
            echo " | Price: " . $product->getPrice();
            echo "</div></li>";
        }

        echo "</ol>";
        echo "</div>";
    }

    public function deleteOrder(int $id): void {
        foreach ($this->products as $index => $product) {
            if ($product->getId() === $id) {
                unset($this->products[$index]);
                $this->products = array_values($this->products);
                return;
            }
        }
    }

    public function getTotal(): float {
        $sum = 0;

        foreach ($this->products as $product) {
            $sum += $product->getPrice();
        }

        return $sum;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }

    public function clear(): void {
        $this->products = [];
    }

    public function isEmpty(): bool {
        return empty($this->products);
    }

    public function getProductCounts(): int {
        return count($this->products);
    }
}
?>