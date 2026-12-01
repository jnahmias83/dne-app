<style id="maquette-btns-ergo">
/* ===== MAQUETTE - cadre des boutons plus ergonomique (toutes les maquettes du budget qui ont un cadre #div_btns) =====
   Bandeau vert fin, 2 groupes separes par un trait blanc, chacun avec un petit titre :
   - הוספה : + הזמנה / + חשבון / + תשלום, icone dans une pastille de couleur (bleu / orange / vert) ;
   - דו"ח : bouton PDF en 2 parties, l'option « צרף דוחות ספקים » devient un interrupteur dans le bouton.
   Au survol, le bouton monte de 1px avec une ombre legere. Les elements du site (id, onclick, case a cocher) sont gardes : on les deplace seulement. */
#div_btns.mq-ergo { display:inline-flex !important; width:auto !important; flex:0 1 auto; min-width:min-content !important; max-width:calc(100vw - 32px); flex-direction:column !important; align-items:center; justify-content:center; gap:8px; padding:10px 16px !important; border-radius:10px; }   /* ajouts en haut, PDF centre en dessous ; marge egale en haut et en bas */
#div_btns.mq-ergo .mq-col { display:flex; flex-direction:column; align-items:center; gap:4px; }
#div_btns.mq-ergo .mq-cap { color:rgba(255,255,255,.85); font-size:12px; font-weight:700; letter-spacing:.3px; }
#div_btns.mq-ergo .mq-grp { display:flex; align-items:center; justify-content:center; flex-wrap:wrap; gap:6px; }
#div_btns.mq-ergo .mq-divider { width:1px; align-self:stretch; background:rgba(255,255,255,.55); margin:4px 0; }
#div_btns.mq-ergo .mq-pill, #div_btns.mq-ergo .mq-split { background:#fff; border-radius:20px; transition:transform .12s ease, box-shadow .12s ease; }
#div_btns.mq-ergo .mq-pill { display:inline-flex; align-items:center; gap:5px; height:28px; padding:0 10px 0 4px; color:#2d3a45; font-weight:700; font-size:13px;
  cursor:pointer; white-space:nowrap; text-decoration:none; }
#div_btns.mq-ergo .mq-pill:hover, #div_btns.mq-ergo .mq-split:hover { transform:translateY(-1px); box-shadow:0 3px 8px rgba(0,0,0,.18); }
#div_btns.mq-ergo .mq-ic { width:20px; height:20px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-size:10px; flex:0 0 auto; }
/* bouton PDF en 2 parties */
#div_btns.mq-ergo .mq-split { display:inline-flex; align-items:center; height:28px; overflow:hidden; }
#div_btns.mq-ergo .mq-split .mq-pdf { display:inline-flex; align-items:center; gap:8px; height:100%; padding:0 10px; color:#2d3a45; font-weight:700; font-size:13px; text-decoration:none; cursor:pointer; white-space:nowrap; }
#div_btns.mq-ergo .mq-split .mq-pdf i { color:#c62828; font-size:13px; }
#div_btns.mq-ergo .mq-split .mq-pdf:hover { background:#f6f8fa; }
#div_btns.mq-ergo .mq-sw { display:inline-flex; align-items:center; gap:5px; height:100%; padding:0 10px; border-inline-start:1px solid #e3e6ea; color:#5b6b78; font-size:11px; cursor:pointer; white-space:nowrap; position:relative; }
#div_btns.mq-ergo .mq-sw input { position:absolute; opacity:0; width:1px; height:1px; margin:0; }
#div_btns.mq-ergo .mq-track { width:28px; height:15px; border-radius:8px; background:#c9d3dc; position:relative; flex:0 0 auto; transition:background .15s; }
#div_btns.mq-ergo .mq-track::after { content:''; position:absolute; top:2px; right:2px; width:11px; height:11px; border-radius:50%; background:#fff; box-shadow:0 1px 2px rgba(0,0,0,.25); transition:right .15s; }
#div_btns.mq-ergo .mq-sw input:checked + .mq-track { background:#27ae60; }
#div_btns.mq-ergo .mq-sw input:checked + .mq-track::after { right:15px; }
#div_btns.mq-ergo .mq-sw input:focus-visible + .mq-track { outline:2px solid #1a5276; outline-offset:2px; }
/* fond vert tres pale + contour 2px vert du budget (valide par l'utilisateur) : toutes les maquettes du budget */
#div_btns.mq-ergo.mq-light { background:#eef3e6 !important; border:none !important; border-radius:10px !important; box-shadow:inset 0 0 0 2px #6b804d !important; }   /* contour 2px dessine A L'INTERIEUR : le fond ne peut pas depasser */   /* contour bien visible : couleur de la barre du budget */
#div_btns.mq-ergo.mq-light .mq-pill, #div_btns.mq-ergo.mq-light .mq-split { border:1px solid #c9d6b8; }
/* petit ecran (telephone) : le bouton PDF et ses interrupteurs s'empilent, rien ne sort de l'ecran */
@media (max-width:600px){
  #div_btns.mq-ergo .mq-split { flex-direction:column; height:auto; border-radius:14px; }
  #div_btns.mq-ergo .mq-split .mq-pdf, #div_btns.mq-ergo .mq-sw { height:30px; width:100%; justify-content:center; }
  #div_btns.mq-ergo .mq-sw { border-inline-start:none; border-top:1px solid #e3e6ea; }
}
@media (max-width:700px){ #div_btns.mq-ergo .mq-divider { display:none; } #div_btns.mq-ergo .mq-pill, #div_btns.mq-ergo .mq-split .mq-pdf { font-size:14px; } }
</style>
<script>
(function(){
  // ajout : icone + couleur selon le type (le mot vient du site, donc HE ou EN)
  function kind(a){ var k = (a.id || '') + ' ' + (a.getAttribute('href') || '') + ' ' + (a.getAttribute('onclick') || '');
    if(/order/.test(k)) return ['fa-cart-shopping','#2e86c1']; if(/account/.test(k)) return ['fa-file-lines','#e67e22'];
    if(/payment/.test(k)) return ['fa-credit-card','#27ae60']; if(/estimation|cost_eval/.test(k)) return ['fa-calculator','#8e44ad']; return ['fa-plus','#1a5276']; }
  function addsOf(box){ return Array.prototype.slice.call(box.querySelectorAll('a[id^="btn_add_"], a[id^="add_new_"], a[href*="estimation_ajout"]')); }
  function pdfOf(box){ var a = box.querySelector('a[onclick*="PdfReport"]'); if(a) return a; var i = box.querySelector('img[src*="file-pdf"]'); return i ? i.closest('a') : null; }
  function apply(){
    var box = document.getElementById('div_btns'); if(!box) return;
    if(!box.classList.contains('mq-ergo')){
      var adds = document.createElement('div'); adds.className = 'mq-grp';
      addsOf(box).forEach(function(a){ adds.appendChild(a); });
      var rep = document.createElement('div'); rep.className = 'mq-grp';
      var split = document.createElement('div'); split.className = 'mq-split';
      var pdf = pdfOf(box); if(pdf) split.appendChild(pdf);
      box.querySelectorAll('input[type="checkbox"]').forEach(function(cb){   // chaque case du cadre devient un interrupteur dans le bouton PDF
        var sp = cb.nextElementSibling && cb.nextElementSibling.tagName === 'SPAN' ? cb.nextElementSibling : null;
        var lab = document.createElement('label'); lab.className = 'mq-sw'; lab.appendChild(cb);
        var tr = document.createElement('span'); tr.className = 'mq-track'; lab.appendChild(tr); if(sp) lab.appendChild(sp); split.appendChild(lab);
      });
      rep.appendChild(split);
      box.innerHTML = ''; if(adds.children.length) box.appendChild(adds); if(split.children.length) box.appendChild(rep);
      box.classList.add('mq-ergo');
      box.classList.add('mq-light');   // fond vert pale + contour 2px du budget, sur toutes les maquettes du budget (valide)
      if(box.parentElement) box.parentElement.style.setProperty('margin-top', '8px', 'important');   /* my-3 de Bootstrap est en !important */
    }
    addsOf(box).forEach(function(a){
      if(a.querySelector('.mq-pill')) return;
      var s = a.querySelector('strong'); var t = s ? s.textContent.trim() : a.textContent.trim(); if(!t) return;
      var k = kind(a);
      a.innerHTML = '<span class="mq-pill"><span class="mq-ic" style="background:' + k[1] + '"><i class="fa-solid ' + k[0] + '"></i></span><span></span></span>';
      a.querySelector('.mq-pill > span:last-child').textContent = '+ ' + t;
      a.style.textDecoration = 'none';
    });
    var pdf = pdfOf(box);
    if(pdf && !pdf.classList.contains('mq-pdf')){
      var st = pdf.querySelector('strong'); var t = st ? st.textContent.trim() : 'PDF';
      pdf.className = 'mq-pdf'; pdf.innerHTML = '<i class="fa-solid fa-file-pdf"></i><span></span>';
      pdf.querySelector('span').textContent = t + ' PDF';
    }
  }
  apply(); window.addEventListener('load', function(){ apply(); setTimeout(apply, 300); });
  setInterval(apply, 700);   // si la page remet ses boutons (changement de langue), on les remet en forme
})();
</script>
