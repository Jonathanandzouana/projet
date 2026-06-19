<?php
require_once __DIR__ . '/Charpente.php';

// Recette.php - un produit de la carte (menu, burger, frite, sauce...)

class Recette extends Charpente
{
    public const TABLE = 'recette';

    public string $nom     = '';
    public string $famille = '';
    public float  $cout    = 0.0;
    public ?string $image  = null;
    public int    $presence = 1;

    public function couler(): int
    {
        if ($this->id === null) {
            Cable::req(
                'INSERT INTO recette (nom, famille, cout, image, presence) VALUES (?, ?, ?, ?, ?)',
                [$this->nom, $this->famille, $this->cout, $this->image, $this->presence]
            );
            $this->id = (int) Cable::pdo()->lastInsertId();
        } else {
            Cable::req(
                'UPDATE recette SET nom=?, famille=?, cout=?, image=?, presence=? WHERE id=?',
                [$this->nom, $this->famille, $this->cout, $this->image, $this->presence, $this->id]
            );
        }
        return $this->id;
    }

    public static function parFamille(string $famille): array
    {
        return Cable::req(
            'SELECT * FROM recette WHERE famille = ? AND presence = 1 ORDER BY nom',
            [$famille]
        )->fetchAll();
    }
}
