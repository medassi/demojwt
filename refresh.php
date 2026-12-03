
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/vendor/autoload.php';
require_once("functions.php") ;
use Firebase\JWT\JWT;

$db = PdoBD::getInstance();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $body = file_get_contents("php://input");
    $json = json_decode($body, true);
    if ($json['refreshToken']) {
        $oldRefreshToken = $json['refreshToken'];
        $rf = $db->getRefreshToken($oldRefreshToken);
        if (!$rf) {
            echo json_encode([
                "success" => false,
                "message" => "Voleur de poule ! Ton refresh n'existe pas !"
            ]);
            exit;
        } else {
            $maintenant = time();
            if ($maintenant < $rf['expired_at']) {
                regenerateAccessAndRefreshTokens($rf['login']) ;
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Ton refreshToken est mort. Reconnecte toi !"
                ]);
            }
        }
    }
}
