<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require __DIR__ . '/vendor/autoload.php';
    use Firebase\JWT\JWT ;
    require_once("db.php") ;
    $db = PdoBD::getInstance() ;

    if( $_SERVER["REQUEST_METHOD"] === "POST"){
        $body = file_get_contents("php://input") ;
        $json = json_decode($body,true) ;
        if( $json['login'] && $json['mdp'] ){
            $pass_hash = $db->getPasswordHash($json['login']) ;
            $ok = password_verify($json["mdp"] , $pass_hash) ;
            if( $ok ){
                $maintenant = time() ;
                $tabAccess = array() ;
                $tabAccess["iat"] = $maintenant ;
                $tabAccess["exp"] = $maintenant + 600 ;
                $tabAccess["sub"] = $json['login']  ;
                $accessToken = JWT::encode( $tabAccess , "mabelleappdemojwtquitrouvequelacleesttooshort@2026" , "HS256" ) ;
                $refreshToken = hash("sha256" , bin2hex(random_bytes(32))) ;
                echo json_encode([
                    "accessToken" => $accessToken ,
                    'refreshToken' => $refreshToken
                ]) ;
            }else {
                echo "pas ok" ;
            }
        }
    }

    //{
  //"accessToken": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3OTYwNTE5NzUsImV4cCI6MTc5NjA1MjAzNSwic3ViIjoidG90byJ9.xHx4uzSOolA2hc8LgiHd7VURCVAQRCdIzRzyTS_js-Q",
  //"refreshToken": "668040b79b22659133585b553667300dbeae2968cc902a6f080ed46c061d4962"
//}