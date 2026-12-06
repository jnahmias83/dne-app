<?php
// Module budget v2 : ajouter / modifier l'offre d'un fournisseur dans un סעיף (montant facultatif, remarque, PDF)
include 'include/bud_common.php';

$id       = (int)@$_POST['id'];
$id_item  = (int)@$_POST['id_item'];
$id_sup   = (int)@$_POST['id_supplier'];
$amount   = bud_amount(@$_POST['amount']);
$remark   = trim((string)@$_POST['remark']);

if ($amount === false) { echo 'err:amount'; exit; }

if ($id == 0) {
    $it = bud_item($id_item);
    if (!$it) { echo 'err:item'; exit; }
    if ($it->status === 'closed') { echo 'err:closed'; exit; }
    if ($id_sup <= 0) { echo 'err:supplier'; exit; }
    $pdf = bud_save_pdf('pdf', 'offer');
    if ($pdf === 'err') { echo 'err:upload'; exit; }
    $q = $mysqli->prepare("INSERT INTO dne_bud_offers (id_item,id_supplier,amount,remark,pdf,created_by,created_date) VALUES (?,?,?,?,?,?,NOW())");
    $q->bind_param('iidssi', $id_item, $id_sup, $amount, $remark, $pdf, $bud_user);
    $q->execute();
    bud_log((int)$it->id_project, $id_item, 'offer_add', '', $id_sup . ' | ' . ($amount === null ? '' : $amount));
    echo 'ok';
} else {
    $q = $mysqli->prepare("SELECT * FROM dne_bud_offers WHERE id = ?");
    $q->bind_param('i', $id); $q->execute(); $q->store_result();
    $of = fetch_unique($q);
    if (empty($of->id)) { echo 'err:offer'; exit; }
    $it = bud_item((int)$of->id_item);
    if (!$it || $it->status === 'closed') { echo 'err:closed'; exit; }
    $pdf = bud_save_pdf('pdf', 'offer');
    if ($pdf === 'err') { echo 'err:upload'; exit; }
    if ($pdf === '') $pdf = $of->pdf;
    $q = $mysqli->prepare("UPDATE dne_bud_offers SET amount = ?, remark = ?, pdf = ? WHERE id = ?");
    $q->bind_param('dssi', $amount, $remark, $pdf, $id);
    $q->execute();
    // une offre choisie qui n'a plus de montant ne peut plus etre le choix
    if ($amount === null && $it->chosen_type === 'offer' && (int)$it->id_offer_chosen === $id) {
        $q = $mysqli->prepare("UPDATE dne_bud_items SET chosen_type = NULL, id_offer_chosen = NULL WHERE id = ?");
        $q->bind_param('i', $it->id); $q->execute();
    }
    bud_log((int)$it->id_project, (int)$it->id, 'offer_edit', $of->amount . ' | ' . $of->remark, ($amount === null ? '' : $amount) . ' | ' . $remark);
    echo 'ok';
}
