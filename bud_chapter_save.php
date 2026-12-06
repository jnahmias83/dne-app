<?php
// Module budget v2 : creer / modifier un פרק (catalogue commun a tous les projets : numero, nom HE, nom EN)
include 'include/bud_common.php';

$id      = (int)@$_POST['id'];
$code    = trim((string)@$_POST['code']);
$name_he = trim((string)@$_POST['name_he']);
$name_en = trim((string)@$_POST['name_en']);
if ($name_he === '') { echo 'err:title'; exit; }
if (mb_strlen($code) > 20) { echo 'err:code'; exit; }
$sort = is_numeric($code) ? (int)$code : 9999;   // tri par numero

// pas deux פרקים avec le meme numero
if ($code !== '') {
    $q = $mysqli->prepare("SELECT id FROM dne_bud_chapters WHERE code = ? AND id <> ?");
    $q->bind_param('si', $code, $id); $q->execute(); $q->store_result();
    if ($q->num_rows > 0) { echo 'err:duplicate'; exit; }
}

if ($id == 0) {
    $q = $mysqli->prepare("INSERT INTO dne_bud_chapters (code,name_he,name_en,sort_order,created_date) VALUES (?,?,?,?,NOW())");
    $q->bind_param('sssi', $code, $name_he, $name_en, $sort);
    $q->execute();
    bud_log(0, null, 'chapter_add', '', $code . ' ' . $name_he);
} else {
    $q = $mysqli->prepare("SELECT code, name_he FROM dne_bud_chapters WHERE id = ?");
    $q->bind_param('i', $id); $q->execute(); $q->store_result();
    $old = fetch_unique($q);
    if (empty($old->name_he)) { echo 'err:item'; exit; }
    $q = $mysqli->prepare("UPDATE dne_bud_chapters SET code = ?, name_he = ?, name_en = ?, sort_order = ? WHERE id = ?");
    $q->bind_param('sssii', $code, $name_he, $name_en, $sort, $id);
    $q->execute();
    bud_log(0, null, 'chapter_edit', $old->code . ' ' . $old->name_he, $code . ' ' . $name_he);
}
echo 'ok';
