<?php
include 'functions/functions.php';

$query = $mysqli->prepare("DELETE FROM dne_costs_eval_modul WHERE id_budget_costs_eval = ?");
$query->bind_param("i",$_POST['id']);
$query->execute();

$query = $mysqli->prepare("DELETE FROM dne_budget_costs_eval WHERE id = ?");
$query->bind_param("i",$_POST['id']);
$query->execute();

// module budget v2 : le סעיף qui etait lie a cet אומדן ne pointe plus vers lui (rien ne se passe si les tables du module n'existent pas)
$query = $mysqli->prepare("UPDATE dne_bud_items SET id_costs_eval = NULL, chosen_type = IF(chosen_type = 'estimate' AND estimate_amount IS NULL, NULL, chosen_type) WHERE id_costs_eval = ?");
if ($query) {
	$query->bind_param("i",$_POST['id']);
	$query->execute();
}
?>