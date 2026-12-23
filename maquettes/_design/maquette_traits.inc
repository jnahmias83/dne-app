<style id="maquette-traits-22-12">
/* ===== Tableaux, couleurs du PDF du client (23/12) :
   - trait horizontal entre les lignes #e8edf3, aucun trait vertical ;
   - les DEUX BLEUS ALTERNES seulement sont remplaces : #a9c6e0 -> #ffffff, #d4e4f2 -> #fafcfe
     (chaque ligne garde sa place dans l'alternance ; memes selecteurs que les regles bleues, places apres = gagnent).
   Tous les autres fonds (en-tetes, budget beige/bleu ciel, totaux, contrat ferme vert, tableau des taches...) : inchanges.
   Pas dans tableau_de_bord. ===== */

/* --- trait entre les lignes --- */
table.mq-t td, table.v2t td,
#chapters_list td, #responsibles_list td, #progress_status_list td, #tasks_list td, #designers_list td, #suppliers_list td { border-bottom-color:#e8edf3 !important; }
#meetings_table td { border-bottom-color:#e8edf3 !important; }   /* tableau des taches (tableau, maakav, tache) : trait seulement */
/* DataTables : trait dessine DANS la case (ombre interieure : aucune hauteur ajoutee), sauf sous la derniere ligne */
table.dataTable tbody td { box-shadow:inset 0 -1px 0 #e8edf3 !important; }
table.dataTable tbody tr:last-child > td { box-shadow:none !important; }

/* --- fonds alternes : bleu fonce #a9c6e0 -> #ffffff, bleu clair #d4e4f2 -> #fafcfe --- */
/* maquette-design : tableaux mq-t */
table.mq-t tr.mq-dark > td.mq-bg { background-color:#ffffff !important; }
table.mq-t tr.mq-light > td.mq-bg { background-color:#fafcfe !important; }
/* maquette-design : DataTables (impaires = bleu fonce, paires = bleu clair) */
table.dataTable tbody tr:nth-child(odd) > td, table.dataTable tbody tr:nth-child(odd) > td.sorting_1 { background-color:#ffffff !important; }
table.dataTable tbody tr:nth-child(even) > td, table.dataTable tbody tr:nth-child(even) > td.sorting_1 { background-color:#fafcfe !important; }
/* maquette-budget-v2 */
.v2 table.v2t tr.v2d > td { background:#ffffff !important; }
.v2 table.v2t tr.v2l > td { background:#fafcfe !important; }
/* blocs propres a certains ecrans : limites a la page qui contient le bloc (les memes id de tableau existent ailleurs avec un autre ordre) */
body:has(style#maquette-chapitres) #chapters_tbody tr.height35:nth-child(odd) td { background:#ffffff !important; }
body:has(style#maquette-chapitres) #chapters_tbody tr.height35:nth-child(even) td { background:#fafcfe !important; }
body:has(style#maquette-statuts) #progress_status_tbody tr.height35:nth-child(odd) td { background:#ffffff !important; }
body:has(style#maquette-statuts) #progress_status_tbody tr.height35:nth-child(even) td { background:#fafcfe !important; }
body:has(style#maquette-types) #tasks_tbody tr.height35:nth-child(odd) td { background:#ffffff !important; }
body:has(style#maquette-types) #tasks_tbody tr.height35:nth-child(even) td { background:#fafcfe !important; }
body:has(style#maquette-rapports) #responsibles_list tr.height35:nth-child(odd) td { background:#fafcfe !important; }
body:has(style#maquette-rapports) #responsibles_list tr.height35:nth-child(even) td { background:#ffffff !important; }
body:has(style#maquette-responsables) #responsibles_list tr.height35:nth-child(odd) td { background:#fafcfe !important; }
body:has(style#maquette-responsables) #responsibles_list tr.height35:nth-child(even) td { background:#ffffff !important; }
body:has(style#maquette-np-fournisseurs) #designers_list tr.height35:nth-child(even) td, body:has(style#maquette-np-fournisseurs) #suppliers_list tr.height35:nth-child(even) td { background:#ffffff !important; }
body:has(style#maquette-np-fournisseurs) #designers_list tr.height35:nth-child(odd) td, body:has(style#maquette-np-fournisseurs) #suppliers_list tr.height35:nth-child(odd) td { background:#fafcfe !important; }
/* tableau des taches (tableau, maakav, tache) : lignes de TACHES seulement, en alternance #ffffff / #fafcfe
   (comptees entre elles : les bandes de chapitre ne cassent pas l'alternance). Bandes de chapitre, en-tete, tache cochee
   (vert), tache en relief, pastilles : inchanges. Les lignes impaires restent blanches (deja blanches). */
#meetings_table tr[class^="meeting_"]:nth-child(even of tr[class^="meeting_"]):not(.task-row-highlight):not(.row-darken):not(:has(> td.in-strong-relief)) > td { background-color:#fafcfe !important; }
</style>
<script>/* fin du bloc maquette-traits-22-12 (balise de fin pour rebuild_mq.js) */</script>
