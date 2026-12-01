<style id="maquette-menu-budget">
/* ===== MAQUETTE - menu du budget selon la reference du client (SPEC_HE v2.0 §3, navigation_reference) =====
   de droite a gauche : hamburger, הזמנות ותשלומים, תשלומים לביצוע, מעקב תקציבי, אומדנים והצעות מחיר ; ספקים / משימות a gauche.
   Le hamburger contient les memes 4 ecrans + les tableaux de recapitulation (הזמנות, חשבונות, תשלומים, חשבוניות חסרות).
   Pas de compteurs d'alertes : le cahier n'accepte que de vrais compteurs (a brancher sur le site). */
.mq-bt { height:auto !important; min-height:60px; display:flex; align-items:center; flex-wrap:nowrap; padding:0 16px; direction:rtl; position:relative;
  width:100vw; max-width:100vw; box-sizing:border-box; gap:10px; }
.mq-bt > ul.menu-list { display:none !important; }   /* l'ancienne liste du site est remplacee dans la maquette */
.mq-bt .mq-nav { list-style:none; display:flex; margin:0; padding:0; align-items:center; flex:1 1 auto; justify-content:center; gap:10px; min-width:0; overflow:hidden; }
.mq-bt .mq-nav a, .mq-bt .mq-panel a { display:inline-flex; align-items:center; gap:7px; color:#fff; text-decoration:none; font-size:14px; padding:6px 12px;
  border-radius:8px; white-space:nowrap; }
.mq-bt .mq-nav a:hover { background-color:rgba(255,255,255,0.18); }
.mq-bt .mq-nav a.mq-cur { background-color:#e8f3df; color:#1a3d2a; font-weight:700; }
.mq-bt .mq-nav a i { font-size:16px; }
.mq-bt .mq-nav .mq-sepv { color:#fff; font-size:16px; user-select:none; }   /* « | » blanc, comme li.separator du menu des taches */
.mq-bt .mq-ham { display:none; flex:0 0 auto; background:none; border:none; color:#fff; font-size:26px; cursor:pointer; padding:0 6px; line-height:1; }
.mq-bt .mq-actions { display:flex; align-items:center; gap:10px; flex-shrink:0; }
.mq-bt .mq-actions a { margin-left:0 !important; }
.mq-bt .mq-actions .btn-tasks, .mq-bt .mq-actions .btn-attach-suppliers { font-size:14px !important; padding:5px 15px !important; border:1px solid #fff; border-radius:10px; }
/* panneau du hamburger : sous la barre, colle a droite */
.mq-bt .mq-panel { display:none; position:absolute; top:100%; right:20px; z-index:1000; background:#6b804d; border:none; border-radius:0 0 10px 10px;
  box-shadow:none; padding:10px 15px; width:max-content; direction:rtl; }   /* meme style que le panneau du menu des taches, couleur de la barre du budget */
.mq-bt .mq-panel.open { display:flex; flex-direction:column; gap:8px; }
.mq-bt .mq-panel a { display:flex; color:#fff; width:100%; box-sizing:border-box; font-size:14px; font-weight:700; padding:6px 10px; }   /* flex (pas inline-flex) : sinon le panneau prend la largeur des 4 liens cote a cote */
.mq-bt .mq-panel a:hover { background:rgba(255,255,255,0.18); }
.mq-bt .mq-panel a.mq-cur { background:#e8f3df; color:#1a3d2a; font-weight:700; }
.mq-bt .mq-panel a i { width:18px; text-align:center; color:inherit; }   /* fond vert du budget : texte et icones blancs */
.mq-bt .mq-panel .mq-sep { border-top:1px solid #e3e6ea; margin:6px 4px; }
.mq-bt .mq-panel .mq-cap { font-size:12px; color:#8a96a3; padding:2px 12px 4px; }
/* comme le menu des taches : 7 items si la place suffit ; sinon les 3 premiers items + hamburger ; sur petit ecran, hamburger seul */
@media (max-width:1250px){ .mq-bt .mq-ham { display:block; } .mq-bt .mq-nav > :nth-child(n+6) { display:none; } }   /* garde 3 items + 2 separateurs */
@media (max-width:640px){ .mq-bt .mq-nav { display:none; } }
@media (max-width:600px){ .mq-bt .mq-actions .btn-tasks, .mq-bt .mq-actions .btn-attach-suppliers { padding:5px 6px !important; font-size:12px !important; } }
</style>
<script>
(function(){
  var bar = Array.prototype.find.call(document.querySelectorAll('.topbar'), function(t){ return t.querySelector('.btn-tasks'); });
  if(!bar) return;
  var old = bar.querySelector('ul.menu-list');
  var B = 'maquettes/';   // les pages de la maquette (base href="/")
  var NAV = [   // les 7 items de la barre du budget du site (menu_budget_reports.php), dans le meme ordre
    ['תקציב', 'fa-table', 'budget.html'],
    ['הזמנות', 'fa-cart-shopping', 'commandes.html'],
    ['חשבונות', 'fa-file-lines', 'comptes.html'],
    ['תשלומים', 'fa-credit-card', 'paiements.html'],
    ['תשלומים לביצוע', 'fa-money-check', 'paiements_virements.html'],
    ['דו"ח חשבוניות חסרות', 'fa-triangle-exclamation', 'paiements_sans_facture.html'],
    ['אומדן תקציבי', 'fa-calculator', 'budget_estimations.html']
  ];
  var TABLES = [   // tableaux de recapitulation : seulement dans le hamburger
    ['הזמנות', 'fa-cart-shopping', 'commandes.html'],
    ['חשבונות', 'fa-file-lines', 'comptes.html'],
    ['תשלומים', 'fa-credit-card', 'paiements.html'],
    ['חשבוניות חסרות', 'fa-triangle-exclamation', 'paiements_sans_facture.html'],
    ['תקציב מסכם', 'fa-list-ol', 'budget_synthese.html'],
    ['תקציב (המסך הקיים)', 'fa-table', 'budget.html']
  ];
  var me = (location.pathname.split('/').pop() || '');
  var SAME = { 'commande_form.html':'commandes.html', 'comptes_paiements.html':'commandes.html', 'estimation_ajout.html':'budget_estimations.html', 'estimation_form.html':'budget_estimations.html', 'paiement_form.html':'paiements.html', 'compte_form.html':'comptes.html' };
  var cur = SAME[me] || me;
  function link(it){ var a = document.createElement('a'); a.href = B + it[2]; a.innerHTML = '<i class="fa-solid ' + it[1] + '"></i><span></span>'; a.querySelector('span').textContent = it[0]; if(it[2] === cur) a.className = 'mq-cur'; return a; }
  var nav = document.createElement('div'); nav.className = 'mq-nav';
  NAV.forEach(function(it, i){
    if(i){ var sp = document.createElement('span'); sp.className = 'mq-sepv'; sp.textContent = '|'; nav.appendChild(sp); }   // separateur comme le menu des taches
    nav.appendChild(link(it));
  });
  var panel = document.createElement('div'); panel.className = 'mq-panel';
  NAV.forEach(function(it){ panel.appendChild(link(it)); });   // le hamburger ouvre les memes items que la barre
  var ham = document.createElement('button'); ham.type = 'button'; ham.className = 'mq-ham'; ham.setAttribute('aria-label', 'menu'); ham.innerHTML = '&#9776;';
  bar.classList.add('mq-bt');
  var act = document.createElement('div'); act.className = 'mq-actions';
  bar.querySelectorAll(':scope > a').forEach(function(a){ act.appendChild(a); });
  bar.insertBefore(ham, bar.firstChild);
  bar.insertBefore(nav, old ? old.nextSibling : null);
  bar.appendChild(act);
  bar.appendChild(panel);
  document.addEventListener('click', function(e){
    if(e.target === ham || ham.contains(e.target)) panel.classList.toggle('open');
    else if(!panel.contains(e.target)) panel.classList.remove('open');
  });
})();
</script>
