<?php
// Cable.php - point d'acces a la base (singleton PDO)
// j'ai mis le helper req() dans la classe pour eviter d'ecrire prepare()/execute()
// a chaque fois dans les classes filles

final class Cable
{
    private static ?PDO $pdo = null;

    private function __construct() {}
    private function __clone() {}

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $hote = getenv('DB_HOTE')  ?: '127.0.0.1';
            $base = getenv('DB_BASE')  ?: 'wakdo_table';
            $user = getenv('DB_USER')  ?: 'root';
            $mdp  = getenv('DB_PASSE') ?: '';

            self::$pdo = new PDO(
                "mysql:host={$hote};dbname={$base};charset=utf8mb4",
                $user, $mdp,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$pdo;
    }

    public static function req(string $sql, array $vals = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($vals);
        return $st;
    }
}
