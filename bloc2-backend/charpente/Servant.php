<?php
require_once __DIR__ . '/Charpente.php';

// Servant.php - un compte du staff
// poste : admin (acces a tout), cuisine, comptoir
// mot de passe en bcrypt dans la colonne secret

class Servant extends Charpente
{
    public const TABLE = 'servant';

    public string $alias  = '';
    public string $secret = '';   // en clair => on hache dans couler()
    public string $poste  = '';

    public function couler(): int
    {
        $h = (str_starts_with($this->secret, '$2y$') || str_starts_with($this->secret, '$2b$'))
            ? $this->secret
            : password_hash($this->secret, PASSWORD_BCRYPT);

        if ($this->id === null) {
            Cable::req(
                'INSERT INTO servant (alias, secret, poste) VALUES (?, ?, ?)',
                [$this->alias, $h, $this->poste]
            );
            $this->id = (int) Cable::pdo()->lastInsertId();
        } else {
            Cable::req(
                'UPDATE servant SET alias=?, secret=?, poste=? WHERE id=?',
                [$this->alias, $h, $this->poste, $this->id]
            );
        }
        return $this->id;
    }

    public static function parAlias(string $alias): ?array
    {
        $r = Cable::req('SELECT * FROM servant WHERE alias = ? LIMIT 1', [$alias])->fetch();
        return $r ?: null;
    }

    public static function entrer(string $alias, string $clair): ?array
    {
        $s = self::parAlias($alias);
        if ($s === null) return null;
        return password_verify($clair, $s['secret']) ? $s : null;
    }
}
