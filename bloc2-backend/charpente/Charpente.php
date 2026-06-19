<?php
require_once __DIR__ . '/Cable.php';

// Charpente.php - classe mere abstraite
// j'ai laisse le strict minimum dans la classe mere : parcourir (liste tout),
// reperer (par id) et evincer (delete). La methode couler (le save) reste a
// la charge des filles parce que les colonnes changent a chaque fois.

abstract class Charpente
{
    public ?int $id = null;

    public const TABLE = '';

    public static function parcourir(): array
    {
        return Cable::req('SELECT * FROM ' . static::TABLE)->fetchAll();
    }

    public static function reperer(int $id): ?array
    {
        $r = Cable::req('SELECT * FROM ' . static::TABLE . ' WHERE id = ?', [$id])->fetch();
        return $r ?: null;
    }

    abstract public function couler(): int;

    public function evincer(): void
    {
        if ($this->id === null) return;
        Cable::req('DELETE FROM ' . static::TABLE . ' WHERE id = ?', [$this->id]);
    }
}
