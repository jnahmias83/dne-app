<?php
// Module budget v2 : סגירת התקשרות sur l'offre choisie (montant final, PDF facultatif)
include 'include/bud_common.php';

$id_item = (int)@$_POST['id_item'];
$final   = bud_amount(@$_POST['final_amount']);

$it = bud_item($id_item);
if (!$it) { echo 'err:item'; exit; }
if ($it->status === 'closed') { echo 'err:closed'; exit; }
if ($it->chosen_type !== 'offer' || empty($it->id_offer_chosen)) { echo 'err:nochoice'; exit; }

$q = $mysqli->prepare("SELECT o.*, s.name_he AS s_name_he, s.name AS s_name, s.nickname_he AS s_nick_he, s.nickname AS s_nick FROM dne_bud_offers o LEFT JOIN dne_suppliers s ON s.id = o.id_supplier WHERE o.id = ? AND o.id_item = ?");
$q->bind_param('ii', $it->id_offer_chosen, $id_item); $q->execute(); $q->store_result();
$of = fetch_unique($q);
if (empty($of->id)) { echo 'err:offer'; exit; }
if ($final === null) $final = (float)$of->amount;          // par defaut : montant de l'offre
if ($final === false) { echo 'err:amount'; exit; }

$pdf = bud_save_pdf('pdf', 'contract');
if ($pdf === 'err') { echo 'err:upload'; exit; }

$q = $mysqli->prepare("SELECT COUNT(*) AS n FROM dne_bud_offers WHERE id_item = ? AND amount IS NOT NULL");
$q->bind_param('i', $id_item); $q->execute(); $q->store_result();
$nb = (int)fetch_unique($q)->n;
$sname = '#' . (int)$of->id_supplier;
foreach (array($of->s_name_he, $of->s_name, $of->s_nick_he, $of->s_nick) as $v) if (trim((string)$v) !== '') { $sname = $v; break; }
$oamt = $of->amount === null ? null : (float)$of->amount;

$q = $mysqli->prepare("INSERT INTO dne_bud_contracts (id_item,id_supplier,id_offer,final_amount,pdf,status,supplier_name_snapshot,offer_amount_snapshot,nb_offers_snapshot,closed_by,closed_date)
                       VALUES (?,?,?,?,?,'closed',?,?,?,?,NOW())");
$q->bind_param('iiidssdii', $id_item, $of->id_supplier, $of->id, $final, $pdf, $sname, $oamt, $nb, $bud_user);
$q->execute();

// 10 % par defaut a la fermeture, sauf si le % a ete modifie a la main
$q = $mysqli->prepare("UPDATE dne_bud_items SET status = 'closed', overrun_pct = IF(overrun_manual = 1, overrun_pct, 10), updated_date = NOW() WHERE id = ?");
$q->bind_param('i', $id_item); $q->execute();

bud_log((int)$it->id_project, $id_item, 'contract_close', $of->amount, $sname . ' | ' . $final);
echo 'ok';
