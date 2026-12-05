<?php
class Commande {
    public function __construct(
        private ?int $id,
        private int $userId,
        private string $statut = 'en_attente',
        private ?string $dateCommande = null,
        private ?string $dateLivraison = null,
        private array $lignes = []   
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getStatut(): string { return $this->statut; }
    public function getDateCommande(): ?string { return $this->dateCommande; }
    public function getDateLivraison(): ?string { return $this->dateLivraison; }
    public function getLignes(): array { return $this->lignes; }

    public function setStatut(string $s): void { $this->statut = $s; }
    public function setDateLivraison(string $d): void { $this->dateLivraison = $d; }

    public function getTotal(): float {
        $sum = 0.0;
        foreach ($this->lignes as $l) {
            $sum += $l['prix_unitaire'] * $l['quantite'];
        }
        return $sum;
    }

    public function isEmpty(): bool { return empty($this->lignes); }
}