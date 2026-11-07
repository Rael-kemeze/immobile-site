<?php
// En-tête commun : balises SEO, polices, bibliothèques CSS et barre de navigation
require_once __DIR__.'/../config.php';
// Titre et description utilisés pour le référencement et le partage social
$title=APP_NAME.' — Immobilier en Afrique : vendre, louer, trouver';
$desc="Vendez, louez ou trouvez un logement au Cameroun, en Côte d'Ivoire, au Sénégal et partout en Afrique en 30 secondes. Sans agence. Application ".APP_NAME.".";
?><!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=$title?></title>
<meta name="description" content="<?=$desc?>">
<meta name="theme-color" content="#0F6B3F">
<link rel="canonical" href="<?=APP_URL?>/">
<meta property="og:type" content="website"><meta property="og:title" content="<?=$title?>">
<meta property="og:description" content="<?=$desc?>"><meta property="og:image" content="<?=APP_URL?>/assets/img/logo.png">
<meta property="og:url" content="<?=APP_URL?>/"><meta property="og:locale" content="fr_FR">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="favicon.ico"><link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<!-- Polices Google, carrousel Swiper, drapeaux et Tailwind CSS (via CDN) -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<!-- Couleurs et polices de la marque pour Tailwind -->
<script>tailwind.config={theme:{extend:{colors:{primary:'#0F6B3F',accent:'#F59E0B',bg:'#F8FAF8',muted:'#6B7280'},fontFamily:{display:['"Plus Jakarta Sans"','sans-serif'],sans:['Inter','sans-serif']}}}}</script>
<link rel="stylesheet" href="assets/css/style.css">
<!-- Données structurées schema.org (entreprise locale, Bafoussam) pour Google -->
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"LocalBusiness","name":"<?=APP_NAME?>","description":"<?=$desc?>","url":"<?=APP_URL?>","email":"<?=CONTACT_EMAIL?>","telephone":"+237<?=preg_replace('/\s/','',MY_WHATSAPP)?>","image":"<?=APP_URL?>/assets/img/logo.png","address":{"@type":"PostalAddress","addressLocality":"Bafoussam","addressRegion":"Ouest","addressCountry":"CM"},"areaServed":["Cameroun","Côte d'Ivoire","Sénégal","Gabon","RD Congo","Bénin"]}
</script>
</head>
<body class="font-sans text-[#1A1A1A] bg-bg antialiased">
<!-- Barre de navigation fixe, avec flou d'arrière-plan au défilement -->
<header id="navbar" class="fixed top-0 inset-x-0 z-50 transition-all">
 <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
  <a href="#top" class="flex items-center gap-2 font-display font-extrabold text-lg">
   <img src="assets/img/logo.png" alt="" width="36" height="36" class="rounded-[22%] shadow-sm"> <?=APP_NAME?>
  </a>
  <!-- Menu bureau (masqué sur mobile) -->
  <nav class="hidden md:flex gap-7 text-sm font-medium" aria-label="Navigation principale">
   <a data-nav href="#features">Fonctionnalités</a><a data-nav href="#how">Comment ça marche</a>
   <a data-nav href="#pricing">Tarifs</a><a data-nav href="#download">Télécharger</a>
   <?php if(DEMO_URL): ?><a data-demo href="<?=DEMO_URL?>" target="_blank" rel="noopener" class="text-primary font-bold">Essayer dans le navigateur</a><?php endif; ?>
  </nav>
  <a href="<?=PUBLISH_URL?>" class="hidden md:inline-flex btn-primary !py-2 !px-4 text-sm">Publier une annonce</a>
  <!-- Bouton hamburger animé (mobile) -->
  <button id="burger" class="md:hidden p-2" aria-label="Menu" aria-expanded="false" aria-controls="mobileMenu"><span></span><span></span><span></span></button>
 </div>
 <!-- Menu mobile déroulant -->
 <div id="mobileMenu" class="md:hidden">
  <a data-nav href="#features">Fonctionnalités</a><a data-nav href="#how">Comment ça marche</a>
  <a data-nav href="#pricing">Tarifs</a><a data-nav href="#download">Télécharger</a>
  <?php if(DEMO_URL): ?><a data-demo href="<?=DEMO_URL?>" target="_blank" rel="noopener" class="text-primary font-bold">Essayer dans le navigateur</a><?php endif; ?>
  <a href="<?=PUBLISH_URL?>" class="btn-primary justify-center">Publier une annonce</a>
 </div>
</header>
<main id="top">
