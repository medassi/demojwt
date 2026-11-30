<?php

class PdoBD {

    private static $_bdd = 'sqlite:dbjwt.samere';
    private static \PDO $_monPdo;
    private static ?PdoBD $_instance = null;

    private function __construct() {
        PdoBD::$_monPdo = new \PDO(PdoBD::$_bdd);

    }

    public static function getInstance() {
        if (PdoBD::$_instance == null) {
            PdoBD::$_instance = new PdoBD();
        }
        return PdoBD::$_instance;
    }

    public static function getMonPdo() {
        return self::$_monPdo;
    }

    public function getPasswordHash(string $login  ): string{
        $stmt = PdoBD::$_monPdo->prepare("select password_hash
        from users where login = :login") ;
        $stmt->bindParam(":login" , $login) ;
        $stmt->execute() ;
        return $stmt->fetch()[0] ;
    }

}