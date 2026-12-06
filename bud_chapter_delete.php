<?php
// Module budget v2 : supprimer un פרק (refuse si un סעיף, dans n'importe quel projet, l'utilise)
include 'include/bud_common.php';

$id = (int)@$_POST['id'];
$q = $mysqli->prepare("SELECT id FROM dne_bud_items WHERE id_chapter = ?");
$q->bind_param('i', $id); $q->execute(); $q->store_result();
if ($q->num_rows > 0) { echo 'err:used'; exit; }

$q = $mysqli->prepare("SELECT code, name_he FROM dne_bud_chapters WHERE id = ?");
$q->bind_param('i', $id); $q->execute(); $q->store_result();
$old = fetch_unique($q);
if (empty($old->name_he)) { echo 'err:item'; exit; }
$q = $mysqli->prepare("DELETE FROM dne_bud_chapters WHERE id = ?");
$q->bind_param('i', $id); $q->execute();
bud_log(0, null, 'chapter_delete', $old->code . ' ' . $old->name_he, '');
echo 'ok';
