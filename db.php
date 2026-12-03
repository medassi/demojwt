<?php

class PdoBD
{

    private static $_bdd = 'sqlite:dbjwt.sqlite';
    private static \PDO $_monPdo;
    private static ?PdoBD $_instance = null;

    private function __construct()
    {
        PdoBD::$_monPdo = new \PDO(PdoBD::$_bdd);
    }

    public static function getInstance()
    {
        if (PdoBD::$_instance == null) {
            PdoBD::$_instance = new PdoBD();
        }
        return PdoBD::$_instance;
    }

    public static function getMonPdo()
    {
        return self::$_monPdo;
    }

    public function getPasswordHash(string $login): string
    {
        $stmt = PdoBD::$_monPdo->prepare("select password_hash
                    from users where login = :login");
        $stmt->bindParam(":login", $login);
        $stmt->execute();
        return $stmt->fetch()[0];
    }

    public function addRefreshToken(string $login, string $refreshToken, int $nbSec)
    {
        $t = time();
        $exp = $t + $nbSec;
        $stmt = PdoBD::$_monPdo->prepare("
            insert into refresh_tokens(login,token_hash,created_at,expired_at)
            values ( :login , :refreshToken , :t , :exp) ");
        $stmt->bindParam(":login", $login);
        $stmt->bindParam(":refreshToken", $refreshToken);
        $stmt->bindParam(":t", $t);
        $stmt->bindParam(":exp", $exp);
        return $stmt->execute();
    }

    public function getRefreshToken(string $refreshToken)
    {
        $hashRefreshToken = hash("sha256", $refreshToken);
        $sql = "select * from refresh_tokens where token_hash=:token";
        $stmt = PdoBD::$_monPdo->prepare($sql);
        $stmt->bindParam(":token", $hashRefreshToken);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }


}
