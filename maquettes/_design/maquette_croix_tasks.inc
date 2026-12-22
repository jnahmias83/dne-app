<style id="maquette-croix-tasks">
/* ===== 22/12 (demande client) : croix en haut a droite des ecrans du menu Taches -> retour au tableau des taches du projet.
   Toujours a droite (hebreu et anglais), juste sous les barres de menu. Sur le site : un simple lien <a> dans le PHP. ===== */
#mq-croix-tasks { position:absolute; right:16px; z-index:20; width:38px; height:38px; box-sizing:border-box;
  display:flex; align-items:center; justify-content:center; border-radius:50%;
  border:1.5px solid #1a5276; background:#fff; color:#1a5276 !important; font-size:18px; font-weight:700; line-height:1;
  text-decoration:none !important; cursor:pointer; transition:background .15s; }
#mq-croix-tasks:hover { background:#e7eef5; }
@media (max-width:600px){ #mq-croix-tasks { right:8px; } }
</style>
<script>
(function(){
  // lien : celui de la page vers le tableau des taches du projet (sinon construit avec l'id du projet)
  function tasksUrl(){
    var a = document.querySelector('a[href^="meetings.php?project_id="]');
    if(a) return a.getAttribute('href');
    var ids = ['project_id','id_project','id'];
    for(var i=0;i<ids.length;i++){ var e = document.getElementById(ids[i]); if(e && /^\d+$/.test(e.value || '')) return 'meetings.php?project_id=' + e.value; }
    return 'meetings.php';
  }
  // place : juste sous la derniere barre de menu du haut
  function place(x){
    var bottom = 0;
    document.querySelectorAll('nav, .topbar').forEach(function(b){
      var r = b.getBoundingClientRect();
      if(r.height > 0 && r.top + window.scrollY < 250) bottom = Math.max(bottom, r.bottom + window.scrollY);
    });
    x.style.top = (bottom + 12) + 'px';
  }
  function go(){
    if(document.getElementById('mq-croix-tasks')) return;
    var x = document.createElement('a');
    x.id = 'mq-croix-tasks'; x.href = tasksUrl(); x.innerHTML = '&#x2715;';
    x.title = 'רשימת המשימות'; x.setAttribute('aria-label', 'רשימת המשימות');
    document.body.appendChild(x);
    place(x);
    window.addEventListener('resize', function(){ place(x); });
    setTimeout(function(){ place(x); }, 600);   // apres la pose des barres par les autres blocs
  }
  if(document.readyState === 'complete') go(); else window.addEventListener('load', go);
})();
</script>
