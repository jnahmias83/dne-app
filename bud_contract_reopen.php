<?php
// Module budget v2 : rouvrir un סעיף ferme (le contrat n'est jamais supprime : il passe en 'reopened')
include 'include/bud_common.php';

$id_item = (int)@$_POST['id_item'];
$it = bud_item($id_item);
if (!$it) { echo 'err:item'; exit; }
if ($it->status !== 'closed') { echo 'err:notclosed'; exit; }

$q = $mysqli->prepare("UPDATE dne_bud_contracts SET status = 'reopened', reopened_by = ?, reopened_date = NOW() WHERE id_item = ? AND status = 'closed'");
$q->bind_param('ii', $bud_user, $id_item); $q->execute();
$q = $mysqli->prepare("UPDATE dne_bud_items SET status = 'open', overrun_pct = IF(overrun_manual = 1, overrun_pct, 20), updated_date = NOW() WHERE id = ?");
$q->bind_param('i', $id_item); $q->execute();

bud_log((int)$it->id_project, $id_item, 'contract_reopen', 'closed', 'open');
echo 'ok';
