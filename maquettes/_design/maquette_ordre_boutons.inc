<style id="maquette-ordre-boutons"></style>
<script>
/* ===== MAQUETTE - ordre des boutons : « שמור » (bleu) TOUJOURS A DROITE de « ביטול / בטל » (noir), sur toutes les maquettes =====
   Quand les deux boutons sont cote a cote (meme ligne) et que שמור est a gauche, on echange leurs places dans la page.
   Verifie aussi dans les popups au moment ou elles s'ouvrent (toutes les 500 ms). Aucun onclick ni id n'est modifie. */
(function(){
  var SAVE = ['שמור', 'Save'], CANCEL = ['ביטול', 'בטל', 'Cancel'];
  function txt(e){ return ((e.tagName === 'INPUT' ? e.value : e.textContent) || '').trim(); }
  function vis(e){ return e.offsetParent !== null && e.offsetWidth > 0; }
  function swap(a, b){ var t = document.createElement('span'); a.parentNode.insertBefore(t, a); b.parentNode.insertBefore(a, b); t.parentNode.insertBefore(b, t); t.parentNode.removeChild(t); }
  function fix(){
    var btns = Array.prototype.filter.call(document.querySelectorAll('input[type=button], input[type=submit], button'), vis);
    btns.forEach(function(s){
      if(SAVE.indexOf(txt(s)) < 0) return;
      var c = Array.prototype.find.call(s.parentNode.children, function(x){ return x !== s && vis(x) && CANCEL.indexOf(txt(x)) >= 0; });
      if(!c) return;
      var a = s.getBoundingClientRect(), b = c.getBoundingClientRect();
      if(Math.abs(a.top - b.top) > 5 || a.left > b.left) return;   // pas sur la meme ligne, ou deja dans le bon ordre
      swap(s, c);
      if(s.getBoundingClientRect().left < c.getBoundingClientRect().left) swap(s, c);   // si l'echange n'a pas aide, on revient comme avant
    });
  }
  window.addEventListener('load', function(){ fix(); setTimeout(fix, 600); });
  setInterval(fix, 500);
})();
</script>
