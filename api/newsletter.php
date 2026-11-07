<?php
// Inscription à la newsletter : enregistre l'e-mail et prévient l'administrateur
require __DIR__.'/_lib.php'; guard();
$email=trim($_POST['email']??'');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)) out(false,'E-mail invalide.',422);

// Sauvegarde dans data/newsletter.csv (dossier protégé par .htaccess), avec verrou d'écriture
file_put_contents(__DIR__.'/../data/newsletter.csv',date('c').','.$email."\n",FILE_APPEND|LOCK_EX);
// Notification par e-mail (le @ masque une éventuelle erreur d'envoi)
@mail(CONTACT_EMAIL,'Nouvel abonné newsletter',$email,"From: ".CONTACT_EMAIL);
out(true,'Inscription confirmée !');
