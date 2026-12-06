<?php
// Module budget v2 : ajouter un document « חומר לתמחור » a un סעיף : un fichier ou un lien https
include 'include/bud_common.php';

$id_item = (int)@$_POST['id_item'];
$kind    = (string)@$_POST['kind'];
$label   = trim((string)@$_POST['label']);
$it = bud_item($id_item);
if (!$it) { echo 'err:item'; exit; }

if ($kind === 'link') {
    $url = trim((string)@$_POST['url']);
    if (!preg_match('~^https://~i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) { echo 'err:url'; exit; }
    if ($label === '') $label = $url;
    $file = '';
} else {
    $kind = 'file';
    $url = '';
    $file = bud_save_pdf('file', 'mat');
    if ($file === '' || $file === 'err') { echo 'err:upload'; exit; }
    if ($label === '') $label = basename($_FILES['file']['name']);
}
$q = $mysqli->prepare("INSERT INTO dne_bud_materials (id_item,kind,file_name,url,label,created_by,created_date) VALUES (?,?,?,?,?,?,NOW())");
$q->bind_param('issssi', $id_item, $kind, $file, $url, $label, $bud_user);
$q->execute();
bud_log((int)$it->id_project, $id_item, 'material_add', '', $kind . ' | ' . $label);
echo 'ok';
