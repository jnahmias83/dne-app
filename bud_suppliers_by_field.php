<?php
// Module budget v2 : <option> des fournisseurs d'un domaine (liste des fournisseurs existante, dne_suppliers)
include 'include/bud_common.php';

$id_field = (int)@$_POST['id_field_of_work'];
$is_en = (@$_POST['lang'] === 'EN');
$q = $mysqli->prepare("SELECT id, name, name_he, nickname, nickname_he FROM dne_suppliers WHERE id_field_of_work = ? ORDER BY " . ($is_en ? 'name' : 'name_he'));
$q->bind_param('i', $id_field); $q->execute(); $q->store_result();
$rows = fetch($q);
$out = '';
foreach ($rows as $s) {
    $n = '#' . (int)$s->id;
    foreach ($is_en ? array($s->name, $s->name_he, $s->nickname, $s->nickname_he) : array($s->name_he, $s->name, $s->nickname_he, $s->nickname) as $v) if (trim((string)$v) !== '') { $n = $v; break; }
    $out .= '<option value="' . (int)$s->id . '">' . htmlspecialchars($n) . '</option>';
}
echo $out;
