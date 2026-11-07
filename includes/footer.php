</main>
<!-- Pied de page : marque, liens, pays, contacts et newsletter -->
<footer class="bg-[#0b3d25] text-white/80 pt-16 pb-8">
 <div class="max-w-7xl mx-auto px-4 grid gap-10 md:grid-cols-2 lg:grid-cols-4">
  <div>
   <div class="flex items-center gap-2 font-display font-extrabold text-white text-lg mb-3"><img src="assets/img/logo.png" alt="" width="36" height="36" loading="lazy" class="rounded-[22%]"> <?=APP_NAME?></div>
   <p class="text-sm"><?=APP_SLOGAN?> L'immobilier en Afrique, sans agence.</p>
   <div class="flex gap-3 mt-4"><a href="https://wa.me/237<?=preg_replace('/\s/','',MY_WHATSAPP)?>" aria-label="WhatsApp" class="soc"><i data-lucide="message-circle"></i></a><a href="#" aria-label="Facebook" class="soc"><i data-lucide="facebook"></i></a><a href="#" aria-label="Instagram" class="soc"><i data-lucide="instagram"></i></a></div>
  </div>
  <div><h3 class="text-white font-display font-bold mb-3">Liens rapides</h3><ul class="space-y-2 text-sm"><li><a href="#features">Fonctionnalités</a></li><li><a href="#pricing">Tarifs</a></li><li><a href="#faq">FAQ</a></li><li><a href="#download">Télécharger</a></li></ul></div>
  <div><h3 class="text-white font-display font-bold mb-3">Pays</h3><ul class="space-y-2 text-sm"><?php foreach($COUNTRIES as $code=>$nom): ?><li><span class="fi fi-<?=$code?> rounded-sm"></span> <?=$nom?></li><?php endforeach; ?></ul></div>
  <div><h3 class="text-white font-display font-bold mb-3">Contact</h3>
   <ul class="space-y-2 text-sm"><li>MTN MoMo : <?=$MY_MTN?></li><li>Orange Money : <?=$MY_ORANGE?></li><li>WhatsApp : <?=MY_WHATSAPP?></li><li><a href="mailto:<?=CONTACT_EMAIL?>"><?=CONTACT_EMAIL?></a></li><li>Bafoussam, Cameroun</li></ul>
   <!-- Newsletter : envoyée en AJAX vers api/newsletter.php (champ « website » = piège anti-spam) -->
   <form id="newsletterForm" class="mt-4 flex gap-2" novalidate>
    <input type="email" name="email" required placeholder="Votre e-mail" aria-label="E-mail" class="flex-1 min-w-0 rounded-lg px-3 py-2 text-sm text-[#1A1A1A]">
    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
    <button class="btn-accent !py-2 !px-4 text-sm">OK</button>
   </form><p id="newsletterMsg" class="text-xs mt-2" role="status"></p>
  </div>
 </div>
 <p class="text-center text-xs mt-12 text-white/50">© 2026 <?=APP_NAME?>. Tous droits réservés.</p>
</footer>

<!-- Fenêtre de paiement (ouverte par les boutons « Choisir ») -->
<div id="payModal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="payTitle">
 <div class="modal-box">
  <button class="modal-close" data-close aria-label="Fermer">×</button>
  <h3 id="payTitle" class="font-display font-extrabold text-xl">Plan <span id="payPlan"></span></h3>
  <p class="text-muted text-sm mt-1">Montant : <strong id="payAmount"></strong></p>
  <p class="text-sm mt-4">Envoyez le montant sur l'un de ces numéros, puis envoyez la preuve par WhatsApp :</p>
  <div class="grid gap-2 mt-3">
   <div class="pay-num bg-[#FFCC00]/30"><b>MTN MoMo</b><span><?=$MY_MTN?></span></div>
   <div class="pay-num bg-[#FF7900]/20"><b>Orange Money</b><span><?=$MY_ORANGE?></span></div>
  </div>
  <a id="payWa" target="_blank" rel="noopener" class="btn-primary justify-center w-full mt-4">Envoyer la preuve sur WhatsApp</a>
 </div>
</div>
<?php if(DEMO_URL): ?>
<!-- Fenêtre de démo : l'application web dans un cadre de téléphone (chargée au premier clic) -->
<div id="demoModal" class="modal" hidden role="dialog" aria-modal="true" aria-label="Application IMMOBILE dans le navigateur">
 <div class="demo-wrap">
  <button class="demo-close" data-close aria-label="Fermer">&times;</button>
  <div class="demo-phone">
   <div class="demo-loading">Chargement de l'application…<small>La première ouverture peut prendre quelques secondes.</small></div>
   <iframe id="demoFrame" title="Application IMMOBILE" data-src="<?=DEMO_URL?>" allow="clipboard-write"></iframe>
  </div>
  <p class="demo-note">Même application et mêmes annonces que sur Android. <a href="<?=DEMO_URL?>" target="_blank" rel="noopener" class="underline">Ouvrir en plein écran</a></p>
 </div>
</div>
<?php endif; ?>
<!-- Bibliothèques JS : icônes Lucide, GSAP (animations), Swiper (carrousel), confettis, puis notre script -->
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script src="assets/js/main.js" defer></script>
</body></html>
