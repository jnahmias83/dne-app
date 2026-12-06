<?php
// Module budget v2 : choix unique dans un סעיף ouvert : une offre (avec montant) ou l'אומדן
include 'include/bud_common.php';

$id_item = (int)@$_POST['id_item'];
$type    = (string)@$_POST['type'];   // 'offer' / 'estimate'
$id_off  = (int)@$_POST['id_offer'];

$it = bud_item($id_item);
if (!$it) { echo 'err:item'; exit; }
if ($it->status === 'closed') { echo 'err:closed'; exit; }

if ($type === 'offer') {
    $q = $mysqli->prepare("SELECT id FROM dne_bud_offers WHERE id = ? AND id_item = ? AND amount IS NOT NULL");
    $q->bind_param('ii', $id_off, $id_item); $q->execute(); $q->store_result();
    if ($q->num_rows == 0) { echo 'err:offer'; exit; }
    $q = $mysqli->prepare("UPDATE dne_bud_items SET chosen_type = 'offer', id_offer_chosen = ?, updated_date = NOW() WHERE id = ?");
    $q->bind_param('ii', $id_off, $id_item); $q->execute();
} else if ($type === 'estimate') {
    if ($it->estimate_amount === null && empty($it->id_costs_eval)) { echo 'err:estimate'; exit; }
    $q = $mysqli->prepare("UPDATE dne_bud_items SET chosen_type = 'estimate', id_offer_chosen = NULL, updated_date = NOW() WHERE id = ?");
    $q->bind_param('i', $id_item); $q->execute();
} else { echo 'err:type'; exit; }

bud_log((int)$it->id_project, $id_item, 'choose', $it->chosen_type . ' ' . $it->id_offer_chosen, $type . ' ' . ($type === 'offer' ? $id_off : ''));
echo 'ok';
