<style id="maquette-traits-22-12">
/* ===== 22/12 (photo du client) : SEULEMENT les lignes separatrices : trait horizontal gris tres clair #e9eeef entre les lignes
   des tableaux (comme le tableau des taches), aucun trait vertical. Fonds bleus alternes, en-tetes, cadre, tailles : inchanges.
   Pas dans tableau / maakav / tache / tableau_de_bord. ===== */
/* trait entre les lignes : gris tres clair (les tableaux qui avaient #eef0f3) */
table.mq-t td, table.v2t td,
#chapters_list td, #responsibles_list td, #progress_status_list td, #tasks_list td, #designers_list td, #suppliers_list td { border-bottom-color:#e9eeef !important; }
/* DataTables : n'avaient aucun trait entre les lignes -> trait gris tres clair dessine DANS la case (ombre interieure :
   aucune hauteur ajoutee), sauf sous la derniere ligne (le cadre est juste dessous) */
table.dataTable tbody td { box-shadow:inset 0 -1px 0 #e9eeef !important; }
table.dataTable tbody tr:last-child > td { box-shadow:none !important; }
</style>
<script>/* fin du bloc maquette-traits-22-12 (balise de fin pour rebuild_mq.js) */</script>
