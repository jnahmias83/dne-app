<?php
// Module budget v2 : enregistre le % de depassement d'un סעיף modifie a la main dans « מעקב תקציבי » (0 et decimales acceptes)
include 'include/bud_common.php';

$id_item = (int)@$_POST['id_item'];
$pct = trim(str_replace(',', '.', (string)@$_POST['pct']));
$it = bud_item($id_item);
if (!$it) { echo 'err:item'; exit; }
if ($pct === '' || !is_numeric($pct) || (float)$pct < 0 || (float)$pct > 999) { echo 'err:amount'; exit; }
$pct = round((float)$pct, 2);

$q = $mysqli->prepare("UPDATE dne_bud_items SET overrun_pct = ?, overrun_manual = 1, updated_date = NOW() WHERE id = ?");
$q->bind_param('di', $pct, $id_item);
$q->execute();
bud_log((int)$it->id_project, $id_item, 'overrun_pct', (string)$it->overrun_pct, (string)$pct);
echo 'ok';
