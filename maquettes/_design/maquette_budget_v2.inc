<style id="maquette-budget-v2">
/* ===== MAQUETTE - module budget v2 (SPEC_HE v2.0) : אומדן תקציבי / מעקב תקציבי / תקציב מסכם =====
   Donnees de demonstration (images du client, B16). Rien n'est enregistre. Tout en hebreu, RTL, aligne a droite. */
.v2 { direction:rtl; text-align:right; max-width:1120px; margin:18px auto 40px; padding:0 12px; font-size:14px; color:#2d3a45; }
.v2 * { box-sizing:border-box; }
.v2 .v2-head { text-align:center !important; margin-bottom:14px; }   /* comme les autres ecrans du budget : tout centre */
.v2-head .v2-sub { color:#5b6b78; font-size:14px; margin:6px 0 8px; }
.v2-tools { display:flex; flex-wrap:wrap; gap:8px; margin:6px 0 16px; justify-content:center; }   /* boutons centres */
.v2-btn { display:inline-flex; align-items:center; gap:6px; border:1px solid #1a5276; background:#fff; color:#1a5276; border-radius:8px; padding:6px 12px;
  font-size:13px; font-weight:700; cursor:pointer; text-decoration:none; }
.v2-btn.prim { background:#1a5276; color:#fff; }
.v2-btn.green { background:#2e7d32; border-color:#2e7d32; color:#fff; }
.v2-btn:hover { opacity:.88; }
.v2-chap { font-size:15px; color:#5b6b78; font-weight:700; margin:20px 4px 6px; }
.v2-item { margin-bottom:16px; }
.v2-item-h { display:flex; align-items:center; gap:10px; padding:4px 6px 6px; }
.v2-item-h .t { font-weight:700; color:#1a5276; font-size:18px; }
.v2-item-h .fold { cursor:pointer; color:#5b6b78; font-size:15px; white-space:nowrap; }
.v2-item-h .menu { margin-inline-start:auto; cursor:pointer; color:#5b6b78; padding:0 6px; font-size:18px; }
.v2-scroll { overflow-x:auto; }
/* tableaux : meme style que les autres ecrans du budget (cadre #C5B8AA arrondi 14px, en-tete gris #dedede texte #1a5276,
   lignes en alternance bleu fonce #a9c6e0 / bleu clair #d4e4f2, hauteur 35px) */
table.v2t { width:100%; border-collapse:separate !important; border-spacing:0; border:1px solid #C5B8AA !important; border-radius:14px !important; overflow:hidden;
  box-shadow:none !important; background:#fff; font-size:16px; }
table.v2t th, table.v2t td { border:none !important; border-bottom:1px solid #eef0f3 !important; padding:5px 10px !important; text-align:right !important;
  background:#fff !important; color:#212529 !important; white-space:nowrap; height:35px !important; }
table.v2t tr:last-child > td { border-bottom:none !important; }
table.v2t th { background:#dedede !important; color:#1a5276 !important; font-weight:700; height:50px !important; }
table.v2t td.num, table.v2t th.num { text-align:left !important; direction:ltr; font-variant-numeric:tabular-nums; }
.v2 table.v2t tr.v2d > td { background:#a9c6e0 !important; }
.v2 table.v2t tr.v2l > td { background:#d4e4f2 !important; }
.v2 table.v2t tr.est td { color:#5b6b78 !important; }                 /* אומדן : texte gris (pas une offre) */
.v2 table.v2t tr.sel td { font-weight:700; }                         /* offre choisie : en gras */
.v2 table.v2t tr.closed > td { background:#e8f5e9 !important; font-weight:700; }   /* contrat ferme : vert (demande du client) */
.v2 table.v2t tr.sum td, .v2 table.v2t tr.sub td, .v2 table.v2t tr.tot td { background:#dedede !important; color:#1a5276 !important; font-weight:700; white-space:normal; }
.v2 table.v2t tr.grp td { background:#fff !important; color:#1a5276 !important; font-weight:700; }
.v2 table.v2t tr.addrow td { background:#fff !important; }
.v2 table.v2t tr.hist td { color:#5b6b78 !important; font-size:14px; }
.v2 .sup { color:#173a5b; cursor:pointer; font-weight:600; }
.v2 .dots { color:#5b6b78; cursor:pointer; padding:0 4px; font-weight:900; }
.v2 .small { font-size:13px; color:#6b7785; display:block; }
.v2 .note { max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:14px; color:#6b7785; cursor:pointer; display:inline-block; vertical-align:middle; }
.v2 .pdf { color:#c62828; font-weight:800; font-size:14px; cursor:pointer; }
.v2 .pdf.none { color:#9aa5b1; font-weight:600; }
.v2 .add { color:#1a5276; font-weight:700; cursor:pointer; padding:2px 6px; display:inline-block; font-size:15px; }
.v2 .miss { color:#c62828; font-weight:700; }
.v2 input.pct { width:66px; text-align:left; direction:ltr; border:1px solid #c9d3dc; border-radius:6px; padding:2px 4px; font-size:15px; background:#fff; }
.v2 .warn { color:#c62828; font-size:11px; }
.v2-bar { display:flex; height:14px; border-radius:7px; overflow:hidden; background:#e6e9ec; margin:6px 0 4px; }
.v2-bar span { display:block; height:100%; }
.v2-legend { display:flex; flex-wrap:wrap; gap:14px; font-size:12px; color:#5b6b78; }
.v2-legend i { display:inline-block; width:10px; height:10px; border-radius:2px; margin-inline-end:4px; vertical-align:middle; }
.v2-kpi { margin:14px 0 6px; font-size:14px; }
.v2-foot { margin-top:14px; font-size:15px; }
/* fenetres */
.v2-modal { position:fixed; inset:0; background:rgba(20,30,40,.35); display:none; align-items:center; justify-content:center; z-index:3000; }
.v2-modal.open { display:flex; }
/* fenetres : classes du site (modal-content, modal-header, btn-close-white-small, hr-popup, btn-primary / bg-dark) ; fond vert du budget */
.v2-modal .modal-dialog { margin:0; width:min(400px,92vw); max-width:none; }
#m-add .modal-dialog { width:min(500px,92vw); }   /* 2 choix cote a cote */
.v2-modal .modal-content { overflow:hidden; text-align:center; }
.v2-modal .modal-header { background:#6b804d !important; color:#fff; }
.v2-modal .modal-title { color:#fff; font-size:18px; font-weight:700; }
.v2-modal .modal-body input[type=text], .v2-modal .modal-body select { display:block; width:60%; min-width:220px; margin:5px auto 0; border:1px solid #c9d3dc; border-radius:8px; padding:5px 8px; font-size:14px; text-align:center; }
.v2-modal .modal-body input[readonly] { background:#f2f2f2; }
.v2-choice { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
.v2-choice a { flex:1 1 200px; border:1px solid #d6dbe0; border-radius:12px; padding:16px; text-align:center; text-decoration:none; color:#2d3a45; background:#fff; }
.v2-choice a.alt { background:#eef6e8; border-color:#9cc28a; }
.v2-choice a i { font-size:26px; color:#1a5276; display:block; margin-bottom:6px; }
.v2-choice a b { display:block; font-size:15px; }
.v2-choice a small { color:#6b7785; }
.v2-list div { padding:7px 4px; border-bottom:1px solid #eef0f3; display:flex; gap:8px; align-items:center; }
.v2-list div .rm { margin-inline-start:auto; color:#c62828; cursor:pointer; font-size:12px; }
.v2-pop { position:absolute; background:#fff; border:1px solid #d6dbe0; border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,.18); padding:6px; z-index:2500; display:none; min-width:170px; }
.v2-pop.open { display:block; }
.v2-pop a { display:block; padding:7px 10px; color:#2d3a45; text-decoration:none; border-radius:6px; font-size:13px; }
.v2-pop a:hover { background:#eef3f8; }
/* choix de langue HE / EN (ecran de la liste) : en EN tout passe de gauche a droite */
.v2-lang { margin-inline-start:auto; border:1px solid #173a5b; border-radius:8px; padding:4px 8px; font-size:13px; font-weight:700; color:#173a5b; background:#fff; }
.v2-en .v2, .v2-en .v2-pop, .v2-en .v2-modal .modal-content { direction:ltr; text-align:left; }
.v2-en table.v2t th, .v2-en table.v2t td { text-align:left !important; }
.v2-en table.v2t td.num, .v2-en table.v2t th.num { text-align:right !important; }
.v2-demo { background:#fff8e1; border:1px solid #f1d589; color:#7a5a00; border-radius:8px; padding:6px 10px; font-size:12px; margin-bottom:10px; display:inline-block; }
</style>
<script>
/* fonctionnement de la maquette : rien n'est envoye au serveur */
(function(){
  function fmt(n){ return Math.round(n).toLocaleString('en-US'); }
  window.v2open = function(id){ var m = document.getElementById(id); if(m) m.classList.add('open'); };
  document.addEventListener('click', function(e){
    var t = e.target;
    if(t.classList && (t.classList.contains('x') || t.classList.contains('v2-cancel'))){ var m = t.closest('.v2-modal'); if(m) m.classList.remove('open'); }
    if(t.classList && t.classList.contains('v2-modal')) t.classList.remove('open');
    // historique d'un contrat ferme : afficher / masquer
    var h = t.closest && t.closest('[data-hist]');
    if(h){ document.querySelectorAll('tr[data-histof="' + h.getAttribute('data-hist') + '"]').forEach(function(r){ r.style.display = r.style.display === 'table-row' ? 'none' : 'table-row'; }); h.textContent = h.textContent.indexOf('⌄') >= 0 ? h.textContent.replace('⌄','⌃') : h.textContent.replace('⌃','⌄'); stripe(); }
    // menu du fournisseur (3 points ou nom)
    var pop = document.getElementById('v2-supmenu');
    if(pop){
      if(t.closest && (t.closest('.dots') || t.closest('.sup'))){ var r = t.getBoundingClientRect(); pop.style.top = (window.scrollY + r.bottom + 4) + 'px'; pop.style.left = (r.left - 120) + 'px'; pop.classList.add('open'); }
      else if(!pop.contains(t)) pop.classList.remove('open');
    }
  });
  // choix unique (radio) : met a jour la ligne bleue et le resume du סעיף
  document.addEventListener('change', function(e){
    var t = e.target;
    if(t.type === 'radio' && t.name && t.name.indexOf('pick_') === 0){
      var tb = t.closest('table');
      tb.querySelectorAll('tr').forEach(function(r){ r.classList.remove('sel'); });
      var tr = t.closest('tr'); tr.classList.add('sel');
      var s = tb.querySelector('.v2-sumtxt');
      if(s){ s.textContent = 'תקציב נבחר: ' + tr.getAttribute('data-name') + ' — ' + tr.getAttribute('data-amount') + ' ₪'; langApply(s); }
    }
    if(t.id === 'v2-lang') setLang(t.value);
    // % de depassement modifiable : recalcul immediat de la ligne, des sous-totaux et du total
    if(t.classList && t.classList.contains('pct')) recalc();
  });
  document.addEventListener('input', function(e){ if(e.target.classList && e.target.classList.contains('pct')) recalc(); });
  function recalc(){
    var tb = document.getElementById('v2-suivi'); if(!tb) return;
    var G = {}, T = {base:0, paid:0, rem:0, over:0, fc:0};
    tb.querySelectorAll('tr[data-base]').forEach(function(r){
      var base = +r.getAttribute('data-base'), paid = +r.getAttribute('data-paid'), g = r.getAttribute('data-grp');
      var inp = r.querySelector('input.pct'), p = parseFloat(inp.value); if(isNaN(p) || p < 0) p = 0;
      var rem = Math.max(0, base - paid), over = rem * p / 100, fc = base + over;
      r.querySelector('.rem').textContent = fmt(rem); r.querySelector('.over').textContent = fmt(over); r.querySelector('.fc').textContent = fmt(fc);
      G[g] = G[g] || {base:0, paid:0, rem:0, over:0, fc:0};
      [['base',base],['paid',paid],['rem',rem],['over',over],['fc',fc]].forEach(function(x){ G[g][x[0]] += x[1]; T[x[0]] += x[1]; });
    });
    tb.querySelectorAll('tr[data-subof]').forEach(function(r){ var s = G[r.getAttribute('data-subof')] || {}; ['base','paid','rem','over','fc'].forEach(function(k){ var c = r.querySelector('.' + k); if(c) c.textContent = fmt(s[k] || 0); }); });
    var tr = tb.querySelector('tr.tot'); if(tr) ['base','paid','rem','over','fc'].forEach(function(k){ var c = tr.querySelector('.' + k); if(c) c.textContent = fmt(T[k]); });
    var f = document.getElementById('v2-foot');
    if(f) f.textContent = 'תקציב ללא חריגות: ' + fmt(T.base) + ' | שולם: ' + fmt(T.paid) + ' | חריגות: ' + fmt(T.over) + ' | תחזית: ' + fmt(T.fc) + ' | שיעור חריגה משוקלל: ' + (T.base ? (T.over / T.base * 100).toFixed(1) : '0') + '%';
  }
  window.addEventListener('load', recalc);
  // lignes en alternance bleu fonce / bleu clair, comme les autres tableaux du budget (seulement les lignes visibles de donnees)
  function stripe(){
    document.querySelectorAll('table.v2t').forEach(function(tb){ var k = 0;
      tb.querySelectorAll('tr').forEach(function(r){ r.classList.remove('v2d','v2l');
        if(r.querySelector('th') || r.style.display === 'none' || ['grp','sub','tot','sum','addrow','closed'].some(function(c){ return r.classList.contains(c); })) return;
        r.classList.add(k++ % 2 ? 'v2l' : 'v2d'); }); });
  }
  // relance apres le code de design des maquettes (qui colore aussi les lignes) pour garder la bonne alternance
  stripe(); window.addEventListener('load', function(){ stripe(); setTimeout(stripe, 300); setTimeout(stripe, 1200); });

  // ---- langue HE / EN de l'ecran de la liste (maquette seulement : rien n'est enregistre) ----
  var EN = {
    'פרוייקט בלפור 16':'Project Balfour 16','סכומים בש״ח לפני מע״מ':'Amounts in ₪ before VAT',
    'מוקאפ — נתוני הדגמה בלבד, שום דבר לא נשמר':'Mockup — demo data only, nothing is saved',
    'אומדן תקציבי':'Budget estimate', "דו''ח":'Report', 'תקציב מסכם':'Budget summary', 'מעקב תקציבי':'Budget tracking',
    'סעיף חדש':'New item', 'הוספת אומדן':'Add estimate', 'כללי':'General', 'פרק':'Chapter',
    'עבודות ריצוף וחיפוי':'Flooring and cladding works', 'עבודות אלומיניום':'Aluminium works',
    'מערכת חשמל ותאורה':'Electrical and lighting system', 'ריהוט סלון':'Living room furniture', 'ריצוף סלון':'Living room flooring',
    'ריצוף מרפסות':'Balcony flooring', 'חלונות ודלתות חוץ':'Exterior windows and doors',
    'בחירה':'Pick', 'ספק / אומדן':'Supplier / estimate', 'סכום ₪':'Amount ₪', 'מסמך':'Document', 'הערה':'Note', 'ספק':'Supplier',
    'סכום סופי':'Final amount', 'חוזה':'Contract', 'היסטוריה':'History', 'נבחר מתוך':'chosen from', 'הצעות':'quotes',
    'אומדן ראשוני (אופציונלי)':'Initial estimate (optional)', 'אומדן ראשוני':'Initial estimate', 'אומדן':'Estimate',
    'הוסף ספק':'Add supplier', 'תקציב נבחר':'Selected budget', 'סגור התקשרות':'Close contract',
    'כולל הובלה':'incl. delivery', 'לאחר הנחה':'after discount', 'ממתין למסמך':'awaiting document', 'כולל זכוכית בידודית':'incl. insulated glass',
    'ספק ללא סכום — אינו ניתן לבחירה':'Supplier without amount — cannot be selected',
    'אבן ואריח':'Even VeAriach', 'פסיפס ירושלים':'Psifas Jerusalem', 'ריצופי אופק':'Ritzufei Ofek',
    'אלומיניום הרכס':'HaRechess Aluminium', 'חלונות ארבל':'Arbel Windows', 'אלומיניום מודרן':'Modern Aluminium', 'אלומיניום':'Aluminium',
    'כיצד להוסיף את האומדן?':'How do you want to add the estimate?', 'צירוף קובץ PDF':'Attach a PDF file',
    'העלאת אומדן קיים (PDF)':'Upload an existing estimate (PDF)', 'חישוב אומדן במערכת':'Calculate the estimate in the system',
    'בניית אומדן לפי סעיפים, כמויות ומחירים':'Build an estimate by items, quantities and prices',
    'תיאור':'Description', 'לדוגמה':'e.g.', 'פרק (אופציונלי)':'Chapter (optional)',
    'פרקי המפרט הכללי — הרשימה הרשמית תתקבל מהלקוח':'General specification chapters — official list to come from the client',
    'שמור':'Save', 'בטל':'Cancel', 'סגור':'Close',
    '1. תחום (מאגר תחומי הספקים הקיים)':'1. Field (existing list of supplier fields)', 'ריצוף וחיפוי':'Flooring and cladding', 'חשמל':'Electricity',
    '2. ספק המשויך לתחום (מאגר הספקים הקיים)':'2. Supplier of this field (existing list of suppliers)',
    'חומר לתמחור':'Pricing material', 'תוכנית ריצופים':'Flooring plan', 'מפרט טכני':'Technical specification',
    'קישור לתיקיית Dropbox':'Link to Dropbox folder', 'הסר':'Remove', 'הוסף קבצים':'Add files', 'הוסף קישור':'Add link',
    'סגירת התקשרות':'Closing the contract', 'ספק נבחר':'Selected supplier', 'סכום חוזה סופי ₪ (ברירת מחדל: סכום ההצעה)':'Final contract amount ₪ (default: quote amount)',
    'חוזה / הזמנת עבודה (PDF, אפשר להשלים מאוחר יותר)':'Contract / work order (PDF, can be added later)',
    'התקשר לספק':'Call supplier', 'שלח אימייל':'Send email', 'פתח כרטיס ספק':'Open supplier card',
    'תפריט סעיף (פתיחה מחדש)':'Item menu (reopen)', 'תפריט סעיף':'Item menu'
  };
  var KEYS = Object.keys(EN).sort(function(a, b){ return b.length - a.length; });   // les phrases longues d'abord
  var LANG = 'HE';
  function toEn(s){ KEYS.forEach(function(k){ if(s.indexOf(k) >= 0) s = s.split(k).join(EN[k]); }); return s; }
  function langApply(root){
    if(!root) return;
    var w = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false), n;
    while((n = w.nextNode())){ if(n.__he === undefined) n.__he = n.nodeValue; n.nodeValue = LANG === 'EN' ? toEn(n.__he) : n.__he; }
    var els = root.querySelectorAll ? [root].concat(Array.prototype.slice.call(root.querySelectorAll('[title],[placeholder],input[readonly],input[type=button]'))) : [];
    els.forEach(function(el){ ['title','placeholder'].concat(el.readOnly || el.type === 'button' ? ['value'] : []).forEach(function(a){
      if(!el.getAttribute || !el.hasAttribute(a)) return;
      var key = '__he_' + a; if(el[key] === undefined) el[key] = a === 'value' ? el.value : el.getAttribute(a);
      var v = LANG === 'EN' ? toEn(el[key]) : el[key]; if(a === 'value') el.value = v; else el.setAttribute(a, v);
    }); });
  }
  // galerie en EN : ?lang_screen=EN (lecture de l'adresse seulement)
  window.addEventListener('load', function(){
    var s = document.getElementById('v2-lang');
    if(s && /[?&]lang_screen=EN\b/i.test(location.search)){ s.value = 'EN'; setLang('EN'); }
  });
  function setLang(l){
    LANG = l === 'EN' ? 'EN' : 'HE';
    document.body.classList.toggle('v2-en', LANG === 'EN');
    document.querySelectorAll('.v2, .v2-modal, .v2-pop').forEach(langApply);
  }
})();
</script>
