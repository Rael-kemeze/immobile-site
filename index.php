<?php
// Page d'accueil one-page : les textes sont définis ici, les réglages (plans, numéros) dans config.php
require __DIR__.'/includes/header.php';

// Fonctionnalités : [icône Lucide, titre, description]
$features=[
 ['globe','Recherche par pays','Choisissez votre pays grâce aux drapeaux et parcourez les annonces près de vous.'],
 ['sliders-horizontal','Filtres précis','Prix, ville, vente ou location : trouvez en quelques secondes.'],
 ['rocket','Boost Sponsorisé 1000 F','Placez votre annonce en tête pendant 7 jours.'],
 ['message-circle','WhatsApp direct','Contactez le propriétaire en un clic, sans intermédiaire.'],
 ['heart','Favoris & alertes','Gardez vos coups de cœur et soyez prévenu des nouveautés.'],
 ['monitor','Aussi sur ordinateur','Une grille à 4 colonnes sur grand écran pour comparer plus vite.'],
];
// Questions fréquentes : [question, réponse]
$faq=[
 ['Est-ce vraiment gratuit ?','Oui. Le plan FREE permet de publier 3 annonces avec 3 photos. Les boosts et abonnements sont optionnels.'],
 ['Comment payer un boost ?','Par MTN MoMo ou Orange Money. Envoyez le montant puis la preuve par WhatsApp : votre annonce est mise en avant.'],
 ['Dans quels pays ça marche ?','Au Cameroun, en Côte d’Ivoire, au Sénégal, au Gabon, en RD Congo, au Bénin et dans de plus en plus de pays d’Afrique.'],
 ['Dois-je passer par une agence ?','Non. Vous publiez et échangez directement avec les acheteurs ou locataires.'],
 ['Comment installer l’application ?','Téléchargez l’APK, autorisez l’installation depuis cette source dans les réglages Android, puis ouvrez le fichier.'],
];
// Démo web : question ajoutée seulement si une adresse de démo est configurée
if(DEMO_URL) array_unshift($faq,['Puis-je utiliser l’application sans l’installer ?','Oui : cliquez sur « Essayer dans le navigateur ». Vous utilisez la même application que sur Android, avec les mêmes annonces : créez un compte ou connectez-vous avec votre compte existant.']);
// Avis clients : [nom, ville, note sur 5, texte]
$reviews=[
 ['Carine N.','Bafoussam',5,'J’ai loué mon studio en deux jours. Les appels WhatsApp sont arrivés directement.'],
 ['Éric T.','Douala',5,'Le boost à 1000 F vaut le coup : mes visites ont doublé.'],
 ['Aïcha M.','Abidjan',4,'Simple à utiliser, même depuis mon téléphone. Les filtres sont très pratiques.'],
];
?>
<!-- SECTION D'ACCUEIL : texte à gauche, téléphone à droite (animés par GSAP) -->
<section class="hero pt-28 pb-16 lg:pt-36">
 <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center">
  <div data-hero>
   <span class="inline-flex items-center gap-2 rounded-full bg-primary/10 text-primary px-3 py-1 text-sm font-semibold">Disponible en Afrique <?php foreach(array_keys($COUNTRIES) as $code): ?><span class="fi fi-<?=$code?> rounded-sm"></span><?php endforeach; ?></span>
   <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl leading-tight mt-4">L'immobilier en Afrique, <span class="text-primary">enfin simple</span></h1>
   <p class="text-muted text-lg mt-4 max-w-xl">Vendez, louez, trouvez à Bafoussam, Douala, Abidjan, Dakar et partout en Afrique en 30s. Sans agence.</p>
   <div class="flex flex-wrap gap-3 mt-7">
    <button id="downloadApk" class="btn-primary" data-href="<?=APK_PATH?>"><i data-lucide="download"></i> Télécharger l'APK (32MB)</button>
    <?php if(DEMO_URL): ?><a data-demo id="heroDemo" href="<?=DEMO_URL?>" target="_blank" rel="noopener" class="btn-secondary"><i data-lucide="play-circle"></i> Essayer dans le navigateur</a>
    <?php else: ?><a href="<?=PUBLISH_URL?>" class="btn-secondary"><i data-lucide="monitor"></i> Essayer</a><?php endif; ?>
   </div>
   <ul class="flex flex-wrap gap-x-6 gap-y-2 mt-7 text-sm font-semibold text-muted">
    <li><i data-lucide="check-circle-2" class="inline w-4 text-primary"></i> 500+ annonces</li>
    <li><i data-lucide="check-circle-2" class="inline w-4 text-primary"></i> Gratuit</li>
    <li><i data-lucide="check-circle-2" class="inline w-4 text-primary"></i> MoMo</li>
   </ul>
  </div>
  <div class="flex justify-center" data-hero>
   <!-- Maquette de téléphone en CSS (effet d'inclinaison géré dans main.js) -->
   <div class="phone" id="phone" aria-hidden="true">
    <div class="phone-screen">
     <div class="flex items-center gap-2 font-display font-bold text-sm mb-3"><img src="assets/img/logo.png" width="24" height="24" alt="" class="rounded-[22%]"> IMMOBILE</div>
     <div class="grid grid-cols-2 gap-2">
      <?php foreach($LISTINGS as $i=>$c): $photo=is_file(__DIR__.'/'.$c['img']); // vraie photo présente ? ?>
      <div class="mini-card"><div class="mini-img<?=$photo?' photo':''?>" style="--h:<?=140+$i*8?>">
       <?php if($photo): ?><img src="<?=$c['img']?>" alt="<?=$c['title']?> à <?=$c['city']?>" width="120" height="84"><?php else: // icône provisoire ?><i data-lucide="<?=$c['icon']?>"></i><?php endif; ?>
      </div><b><?=$c['title']?></b><small><?=$c['city']?></small><span><?=$c['price']?></span></div>
      <?php endforeach; ?>
     </div>
    </div>
   </div>
  </div>
 </div>
</section>

<!-- BANDE DÉFILANTE DES VILLES (boucle infinie gérée en JS) -->
<div class="marquee" aria-label="Villes couvertes"><div class="marquee-track" id="marquee">
 <?php foreach($CITIES as $c): ?><span><?=$c?></span><?php endforeach; ?>
</div></div>

<!-- FONCTIONNALITÉS : 6 cartes, apparition au défilement -->
<section id="features" class="section"><div class="max-w-7xl mx-auto px-4">
 <h2 class="h2">Tout pour vendre ou louer vite</h2>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 mt-10">
  <?php foreach($features as $f): ?>
  <article class="card reveal"><span class="icon"><i data-lucide="<?=$f[0]?>"></i></span><h3 class="font-display font-bold text-lg mt-4"><?=$f[1]?></h3><p class="text-muted mt-1 text-sm"><?=$f[2]?></p></article>
  <?php endforeach; ?>
 </div>
</div></section>

<!-- COMMENT ÇA MARCHE : 3 étapes reliées par une ligne animée -->
<section id="how" class="section bg-white"><div class="max-w-5xl mx-auto px-4">
 <h2 class="h2 text-center">Trois étapes, c'est tout</h2>
 <div class="steps mt-12" id="steps">
  <div class="steps-line"><i></i></div>
  <?php foreach([['camera','Publiez','Ajoutez photos, prix et ville depuis votre téléphone.'],['zap','Boostez','Passez en tête avec le badge Sponsorisé.'],['badge-check','Vendez','Recevez les appels et messages WhatsApp.']] as $n=>$s): ?>
  <div class="step"><span class="step-dot"><i data-lucide="<?=$s[0]?>"></i></span><h3 class="font-display font-bold text-lg"><?=($n+1).'. '.$s[1]?></h3><p class="text-muted text-sm"><?=$s[2]?></p></div>
  <?php endforeach; ?>
 </div>
</div></section>

<!-- APERÇU DE L'APPLICATION : carrousel Swiper (captures définies dans config.php, $SCREENS) -->
<section class="section"><div class="max-w-5xl mx-auto px-4">
 <h2 class="h2 text-center">L'application en images</h2>
 <div class="swiper mt-10" id="showcase"><div class="swiper-wrapper">
  <?php foreach($SCREENS as $sc): $existe=is_file(__DIR__.'/'.$sc['img']); // vraie capture présente ? ?>
  <div class="swiper-slide">
   <?php if($existe): ?>
   <div class="shot shot-img"><img src="<?=$sc['img']?>" alt="<?=$sc['title']?> — <?=$sc['sub']?>" loading="lazy"></div>
   <?php else: // visuel provisoire tant que la capture n'est pas ajoutée ?>
   <div class="shot"><i data-lucide="<?=$sc['icon']?>"></i><b><?=$sc['title']?></b><small><?=$sc['sub']?></small></div>
   <?php endif; ?>
  </div>
  <?php endforeach; ?>
 </div><div class="swiper-pagination"></div></div>
</div></section>

<!-- TARIFS : plans lus depuis config.php ($PLANS) -->
<section id="pricing" class="section bg-white"><div class="max-w-7xl mx-auto px-4">
 <h2 class="h2 text-center">Des tarifs simples</h2>
 <label class="toggle"><input type="checkbox" id="freeMode"><span></span> Mode lancement gratuit : tout gratuit</label>
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 mt-8">
  <?php foreach($PLANS as $p): ?>
  <article class="card plan <?=$p['popular']?'plan-pop':''?>">
   <?php if($p['popular']): ?><span class="pop">POPULAR</span><?php endif; ?>
   <h3 class="font-display font-extrabold"><?=$p['name']?></h3>
   <p class="mt-2"><span class="price font-display font-extrabold text-3xl" data-price="<?=$p['price']?>"><?=fcfa($p['price'])?></span> <small class="text-muted"><?=$p['period']?></small></p>
   <ul class="mt-4 space-y-2 text-sm flex-1"><?php foreach($p['features'] as $ft): ?><li><i data-lucide="check" class="inline w-4 text-primary"></i> <?=$ft?></li><?php endforeach; ?></ul>
   <button class="btn-primary justify-center mt-6 choose" data-plan="<?=$p['name']?>" data-price="<?=$p['price']?>">Choisir</button>
  </article>
  <?php endforeach; ?>
 </div>
</div></section>

<!-- AVIS CLIENTS : étoiles générées en JS à partir de data-rating -->
<section class="section"><div class="max-w-7xl mx-auto px-4">
 <h2 class="h2">Ils ont publié sur IMMOBILE</h2>
 <div class="grid gap-5 md:grid-cols-3 mt-10">
  <?php foreach($reviews as $r): ?>
  <figure class="card"><div class="stars text-accent" data-rating="<?=$r[2]?>" aria-label="<?=$r[2]?> sur 5"></div><blockquote class="mt-3 text-sm">“<?=$r[3]?>”</blockquote><figcaption class="mt-4 text-sm font-semibold"><?=$r[0]?> <span class="text-muted font-normal">— <?=$r[1]?></span></figcaption></figure>
  <?php endforeach; ?>
 </div>
</div></section>

<!-- FAQ : accordéon JS avec transition de hauteur -->
<section id="faq" class="section bg-white"><div class="max-w-3xl mx-auto px-4">
 <h2 class="h2 text-center">Questions fréquentes</h2>
 <div class="mt-8" id="faqList">
  <?php foreach($faq as $q): ?>
  <div class="faq"><button aria-expanded="false"><?=$q[0]?><i data-lucide="chevron-down"></i></button><div class="faq-body"><p><?=$q[1]?></p></div></div>
  <?php endforeach; ?>
 </div>
</div></section>

<!-- FORMULAIRE DE CONTACT : envoyé en AJAX vers api/contact.php -->
<section class="section"><div class="max-w-xl mx-auto px-4">
 <h2 class="h2 text-center">Une question ?</h2>
 <form id="contactForm" class="mt-8 grid gap-3" novalidate>
  <input name="name" required placeholder="Votre nom" class="field" aria-label="Nom">
  <input name="email" type="email" required placeholder="Votre e-mail" class="field" aria-label="E-mail">
  <textarea name="message" required rows="4" placeholder="Votre message" class="field" aria-label="Message"></textarea>
  <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
  <button class="btn-primary justify-center">Envoyer</button><p id="contactMsg" role="status" class="text-sm text-center"></p>
 </form>
</div></section>

<!-- APPEL À L'ACTION FINAL : confettis au clic -->
<section id="download" class="bg-primary text-white text-center py-20 px-4">
 <h2 class="font-display font-extrabold text-3xl sm:text-4xl">Prêt à publier ?</h2>
 <p class="mt-3 text-white/80">Gratuit sur Android, en quelques minutes.</p>
 <button id="finalCta" class="btn-white mt-8" data-href="<?=APK_PATH?>">Télécharger IMMOBILE</button>
 <?php if(DEMO_URL): ?><p class="mt-5 text-white/90">ou <a data-demo id="ctaDemo" href="<?=DEMO_URL?>" target="_blank" rel="noopener" class="underline font-semibold">utilisez l’application dans votre navigateur</a>, sans installer</p><?php endif; ?>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
