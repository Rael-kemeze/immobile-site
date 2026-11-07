<?php
// Formulaire de contact : valide les champs puis envoie un e-mail via mail() de PHP
require __DIR__.'/_lib.php'; guard();

// Nettoyage des données reçues
$name=trim(strip_tags($_POST['name']??'')); $email=trim($_POST['email']??''); $msg=trim(strip_tags($_POST['message']??''));
if($name===''||$msg===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) out(false,'Vérifiez les champs du formulaire.',422);

// En-têtes : on retire les retours à la ligne pour empêcher l'injection d'en-têtes
$headers="From: ".APP_NAME." <".CONTACT_EMAIL.">\r\nReply-To: ".str_replace(["\r","\n"],'',$email)."\r\nContent-Type: text/plain; charset=utf-8";
$ok=mail(CONTACT_EMAIL,'Contact '.APP_NAME.' — '.str_replace(["\r","\n"],' ',$name),$msg,$headers);
out($ok,$ok?'Message envoyé, merci !':"Envoi impossible. Écrivez-nous sur WhatsApp.",$ok?200:500);
