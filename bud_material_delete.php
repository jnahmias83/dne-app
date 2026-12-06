<?php
// Module budget v2 : retirer un document « חומר לתמחור » (le fichier reste dans uploads/, rien n'est efface du disque)
include 'include/bud_common.php';

$id = (int)@$_POST['id'];
$q = $mysqli->prepare("SELECT m.*, i.id_project FROM dne_bud_materials m LEFT JOIN dne_bud_items i ON i.id = m.id_item WHERE m.id = ?");
$q->bind_param('i', $id); $q->execute(); $q->store_result();
$m = fetch_unique($q);
if (empty($m->id)) { echo 'err:material'; exit; }
$q = $mysqli->prepare("DELETE FROM dne_bud_materials WHERE id = ?");
$q->bind_param('i', $id); $q->execute();
bud_log((int)$m->id_project, (int)$m->id_item, 'material_delete', $m->kind . ' | ' . $m->label, '');
echo 'ok';
