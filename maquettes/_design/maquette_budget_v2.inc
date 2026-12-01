<style id="maquette-budget-v2">
/* ===== MAQUETTE - module budget v2 (SPEC_HE v2.0) : אומדנים והצעות מחיר / מעקב תקציבי / תקציב מסכם =====
   Donnees de demonstration (images du client, B16). Rien n'est enregistre. Tout en hebreu, RTL, aligne a droite. */
.v2 { direction:rtl; text-align:right; max-width:1120px; margin:18px auto 40px; padding:0 12px; font-size:14px; color:#2d3a45; }
.v2 * { box-sizing:border-box; }
.v2-head .v2-proj { font-size:15px; color:#2d3a45; }
.v2-head h1 { color:#173a5b; font-size:28px; font-weight:800; margin:4px 0 2px; }
.v2-head .v2-sub { color:#5b6b78; font-size:14px; margin-bottom:14px; }
.v2-tools { display:flex; flex-wrap:wrap; gap:8px; margin:6px 0 16px; }
.v2-btn { display:inline-flex; align-items:center; gap:6px; border:1px solid #173a5b; background:#fff; color:#173a5b; border-radius:8px; padding:6px 12px;
  font-size:13px; font-weight:700; cursor:pointer; text-decoration:none; }
.v2-btn.prim { background:#173a5b; color:#fff; }
.v2-btn.green { background:#2e7d32; border-color:#2e7d32; color:#fff; }
.v2-btn:hover { opacity:.88; }
.v2-chap { font-size:12px; color:#8a96a3; font-weight:700; margin:18px 4px 6px; }
.v2-item { border:1px solid #d6dbe0; border-radius:10px; background:#fff; margin-bottom:10px; overflow:hidden; }
.v2-item-h { display:flex; align-items:center; gap:10px; padding:8px 12px; background:#f6f8fa; border-bottom:1px solid #e6e9ec; }
.v2-item-h .t { font-weight:800; color:#173a5b; }
.v2-item-h .fold { cursor:pointer; color:#5b6b78; font-size:13px; white-space:nowrap; }
.v2-item-h .menu { margin-inline-start:auto; cursor:pointer; color:#5b6b78; padding:0 6px; font-size:18px; }
.v2-scroll { overflow-x:auto; }
table.v2t { width:100%; border-collapse:collapse !important; border:none !important; border-radius:0 !important; box-shadow:none !important; font-size:13px; }
table.v2t th, table.v2t td { border:none !important; border-bottom:1px solid #eef0f3 !important; padding:6px 10px !important; text-align:right !important;
  background:#fff !important; color:#2d3a45 !important; white-space:nowrap; height:auto !important; }
table.v2t th { background:#173a5b !important; color:#fff !important; font-weight:700; font-size:12px; }
table.v2t td.num, table.v2t th.num { text-align:left !important; direction:ltr; font-variant-numeric:tabular-nums; }
table.v2t tr.est td { color:#8a96a3 !important; }
table.v2t tr.sel td { background:#e7f0fb !important; }
table.v2t tr.closed td { background:#e8f5e9 !important; }
table.v2t tr.sum td { background:#f6f8fa !important; font-weight:700; white-space:normal; }
table.v2t tr.grp td { background:#fff !important; color:#5b6b78 !important; font-weight:700; font-size:12px; }
table.v2t tr.sub td { background:#f6f8fa !important; font-weight:700; }
table.v2t tr.tot td { background:#eef2f6 !important; font-weight:800; }
table.v2t tr.hist td { background:#fafbfc !important; color:#6b7785 !important; font-size:12px; }
.v2 .sup { color:#173a5b; cursor:pointer; font-weight:600; }
.v2 .dots { color:#5b6b78; cursor:pointer; padding:0 4px; font-weight:900; }
.v2 .small { font-size:11px; color:#6b7785; display:block; }
.v2 .note { max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:11px; color:#6b7785; cursor:pointer; display:inline-block; vertical-align:middle; }
.v2 .pdf { color:#c62828; font-weight:800; font-size:11px; cursor:pointer; }
.v2 .pdf.none { color:#9aa5b1; font-weight:600; }
.v2 .add { color:#173a5b; font-weight:700; cursor:pointer; padding:6px 12px; display:inline-block; font-size:13px; }
.v2 .miss { color:#c62828; font-weight:700; }
.v2 input.pct { width:62px; text-align:left; direction:ltr; border:1px solid #c9d3dc; border-radius:6px; padding:2px 4px; font-size:13px; }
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
.v2-box { background:#fff; border-radius:12px; width:min(520px,92vw); box-shadow:0 12px 40px rgba(0,0,0,.25); overflow:hidden; direction:rtl; text-align:right; }
.v2-box .hd { background:#173a5b; color:#fff; padding:10px 14px; font-weight:800; display:flex; align-items:center; gap:8px; }
.v2-box .hd .x { margin-inline-start:auto; cursor:pointer; font-size:20px; line-height:1; }
.v2-box .bd { padding:16px; }
.v2-box .bd label { display:block; font-size:12px; color:#5b6b78; margin:8px 0 3px; }
.v2-box .bd select, .v2-box .bd input[type=text] { width:100%; border:1px solid #c9d3dc; border-radius:8px; padding:6px 8px; font-size:14px; }
.v2-box .ft { padding:10px 16px 14px; display:flex; gap:8px; justify-content:flex-start; }
.v2-choice { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
.v2-choice a { flex:1 1 200px; border:1px solid #d6dbe0; border-radius:12px; padding:16px; text-align:center; text-decoration:none; color:#2d3a45; background:#fff; }
.v2-choice a.alt { background:#eef6e8; border-color:#9cc28a; }
.v2-choice a i { font-size:26px; color:#173a5b; display:block; margin-bottom:6px; }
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
.v2-en .v2, .v2-en .v2-box, .v2-en .v2-pop { direction:ltr; text-align:left; }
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
    if(h){ document.querySelectorAll('tr[data-histof="' + h.getAttribute('data-hist') + '"]').forEach(function(r){ r.style.display = r.style.display === 'table-row' ? 'none' : 'table-row'; }); h.textContent = h.textContent.indexOf('⌄') >= 0 ? h.textContent.replace('⌄','⌃') : h.textContent.replace('⌃','⌄'); }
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

  // ---- langue HE / EN de l'ecran de la liste (maquette seulement : rien n'est enregistre) ----
  var EN = {
    'B16 – בלפור 16 | נתוני הדגמה':'B16 – Balfour 16 | demo data', 'סכומים בש״ח לפני מע״מ':'Amounts in ₪ before VAT',
    'מוקאפ — נתוני הדגמה בלבד, שום דבר לא נשמר':'Mockup — demo data only, nothing is saved',
    'אומדנים והצעות מחיר':'Estimates & Quotes', 'תקציב מסכם':'Budget summary', 'מעקב תקציבי':'Budget tracking',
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
    'אישור':'OK', 'ביטול':'Cancel', 'סגור':'Close',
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
    var els = root.querySelectorAll ? [root].concat(Array.prototype.slice.call(root.querySelectorAll('[title],[placeholder],input[readonly]'))) : [];
    els.forEach(function(el){ ['title','placeholder'].concat(el.readOnly ? ['value'] : []).forEach(function(a){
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
