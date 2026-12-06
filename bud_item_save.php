<?php
// Module budget v2 : creer / modifier un סעיף (titre, אומדן de depart facultatif, פרק facultatif)
include 'include/bud_common.php';

$id         = (int)@$_POST['id'];
$id_project = (int)@$_POST['id_project'];
$title      = trim((string)@$_POST['title']);
$id_chapter = (int)@$_POST['id_chapter'];
$id_chapter = $id_chapter > 0 ? $id_chapter : null;
$estimate   = bud_amount(@$_POST['estimate_amount']);

if ($title === '') { echo 'err:title'; exit; }
if ($estimate === false) { echo 'err:amount'; exit; }

if ($id == 0) {
    if ($id_project <= 0) { echo 'err:project'; exit; }
    $q = $mysqli->prepare("SELECT COALESCE(MAX(item_no),0)+1 AS n FROM dne_bud_items WHERE id_project = ?");
    $q->bind_param('i', $id_project);
    $q->execute(); $q->store_result();
    $n = (int)fetch_unique($q)->n;
    $q = $mysqli->prepare("INSERT INTO dne_bud_items (id_project,id_chapter,item_no,title,estimate_amount,created_by,created_date) VALUES (?,?,?,?,?,?,NOW())");
    $q->bind_param('iiisdi', $id_project, $id_chapter, $n, $title, $estimate, $bud_user);
    $q->execute();
    $new = $q->insert_id;
    bud_log($id_project, $new, 'item_add', '', $title . ' | ' . ($estimate === null ? '' : $estimate));
    echo 'ok';
} else {
    $it = bud_item($id);
    if (!$it) { echo 'err:item'; exit; }
    $q = $mysqli->prepare("UPDATE dne_bud_items SET title = ?, id_chapter = ?, estimate_amount = ?, updated_date = NOW() WHERE id = ?");
    $q->bind_param('sidi', $title, $id_chapter, $estimate, $id);
    $q->execute();
    // l'אומדן n'existe plus : s'il etait le choix, on retire le choix
    if ($estimate === null && empty($it->id_costs_eval) && $it->chosen_type === 'estimate') {
        $q = $mysqli->prepare("UPDATE dne_bud_items SET chosen_type = NULL WHERE id = ?");
        $q->bind_param('i', $id); $q->execute();
    }
    bud_log((int)$it->id_project, $id, 'item_edit', $it->title . ' | ' . $it->estimate_amount, $title . ' | ' . ($estimate === null ? '' : $estimate));
    echo 'ok';
}
