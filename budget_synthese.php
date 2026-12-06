<?php
// Module budget v2 : ecran « תקציב מסכם » (maquette 72) - une ligne par סעיף avec le montant retenu, et le total. Lecture seule.
include 'include/header.php';
include 'functions/functions.php';
include 'include/bud_data.php';

$project_id = (int)@$_GET['project_id'];
$lang_screen = @$_GET['lang_screen'];
$is_en = (@$lang_screen == 'EN');
function L($he, $en) { global $is_en; return $is_en ? $en : $he; }

$query = $mysqli->prepare("SELECT * FROM dne_projects WHERE id = ?");
$query->bind_param("i",$project_id);
$query->execute();
$query->store_result();
$project = fetch_unique($query);

$data = bud_load($mysqli, $project_id, $is_en);
$items = $data['items'];

include 'menu_budget_reports.php';
$bud_menu_current = 'budget_costs_eval.php';
include 'include/bud_menu.php';
$dir = $is_en ? 'ltr' : 'rtl';
$q = 'project_id=' . $project_id . '&lang_screen=' . ($is_en ? 'EN' : 'HE');
?>
<link rel="stylesheet" href="css/bud_items.css?v=20261206i" />
		<div class="container">
		    <div class="row alignCenter marginTop25">
				<div class="col-md-12"><a href="projects.php"><img src="images/davidnahmias_logo.png" width="170px" height="170px" /></a></div>
		    </div>
		    <div class="row marginTop15 title">
				<div class="col-md-12">
					<a id="a_project_title" class="text-decoration-none color-1A5276" href="budget.php?<?=$q?>">
					    <strong class="fontSize33 line-height-1em"><?=@$project->nickname?></strong>
						<?php if($is_en){ ?><div class="fontSize26 font-weight-bold cursor-pointer">Project <?=@$project->name?></div>
						<?php } else { ?><div class="fontSize26 font-weight-bold font-family-david cursor-pointer">פרוייקט <?=@$project->name_he?></div><?php } ?>
				    </a>
                    <?php if($is_en){ ?><div class='fontSize26 font-weight-bold cursor-pointer'>Budget Summary</div>
                    <?php } else { ?><div class='fontSize26 font-weight-bold font-family-david cursor-pointer'>תקציב מסכם</div><?php } ?>
					<div class="small" style="color:#5b6b78"><?=L('סכומים בש״ח לפני מע״מ','Amounts in ₪ before VAT')?></div>
				</div>
		    </div>
		</div>

		<div class="bud <?=$dir?>" dir="<?=$dir?>">
			<div class="bud-tools">
				<a class="bud-btn" href="budget_costs_eval.php?<?=$q?>"><?=L('אומדן תקציבי','Budget Cost Evaluation')?></a>
				<a class="bud-btn" href="budget_suivi.php?<?=$q?>"><?=L('מעקב תקציבי','Budget tracking')?></a>
			</div>
			<?php if (count($items) == 0) { ?>
				<div class="empty"><?=L('אין עדיין סעיפים. יש ליצור סעיפים במסך « אומדן תקציבי ».','No items yet. Create items in the « Budget Cost Evaluation » screen.')?></div>
			<?php } else { ?>
			<div class="bud-scroll"><table class="bud-t">
				<tr><th><?=L('סעיף','Item')?></th><th><?=L('קבלן / ספק','Contractor / supplier')?></th><th class="num"><?=L('סכום ₪','Amount ₪')?></th></tr>
				<?php $tot = 0; $k = 0; $missing = 0;
				foreach ($items as $it) {
					$cls = $it->kind === 'closed' ? 'closed' : ($it->kind === 'estimate' ? 'est' : '');
					$stripe = $it->kind === 'closed' ? '' : ($k++ % 2 ? 'r-l' : 'r-d');
					if ($it->base === null) $missing++; else $tot += $it->base; ?>
				<tr class="<?=$cls?> <?=$stripe?> <?=$it->kind === 'offer' ? 'sel' : ''?>">
					<td><?=str_pad((int)$it->item_no, 2, '0', STR_PAD_LEFT)?> | <?=htmlspecialchars($it->title)?></td>
					<td><?=$it->base === null ? '<span style="color:#c62828">'.L('חסר','Missing').'</span>' : htmlspecialchars($it->sup_name)?><?php if ($it->sub !== '') { ?> <span class="small"><?=htmlspecialchars($it->sub)?></span><?php } ?></td>
					<td class="num"><?=$it->base === null ? '—' : ($it->kind === 'estimate' ? '(' . bud_data_fmt($it->base) . ')' : bud_data_fmt($it->base))?></td>
				</tr>
				<?php } ?>
				<tr class="sum"><td colspan="2"><?=L('סה״כ','Total')?><?php if ($missing) { ?> <span class="small">(<?=$missing?> <?=L('סעיפים ללא סכום','items without amount')?>)</span><?php } ?></td><td class="num"><?=bud_data_fmt($tot)?></td></tr>
			</table></div>
			<div class="bud-legend">
				<span><i style="background:#e8f5e9;border:1px solid #9cc28a"></i><?=L('חוזה סגור','Closed contract')?></span>
				<span><b><?=L('הצעה נבחרת','Selected quote')?></b> (<?=L('שורה מודגשת','bold row')?>)</span>
				<span>(<?=L('אפור בסוגריים','grey in brackets')?>) <?=L('אומדן','Estimate')?></span>
			</div>
			<?php } ?>
		</div>
	</body>
</html>
