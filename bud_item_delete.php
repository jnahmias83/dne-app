<?php
// Module budget v2 : supprimer un סעיף (refuse s'il a deja eu un contrat). Supprime aussi ses offres et documents.
include 'include/bud_common.php';

$id = (int)@$_POST['id'];
$it = bud_item($id);
if (!$it) { echo 'err:item'; exit; }

$q = $mysqli->prepare("SELECT id FROM dne_bud_contracts WHERE id_item = ?");
$q->bind_param('i', $id); $q->execute(); $q->store_result();
if ($q->num_rows > 0) { echo 'err:contract'; exit; }

foreach (['DELETE FROM dne_bud_offers WHERE id_item = ?', 'DELETE FROM dne_bud_materials WHERE id_item = ?', 'DELETE FROM dne_bud_items WHERE id = ?'] as $sql) {
    $q = $mysqli->prepare($sql);
    $q->bind_param('i', $id);
    $q->execute();
}
bud_log((int)$it->id_project, $id, 'item_delete', $it->title, '');
echo 'ok';
