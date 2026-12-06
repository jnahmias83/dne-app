<?php
include 'functions/functions.php';
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES) && (int)@$_SERVER['CONTENT_LENGTH'] > 0) {
	echo 'too_large';
	exit;
}

$query = $mysqli->prepare("SELECT name,nickname FROM dne_projects WHERE id = ?");
$query->bind_param("i",$_POST['id_project']);
$query->execute();
$query->store_result();
$project = fetch_unique($query);

$query = $mysqli->prepare("SELECT name,nickname FROM dne_sup_field_of_work WHERE id = ?");
$query->bind_param("i",$_POST['id_field_of_work']);
$query->execute();
$query->store_result();
$field_of_work = fetch_unique($query);

$ceb_name = substr(date('Y-m-d'),0,4).substr(date('Y-m-d'),5,2).substr(date('Y-m-d'),8,2).' - ' .@$field_of_work->name.' - Eval - '.@$project->nickname;
$pdf_evaluation_name = '';

if((int)@$_POST['id'] == 0) {
    $pdf_evaluation_name = '';
	if(isset($_FILES['pdf_evaluation']['name'])) {
		$pdf_evaluation_name = 'pdf_evaluation_'.$project->name.'_'.str_replace(' ','_',$_FILES['pdf_evaluation']['name']);
		move_uploaded_file($_FILES['pdf_evaluation']['tmp_name'],'uploads/'.$pdf_evaluation_name);
	}
	$query = "INSERT INTO dne_budget_costs_eval (name,id_project,id_field_of_work,description,pdf_evaluation,evaluation_cost,evaluation_date) 
			  VALUES(?,?,?,?,?,?,?)";
	$query = $mysqli->prepare($query);
	$query->bind_param('siissds',$ceb_name,$_POST['id_project'],$_POST['id_field_of_work'],$_POST['description'],$pdf_evaluation_name,$_POST['evaluation_cost'],
	                   $_POST['evaluation_date']); 
	$query->execute();
	$new_cost_eval_id = $query->insert_id;
	bud_link_item($new_cost_eval_id);   // module budget v2 : seulement si id_item est envoye
	if($_POST['fromAddCem'] == 'Yes')
		echo $new_cost_eval_id;
	else echo "inserted";
}
else if((int)@$_POST['id'] > 0) {
	$query = "UPDATE dne_budget_costs_eval SET name = ?,id_field_of_work = ?,description = ?,evaluation_cost = ?,evaluation_date = ? WHERE id = ?";
	$query = $mysqli->prepare($query);
	$query->bind_param('sisdsi',$ceb_name,$_POST['id_field_of_work'],$_POST['description'],$_POST['evaluation_cost'],$_POST['evaluation_date'],$_POST['id']);	
	$query->execute();
	
	if(isset($_FILES['pdf_evaluation']['name'])) {
		$pdf_evaluation_name = 'pdf_evaluation_'.$project->name.'_'.str_replace(' ','_',$_FILES['pdf_evaluation']['name']);
		move_uploaded_file($_FILES['pdf_evaluation']['tmp_name'],'uploads/'.$pdf_evaluation_name);
		
		$query = "UPDATE dne_budget_costs_eval SET pdf_evaluation = ? WHERE id = ?";
		$query = $mysqli->prepare($query);
		$query->bind_param('si',$pdf_evaluation_name,$_POST['id']);
		$query->execute();
	}
	bud_link_item((int)$_POST['id']);   // module budget v2 : seulement si id_item est envoye
}

// Module budget v2 : lie cet אומדן au סעיף choisi (id_item > 0) ou retire le lien (id_item = 0).
// Si id_item n'est pas envoye (ancien formulaire), rien ne change. N'ecrit rien a l'ecran.
function bud_link_item($cost_eval_id) {
	global $mysqli;
	if (!isset($_POST['id_item']) || (int)$cost_eval_id <= 0) return;
	$id_item = (int)$_POST['id_item'];
	$q = $mysqli->prepare("UPDATE dne_bud_items SET id_costs_eval = NULL WHERE id_costs_eval = ? AND id <> ?");
	if (!$q) return;   // tables du module absentes : on ne fait rien
	$q->bind_param('ii', $cost_eval_id, $id_item);
	$q->execute();
	if ($id_item > 0) {
		$q = $mysqli->prepare("UPDATE dne_bud_items SET id_costs_eval = ?, updated_date = NOW() WHERE id = ? AND id_project = ?");
		$id_project = (int)$_POST['id_project'];
		$q->bind_param('iii', $cost_eval_id, $id_item, $id_project);
		$q->execute();
	}
	// un סעיף qui n'a plus aucun אומדן ne peut plus avoir l'אומדן comme choix
	$q = $mysqli->prepare("UPDATE dne_bud_items SET chosen_type = NULL WHERE chosen_type = 'estimate' AND estimate_amount IS NULL AND id_costs_eval IS NULL");
	$q->execute();
}
?>