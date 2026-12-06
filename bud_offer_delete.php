<?php
// Module budget v2 : supprimer l'offre d'un fournisseur (seulement si le סעיף est ouvert)
include 'include/bud_common.php';

$id = (int)@$_POST['id'];
$q = $mysqli->prepare("SELECT * FROM dne_bud_offers WHERE id = ?");
$q->bind_param('i', $id); $q->execute(); $q->store_result();
$of = fetch_unique($q);
if (empty($of->id)) { echo 'err:offer'; exit; }
$it = bud_item((int)$of->id_item);
if (!$it || $it->status === 'closed') { echo 'err:closed'; exit; }

$q = $mysqli->prepare("DELETE FROM dne_bud_offers WHERE id = ?");
$q->bind_param('i', $id); $q->execute();
if ($it->chosen_type === 'offer' && (int)$it->id_offer_chosen === $id) {
    $q = $mysqli->prepare("UPDATE dne_bud_items SET chosen_type = NULL, id_offer_chosen = NULL WHERE id = ?");
    $q->bind_param('i', $it->id); $q->execute();
}
bud_log((int)$it->id_project, (int)$it->id, 'offer_delete', $of->id_supplier . ' | ' . $of->amount, '');
echo 'ok';
