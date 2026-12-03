<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/vendor/autoload.php';
require_once("functions.php") ;
use Firebase\JWT\JWT;

require_once("db.php");
$db = PdoBD::getInstance();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $body = file_get_contents("php://input");
    $json = json_decode($body, true);
    if ($json['login'] && $json['mdp']) {
        $pass_hash = $db->getPasswordHash($json['login']);
        $ok = password_verify($json["mdp"], $pass_hash);
        if ($ok) {
            regenerateAccessAndRefreshTokens($json['login']) ;
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Identifiants incorrects"
            ]);
        }
    }
}

//Hash_toto : $2y$10$anN5ujcsJqmc.zE9dIKqFemuUHjUx60ZJUlA5D4uwtyqaBAohBWDm

    //{
  //"accessToken": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3OTYwNTE5NzUsImV4cCI6MTc5NjA1MjAzNSwic3ViIjoidG90byJ9.xHx4uzSOolA2hc8LgiHd7VURCVAQRCdIzRzyTS_js-Q",
  //"refreshToken": "668040b79b22659133585b553667300dbeae2968cc902a6f080ed46c061d4962"
//}