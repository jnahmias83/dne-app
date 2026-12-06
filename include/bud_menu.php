<?php // Module budget v2 : barre verte du budget habillee comme la maquette (memes liens que menu_budget_reports.php, qui doit etre inclus avant) ?>
<!-- barre verte du budget : habillage de la maquette, sur cette page seulement (memes liens que menu_budget_reports.php) -->
<style>
.bud-bt { height:auto !important; min-height:60px; display:flex; align-items:center; flex-wrap:nowrap; padding:0 16px; direction:rtl; position:relative; gap:10px; }
.bud-bt > ul.menu-list { display:none !important; }
.bud-bt .bud-nav { display:flex; align-items:center; flex:1 1 auto; justify-content:center; gap:10px; min-width:0; overflow:hidden; }
.bud-bt .bud-nav a, .bud-bt .bud-panel a { display:inline-flex; align-items:center; gap:7px; color:#fff; text-decoration:none; font-size:14px; padding:6px 12px; border-radius:8px; white-space:nowrap; }
.bud-bt .bud-nav a:hover { background-color:rgba(255,255,255,0.18); }
.bud-bt .bud-nav a.bud-cur, .bud-bt .bud-panel a.bud-cur { background-color:#e8f3df; color:#1a3d2a; font-weight:700; }
.bud-bt .bud-nav a i { font-size:16px; }
.bud-bt .bud-nav .bud-sepv { color:#fff; font-size:16px; user-select:none; }
.bud-bt .bud-ham { display:none; flex:0 0 auto; background:none; border:none; color:#fff; font-size:26px; cursor:pointer; padding:0 6px; line-height:1; }
.bud-bt .bud-actions { display:flex; align-items:center; gap:10px; flex-shrink:0; }
.bud-bt .bud-actions a { margin-left:0 !important; font-size:14px !important; padding:5px 15px !important; border:1px solid #fff; border-radius:10px; }
.bud-bt .bud-panel { display:none; position:absolute; top:100%; right:20px; z-index:1000; background:#6b804d; border-radius:0 0 10px 10px; padding:10px 15px; width:max-content; direction:rtl; }
.bud-bt .bud-panel.open { display:flex; flex-direction:column; gap:8px; }
.bud-bt .bud-panel a { display:flex; width:100%; box-sizing:border-box; font-weight:700; padding:6px 10px; }
.bud-bt .bud-panel a:hover { background:rgba(255,255,255,0.18); }
.bud-bt .bud-panel a i { width:18px; text-align:center; }
@media (max-width:1250px){ .bud-bt .bud-ham { display:block; } .bud-bt .bud-nav > :nth-child(n+6) { display:none; } }
@media (max-width:640px){ .bud-bt .bud-nav { display:none; } }
@media (max-width:600px){ .bud-bt .bud-actions a { padding:5px 6px !important; font-size:12px !important; } }
</style>
<script>
(function(){
  var BUD_MENU_CUR = <?=json_encode(isset($bud_menu_current) ? $bud_menu_current : 'budget_costs_eval.php')?>;   // item mis en valeur
  var bar = Array.prototype.find.call(document.querySelectorAll('.topbar'), function(t){ return t.querySelector('.btn-tasks'); });
  if(!bar) return;
  var old = bar.querySelector('ul.menu-list'); if(!old) return;
  var ICON = { 'budget.php':'fa-table', 'orders.php':'fa-cart-shopping', 'accounts.php':'fa-file-lines', 'payments.php':'fa-credit-card',
               'payments_wires.php':'fa-money-check', 'payments_missing_invoice.php':'fa-triangle-exclamation', 'budget_costs_eval.php':'fa-calculator' };
  var links = Array.prototype.map.call(old.querySelectorAll('li > a'), function(a){ return { href: a.getAttribute('href'), text: a.textContent.trim() }; });
  function mk(l){ var a = document.createElement('a'); a.href = l.href; var page = (l.href || '').split('?')[0];
    a.innerHTML = '<i class="fa-solid ' + (ICON[page] || 'fa-circle') + '"></i><span></span>'; a.querySelector('span').textContent = l.text;
    if(page === BUD_MENU_CUR) a.className = 'bud-cur'; return a; }
  var nav = document.createElement('div'); nav.className = 'bud-nav';
  links.forEach(function(l, i){ if(i){ var s = document.createElement('span'); s.className = 'bud-sepv'; s.textContent = '|'; nav.appendChild(s); } nav.appendChild(mk(l)); });
  var panel = document.createElement('div'); panel.className = 'bud-panel';
  links.forEach(function(l){ panel.appendChild(mk(l)); });
  var ham = document.createElement('button'); ham.type = 'button'; ham.className = 'bud-ham'; ham.setAttribute('aria-label', 'menu'); ham.innerHTML = '&#9776;';
  var act = document.createElement('div'); act.className = 'bud-actions';
  bar.querySelectorAll(':scope > a').forEach(function(a){ act.appendChild(a); });
  bar.classList.add('bud-bt');
  bar.insertBefore(ham, bar.firstChild); bar.insertBefore(nav, old.nextSibling); bar.appendChild(act); bar.appendChild(panel);
  document.addEventListener('click', function(e){ if(e.target === ham || ham.contains(e.target)) panel.classList.toggle('open'); else if(!panel.contains(e.target)) panel.classList.remove('open'); });
})();
</script>
