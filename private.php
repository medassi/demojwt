<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$headers = getallheaders();
$auth = $headers['Authorization']
    ?? $headers['authorization']
    ?? $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$tab = explode(" ", $auth);
if ($tab[0] === "Bearer") {
    $accessTokenClient = $tab[1];
    try {
        $decodedJWT = JWT::decode($accessTokenClient, new Key("mabelleappdemojwtquitrouvequelacleesttooshort@2026", "HS256"));
        echo json_encode([
            "success" => true,
            "message" => "Token valide de ".((array)$decodedJWT)['sub']
        ]);
    } catch (Throwable $th) {
        http_response_code(401) ;
        echo json_encode([
            "success" => false,
            "message" => $th->getMessage()
        ]);
    }
}
