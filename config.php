<?php
// ============================================================
// Configuration IMMOBILE — modifiez ici numéros, plans et contacts
// ============================================================

// Identité de la marque
define('APP_NAME','IMMOBILE');
define('APP_SLOGAN','Trouvez votre logement idéal.');
define('APP_URL','https://immobile.com');              // adresse publique du site
define('PUBLISH_URL','https://app.immobile.com');      // lien du bouton « Publier une annonce »


// Numéros de paiement et de contact (valeurs d'exemple à remplacer)
define('MY_MTN','6 81 84 76 66');
define('MY_ORANGE','6 93 37 67 05');
define('MY_WHATSAPP','6 93 37 67 05');
define('CONTACT_EMAIL','contact@immobile.cm');
define('APK_PATH','downloads/IMMOBILE.apk');          // fichier à téléverser dans /downloads
define('DEMO_URL','');                                // adresse de l’application web (ex. https://app.immobile.cm) ; vide = boutons masqués

// Variables équivalentes pour l'affichage dans les gabarits (echo $MY_MTN)
$MY_MTN=MY_MTN; $MY_ORANGE=MY_ORANGE; $MY_WHATSAPP=MY_WHATSAPP;

// Palette de couleurs de la marque
$COLORS=['primary'=>'#0F6B3F','accent'=>'#F59E0B','bg'=>'#F8FAF8','text'=>'#1A1A1A','muted'=>'#6B7280','white'=>'#FFFFFF'];

// Pays couverts : code drapeau (flag-icons) => nom affiché
$COUNTRIES=['cm'=>'Cameroun','ci'=>"Côte d'Ivoire",'sn'=>'Sénégal','ga'=>'Gabon','cd'=>'RD Congo','bj'=>'Bénin'];

// Villes affichées dans la bande défilante
$CITIES=['Bafoussam','Douala','Yaoundé','Abidjan','Dakar','Libreville','Kinshasa','Cotonou','Bamenda','Buea','Garoua'];

// Plans tarifaires (prix en FCFA)
$PLANS=[
 ['id'=>'free','name'=>'FREE','price'=>0,'period'=>'','popular'=>false,'features'=>['3 annonces','3 photos par annonce']],
 ['id'=>'boost','name'=>'BOOST','price'=>1000,'period'=>'/ 7 jours','popular'=>true,'features'=>['En tête des résultats','Badge Sponsorisé','10 photos par annonce']],
 ['id'=>'pro','name'=>'PRO','price'=>5000,'period'=>'/ mois','popular'=>false,'features'=>['Annonces illimitées','5 boosts inclus','Badge PRO']],
 ['id'=>'premium','name'=>'PREMIUM','price'=>15000,'period'=>'/ mois','popular'=>false,'features'=>['20 photos par annonce','Page agence dédiée','Tout le plan PRO']],
];

// Captures d'écran du carousel : déposez les vraies images dans assets/img/screens/
// Si le fichier existe, il remplace automatiquement le visuel provisoire.
$SCREENS=[
 ['title'=>'Accueil','sub'=>'Grille à 4 colonnes sur ordinateur','icon'=>'layout-grid','img'=>'assets/img/screens/home.png'],
 ['title'=>'Détail','sub'=>'Photos, prix et bouton WhatsApp','icon'=>'file-text','img'=>'assets/img/screens/detail.png'],
 ['title'=>'Publier','sub'=>'Une annonce en 30 secondes','icon'=>'plus-circle','img'=>'assets/img/screens/publish.png'],
 ['title'=>'Premium','sub'=>'Boost, PRO et page agence','icon'=>'crown','img'=>'assets/img/screens/premium.png'],
];

// Annonces affichées dans le téléphone du hero.
// 'img' : photo à déposer dans assets/img/annonces/ (si absente, l'icône 'icon' s'affiche)
$LISTINGS=[
 ['title'=>'Studio','city'=>'Bafoussam','price'=>'35 000 F','icon'=>'home','img'=>'assets/img/annonces/studio.jpg'],
 ['title'=>'Villa','city'=>'Douala','price'=>'45 M F','icon'=>'building-2','img'=>'assets/img/annonces/villa.jpg'],
 ['title'=>'Chambre','city'=>'Yaoundé','price'=>'20 000 F','icon'=>'bed','img'=>'assets/img/annonces/chambre.jpg'],
 ['title'=>'Terrain','city'=>'Buea','price'=>'8 M F','icon'=>'map','img'=>'assets/img/annonces/terrain.jpg'],
 ['title'=>'Maison','city'=>'Bamenda','price'=>'60 000 F','icon'=>'home','img'=>'assets/img/annonces/maison.jpg'],
 ['title'=>'Bureau','city'=>'Garoua','price'=>'90 000 F','icon'=>'briefcase','img'=>'assets/img/annonces/bureau.jpg'],
];

// Formate un montant en FCFA : 15000 => « 15 000 F »
function fcfa(int $n): string { return number_format($n,0,',',' ').' F'; }
