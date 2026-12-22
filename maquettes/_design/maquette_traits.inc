<style id="maquette-traits-22-12">
/* ===== 22/12 (photo du client) : lignes des tableaux sur fond BLANC, trait horizontal gris tres clair #e9eeef
   (comme le tableau des taches), aucun trait vertical. En-tetes, cadre arrondi, tailles : inchanges.
   Exceptions qui gardent leur couleur : colonne blanche de separation du budget, lignes de total/sous-total grises,
   contrat ferme vert (budget v2), bords du cadre #C5B8AA. Pas dans tableau / maakav / tache / tableau_de_bord. ===== */
/* fonds blancs (meme precision que les regles bleues, place apres = gagne) */
table.mq-t tr.mq-dark > td.mq-bg, table.mq-t tr.mq-light > td.mq-bg { background-color:#fff !important; }
table.dataTable tbody tr:nth-child(odd) > td, table.dataTable tbody tr:nth-child(odd) > td.sorting_1,
table.dataTable tbody tr:nth-child(even) > td, table.dataTable tbody tr:nth-child(even) > td.sorting_1 { background-color:#fff !important; }
.v2 table.v2t tr.v2d > td, .v2 table.v2t tr.v2l > td { background:#fff !important; }
#chapters_tbody tr.height35:nth-child(n) td, #progress_status_tbody tr.height35:nth-child(n) td, #tasks_tbody tr.height35:nth-child(n) td,
#responsibles_list tr.height35:nth-child(n) td,
#designers_list tr.height35:nth-child(n) td, #suppliers_list tr.height35:nth-child(n) td { background:#fff !important; }
/* trait entre les lignes : gris tres clair (les tableaux qui avaient #eef0f3) */
table.mq-t td, table.v2t td,
#chapters_list td, #responsibles_list td, #progress_status_list td, #tasks_list td, #designers_list td, #suppliers_list td { border-bottom-color:#e9eeef !important; }
/* DataTables : n'avaient aucun trait entre les lignes -> trait gris tres clair dessine DANS la case (ombre interieure :
   aucune hauteur ajoutee), sauf sous la derniere ligne (le cadre est juste dessous) */
table.dataTable tbody td { box-shadow:inset 0 -1px 0 #e9eeef !important; }
table.dataTable tbody tr:last-child > td { box-shadow:none !important; }
</style>
<script>/* fin du bloc maquette-traits-22-12 (balise de fin pour rebuild_mq.js) */</script>
