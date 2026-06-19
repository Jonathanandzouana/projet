<?php
require_once __DIR__ . '/Charpente.php';

// Ronde.php - une commande client
// pas (etape) : placee -> piano -> quai -> envoyee

class Ronde extends Charpente
{
    public const TABLE = 'ronde';

    public int    $appel  = 0;
    public string $voie   = 'sur_place';
    public float  $somme  = 0.0;
    public string $pas    = 'placee';

    public function couler(): int
    {
        if ($this->id === null) {
            Cable::req(
                'INSERT INTO ronde (appel, voie, somme, pas) VALUES (?, ?, ?, ?)',
                [$this->appel, $this->voie, $this->somme, $this->pas]
            );
            $this->id = (int) Cable::pdo()->lastInsertId();
        } else {
            Cable::req(
                'UPDATE ronde SET appel=?, voie=?, somme=?, pas=? WHERE id=?',
                [$this->appel, $this->voie, $this->somme, $this->pas, $this->id]
            );
        }
        return $this->id;
    }

    public static function pourCuisine(): array
    {
        return Cable::req(
            "SELECT * FROM ronde WHERE pas IN ('placee','piano') ORDER BY debut_le ASC"
        )->fetchAll();
    }

    public static function pourComptoir(): array
    {
        return Cable::req(
            "SELECT * FROM ronde WHERE pas = 'quai' ORDER BY debut_le ASC"
        )->fetchAll();
    }

    public static function lignes(int $rondeId): array
    {
        return Cable::req(
            'SELECT nom, cout, quantite FROM ronde_ligne WHERE ronde_id = ?',
            [$rondeId]
        )->fetchAll();
    }

    // envoyee -> stamp bouclee_le
    public function suivant(string $vers): void
    {
        $ok = ['piano', 'quai', 'envoyee'];
        if (!in_array($vers, $ok, true)) return;

        if ($vers === 'envoyee') {
            Cable::req(
                'UPDATE ronde SET pas = ?, bouclee_le = NOW() WHERE id = ?',
                [$vers, $this->id]
            );
        } else {
            Cable::req('UPDATE ronde SET pas = ? WHERE id = ?', [$vers, $this->id]);
        }
        $this->pas = $vers;
    }

    public static function ajouterLigne(int $rondeId, string $nom, float $cout, int $quantite = 1): void
    {
        Cable::req(
            'INSERT INTO ronde_ligne (ronde_id, nom, cout, quantite) VALUES (?, ?, ?, ?)',
            [$rondeId, $nom, $cout, $quantite]
        );
    }
}
