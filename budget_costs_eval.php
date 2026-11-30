<?php
include 'include/header.php';
include 'functions/functions.php';

$project_id = @$_GET['project_id'];
$lang_screen = @$_GET['lang_screen'];
$is_en = (@$lang_screen == 'EN');   // hebreu par defaut, comme les autres pages du budget

$query = $mysqli->prepare("SELECT * FROM dne_projects WHERE id = ?");
$query->bind_param("i",$project_id );
$query->execute();
$query->store_result();
$project = fetch_unique($query);

$query = $mysqli->prepare("SELECT bce.id AS id,bce.name AS name,bce.description AS description,
                          bce.pdf_evaluation AS pdf_evaluation,bce.evaluation_cost AS evaluation_cost,
                          bce.evaluation_date AS evaluation_date,sfow.name AS sfow_name,sfow.name_he AS sfow_name_he
                          FROM dne_budget_costs_eval bce
						  LEFT JOIN dne_sup_field_of_work sfow ON bce.id_field_of_work = sfow.id
						  WHERE id_project = ?
						  ORDER BY evaluation_date");
$query->bind_param("i",$project_id);
$query->execute(); 
$query->store_result();
$budget_costs_eval_num_rows = $query->num_rows;
$budget_costs_eval = fetch($query);

include 'menu_budget_reports.php';
?>

        <form method="post" action="" class="form-inline">	
			<div class="container">
			    <div class="row alignCenter marginTop25">
					<div class="col-md-12">
						<a href="projects.php"><img src="images/davidnahmias_logo.png" width="170px" height="170px" /></a>
					</div>
			    </div>
			    <div class="row marginTop15 title">	
					<div class="col-md-12">
						<a id="a_project_title" class="text-decoration-none color-1A5276" href="budget.php?project_id=<?=@$project_id?>&lang_screen=<?=@$lang_screen?>">
						    <strong class="fontSize33 line-height-1em"><?=@$project->nickname?></strong>
							<?php if($is_en){ ?>
							<div class="fontSize26 font-weight-bold cursor-pointer">Project <?=@$project->name?></div>
							<?php } else { ?>
							<div class="fontSize26 font-weight-bold font-family-david cursor-pointer">פרוייקט <?=@$project->name_he?></div>
							<?php } ?>
					    </a>
                        <?php if($is_en){ ?>
                        <div class='fontSize26 font-weight-bold cursor-pointer'>Budget Costs Evaluation Report</div>
                        <?php } else { ?>
                        <div class='fontSize26 font-weight-bold font-family-david cursor-pointer'>דו''ח אומדן תקציבי</div>
                        <?php } ?>
					</div>
			    </div>
				<div class="margin-top-10-x-auto d-flex justify-content-center <?=$is_en ? 'dir-ltr' : 'dir-rtl'?>">
					<div id="div_btns_eval" class="bgColorBrown pt-3 px-3 pb-3 rounded-4 d-flex flex-wrap justify-content-center gap-3">
						<a class="border-black borderRadius10 padding-4x-4y bgColorWhite d-flex flex-column align-items-center justify-content-center text-decoration-none cursor-pointer" onclick="location.href='add_cost_eval.php?id=0&project_id=<?=@$project_id?>&lang_screen=<?=@$lang_screen?>'">
						  <i class='fa fa-plus'></i>
						  <div><?=$is_en ? 'Cost Evaluation' : 'אומדן תקציבי'?></div>
						</a>
						<a class="text-decoration-none d-flex flex-column align-items-center" href="budget_costs_eval_report.php?project_id=<?=@$project_id?>" target="_blank">
						  <img src="images/file-pdf-solid.svg" width="70" height="40" /><?php if($is_en){ ?><strong class="fontSize13">Report</strong><?php } else { ?><strong class="font-family-david">דו''ח</strong><?php } ?>
						</a>
					</div>
				</div>

				<!-- choix de la langue : meme fonctionnement que les autres pages du budget (session seulement) -->
				<div class="row marginTop20 alignCenter">
					<div class="col-12">
						<select id="lang" name="lang" class="width100 height35 border-color-initial" style="padding-left:10px;">
						   <option value="HE" <?php if(!$is_en) echo 'selected'?>>עברית</option>
						   <option value="EN" <?php if($is_en) echo 'selected'?>>English</option>
						</select>
					</div>
				</div>

			    <?php if($budget_costs_eval_num_rows > 0) { ?>		
				<div class="row fontSize14 marginTop15 alignCenter">
					<div align="center" class="col-md-12 mx-2">
						<?php $td_al = $is_en ? 'alignLeft paddingLeft5' : 'alignRight paddingRight5'; ?>
						<table border="1" dir="<?=$is_en ? 'ltr' : 'rtl'?>">
							<tr class="bgColorSilver height50">
								<th class="alignCenter" width="30px;"><?=$is_en ? '&#x2116;' : "מס'"?></th>
								<th class="alignCenter" width="180px;"><?=$is_en ? 'Name' : 'שם <br/> ספק'?></th>
								<th class="alignCenter" width="120px"><?=$is_en ? 'Domain' : 'תחום <br/> ספק'?></th>
								<th class="alignCenter" width="250px;"><?=$is_en ? 'Description' : 'תאור'?></th>
								<th class="alignCenter" width="120px;"><?=$is_en ? 'Evaluation Cost' : 'הערכת עלויות'?></th>
								<th class="alignCenter" width="90px;"><?=$is_en ? 'Evaluation <br/> Date' : 'תאריך <br/> הערכה'?></th>
								<th class="alignCenter" width="40px;">&nbsp;</th>
								<th class="alignCenter" width="40px;">&nbsp;</th>
							</tr>
		
							<?php
							$count = 0;
							foreach($budget_costs_eval as $item) {
								$count++;
								
								$evaluation_date = '';
								if(@$item->evaluation_date != '0000-00-00')
									$evaluation_date = smartDate(@$item->evaluation_date, @$lang_screen);
								
								$evaluation_cost_display = '';
								if(@$item->evaluation_cost > 0) {
								    $evaluation_cost_display = isset($item->evaluation_cost)
									? ((floor($item->evaluation_cost) == $item->evaluation_cost)
									?number_format($item->evaluation_cost,0,'.',',').'&#8362;'
									:number_format($item->evaluation_cost,2,'.',',').'&#8362;')
									:'';
								}
								?>
								<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=<?=@$item->id?>&project_id=<?=@$project_id?>&lang_screen=<?=@$lang_screen?>"><?=@$count?></a></td>
									<td class="<?=$td_al?>"><?=@$item->name?></td>
									<td class="<?=$td_al?>"><?=(!$is_en && @$item->sfow_name_he != '') ? @$item->sfow_name_he : @$item->sfow_name?></td>
									<td class="<?=$td_al?>"><?=@$item->description?></td>
									<td class="<?=$td_al?>"><span dir="ltr"><?php if(@$item->pdf_evaluation != '') { ?><a href="uploads/<?=@$item->pdf_evaluation?>" title="View PDF" target="_blank"><?=@$evaluation_cost_display?></a><?php } else echo @$evaluation_cost_display?></span></td>
									<td class="<?=$td_al?>"><?=@$evaluation_date?></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="<?=$is_en ? 'Edit' : 'עריכה'?>" onclick="location.href='add_cost_eval.php?id=<?=@$item->id?>&project_id=<?=@$project_id?>&lang_screen=<?=@$lang_screen?>'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="<?=$is_en ? 'Delete' : 'מחק'?>" onclick="return removeCostEval(<?=@$item->id?>);" /></td>
								</tr>
								<?php
							}
							?>
						</table>		
					</div>
				</div>
			<?php } ?>
			</div>
		</form> 
	</body>
</html>

<script>
// changement de langue : meme fonctionnement que les autres pages du budget (session seulement, puis rechargement)
$(document).ready(function() {
	$("#lang").change(function(){
		const url = new URL(window.location.href);
		url.searchParams.set('lang_screen',$(this).val());
		let form_data = new FormData();
		form_data.append('lang',$(this).val());
		$.ajax({
			type: 'POST',
			url: 'set_session_lang.php',
			data: form_data,
			cache: false,
			processData: false,
			contentType: false,
			success: function(data){
				window.location.href = url.toString();
			},
		});
	});
});

function removeCostEval(id) {
	if(confirm(<?=$is_en ? '"Are you sure to remove this cost eval?"' : '"האם למחוק אומדן זה?"'?>)) {
        let form_data = new FormData();	
		form_data.append('id',id);			
		$.ajax({
			type: 'POST',
			url: 'cost_eval_delete.php',
			data: form_data,
			cache: false,
			processData: false,
			contentType: false,			
			success: function(data){
				location.reload(true);			
			},
		});		
    }
    return false;
}
</script>

<style>
.btn {
   color: white;
   background-color: #218FD6;
}

.btn:hover {
   color: white;
   background-color: #3370d6;
}

#a_project_title:hover {
	color: grey;
}

#div_btns_eval {
	max-width: 280px;
    width: 100%;
}

.gap-3 {
	gap: 1rem; 
}
</style>