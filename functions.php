<?php
require_once("db.php") ;
use Firebase\JWT\JWT;

function regenerateAccessAndRefreshTokens(string $login): void
{

    $db = PdoBD::getInstance();
    $maintenant = time();
    $tabAccess = array();
    $tabAccess["iat"] = $maintenant;
    $tabAccess["exp"] = $maintenant + 5;
    $tabAccess["sub"] = $login;
    $accessToken = JWT::encode($tabAccess, "mabelleappdemojwtquitrouvequelacleesttooshort@2026", "HS256");
    $refreshToken = bin2hex(random_bytes(32));
    $refreshTokenHashed = hash("sha256", $refreshToken);
    $db->addRefreshToken($login, $refreshTokenHashed, 10);
    echo json_encode([
        "success" => true,
        "accessToken" => $accessToken,
        'refreshToken' => $refreshToken
    ]);
}
