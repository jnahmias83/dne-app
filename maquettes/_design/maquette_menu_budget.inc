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
.mq-bt .mq-ham { display:block; flex:0 0 auto; background:none; border:none; color:#fff; font-size:26px; cursor:pointer; padding:0 6px; line-height:1; }
.mq-bt .mq-actions { display:flex; align-items:center; gap:10px; flex-shrink:0; }
.mq-bt .mq-actions a { margin-left:0 !important; }
.mq-bt .mq-actions .btn-tasks, .mq-bt .mq-actions .btn-attach-suppliers { font-size:14px !important; padding:5px 15px !important; border:1px solid #fff; border-radius:10px; }
/* panneau du hamburger : sous la barre, colle a droite */
.mq-bt .mq-panel { display:none; position:absolute; top:100%; right:12px; z-index:1000; background:#fff; border:1px solid #d6dbe0; border-radius:12px;
  box-shadow:0 10px 28px rgba(30,45,60,.2); padding:8px; min-width:230px; width:max-content; direction:rtl; }
.mq-bt .mq-panel.open { display:block; }
.mq-bt .mq-panel a { color:#2d3a45; width:100%; box-sizing:border-box; font-size:14px; }
.mq-bt .mq-panel a:hover { background:#eef3ea; }
.mq-bt .mq-panel a.mq-cur { background:#e8f3df; font-weight:700; }
.mq-bt .mq-panel a i { width:18px; text-align:center; color:#4d6b3c; }
.mq-bt .mq-panel .mq-sep { border-top:1px solid #e3e6ea; margin:6px 4px; }
.mq-bt .mq-panel .mq-cap { font-size:12px; color:#8a96a3; padding:2px 12px 4px; }
@media (max-width:900px){ .mq-bt .mq-nav { display:none; } }   /* tablette / telephone : tout passe par le hamburger */
@media (max-width:600px){ .mq-bt .mq-actions .btn-tasks, .mq-bt .mq-actions .btn-attach-suppliers { padding:5px 6px !important; font-size:12px !important; } }
</style>
<script>
(function(){
  var bar = Array.prototype.find.call(document.querySelectorAll('.topbar'), function(t){ return t.querySelector('.btn-tasks'); });
  if(!bar) return;
  var old = bar.querySelector('ul.menu-list');
  var B = 'maquettes/';   // les pages de la maquette (base href="/")
  var NAV = [   // barre verte, dans l'ordre de la reference (de droite a gauche)
    ['הזמנות ותשלומים', 'fa-file-invoice-dollar', 'commandes.html'],
    ['תשלומים לביצוע', 'fa-money-check', 'paiements_virements.html'],
    ['מעקב תקציבי', 'fa-coins', 'budget_suivi.html'],
    ['אומדנים והצעות מחיר', 'fa-calculator', 'budget_estimations.html']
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
  NAV.forEach(function(it){ panel.appendChild(link(it)); });
  var sep = document.createElement('div'); sep.className = 'mq-sep'; panel.appendChild(sep);
  var cap = document.createElement('div'); cap.className = 'mq-cap'; cap.textContent = 'טבלאות ריכוז'; panel.appendChild(cap);
  TABLES.forEach(function(it){ panel.appendChild(link(it)); });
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
