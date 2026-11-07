<?php
// Fonctions communes aux points d'entrée de l'API (réponses JSON + anti-spam)
require_once __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');

// Envoie une réponse JSON {ok, message} avec un code HTTP, puis arrête le script
function out(bool $ok,string $msg,int $code=200){http_response_code($code);echo json_encode(['ok'=>$ok,'message'=>$msg]);exit;}

// Vérifications de sécurité avant tout traitement
function guard(){
 // Seules les requêtes POST sont acceptées
 if($_SERVER['REQUEST_METHOD']!=='POST') out(false,'Méthode non autorisée',405);
 // Champ « website » caché : un humain ne le remplit jamais, un robot si (piège anti-spam)
 if(!empty($_POST['website'])) out(true,'Merci !');
 // Limite : un envoi toutes les 10 secondes par visiteur
 session_start(); $now=time();
 if(($now-($_SESSION['last']??0))<10) out(false,'Veuillez patienter quelques secondes.',429);
 $_SESSION['last']=$now;
}
