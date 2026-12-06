<?php
// Module budget v2 : ecran de gestion des פרקים (catalogue commun a tous les projets). Meme style que אומדן תקציבי.
include 'include/header.php';
include 'functions/functions.php';

$project_id = (int)@$_GET['project_id'];
$lang_screen = @$_GET['lang_screen'];
$is_en = (@$lang_screen == 'EN');
function L($he, $en) { global $is_en; return $is_en ? $en : $he; }

$query = $mysqli->prepare("SELECT * FROM dne_projects WHERE id = ?");
$query->bind_param("i",$project_id);
$query->execute();
$query->store_result();
$project = fetch_unique($query);

// פרקים + nombre de סעיפים qui les utilisent (tous projets)
$q = $mysqli->prepare("SELECT c.id, c.code, c.name_he, c.name_en, (SELECT COUNT(*) FROM dne_bud_items i WHERE i.id_chapter = c.id) AS nb
                       FROM dne_bud_chapters c ORDER BY c.sort_order, c.code, c.id");
$q->execute(); $q->store_result();
$chapters = fetch($q);
$nb = 0; foreach ($chapters as $c) $nb++;

include 'menu_budget_reports.php';
$bud_menu_current = 'budget_costs_eval.php';
include 'include/bud_menu.php';
$dir = $is_en ? 'ltr' : 'rtl';
$qs = 'project_id=' . $project_id . '&lang_screen=' . ($is_en ? 'EN' : 'HE');
?>
<link rel="stylesheet" href="css/bud_items.css?v=20261206i" />
		<div class="container">
		    <div class="row alignCenter marginTop25">
				<div class="col-md-12"><a href="projects.php"><img src="images/davidnahmias_logo.png" width="170px" height="170px" /></a></div>
		    </div>
		    <div class="row marginTop15 title">
				<div class="col-md-12">
					<a id="a_project_title" class="text-decoration-none color-1A5276" href="budget.php?<?=$qs?>">
					    <strong class="fontSize33 line-height-1em"><?=@$project->nickname?></strong>
						<?php if($is_en){ ?><div class="fontSize26 font-weight-bold cursor-pointer">Project <?=@$project->name?></div>
						<?php } else { ?><div class="fontSize26 font-weight-bold font-family-david cursor-pointer">פרוייקט <?=@$project->name_he?></div><?php } ?>
				    </a>
                    <?php if($is_en){ ?><div class='fontSize26 font-weight-bold cursor-pointer'>Budget Chapters</div>
                    <?php } else { ?><div class='fontSize26 font-weight-bold font-family-david cursor-pointer'>פרקים</div><?php } ?>
					<div class="small" style="color:#5b6b78"><?=L('רשימה משותפת לכל הפרויקטים (פרקי המפרט הכללי)','List shared by all projects (general specification chapters)')?></div>
				</div>
		    </div>
		</div>

		<div class="bud <?=$dir?>" dir="<?=$dir?>">
			<div class="bud-tools">
				<span class="bud-btn prim" onclick="budChapOpen(null)">+ <?=L('פרק חדש','New chapter')?></span>
				<a class="bud-btn" href="budget_costs_eval.php?<?=$qs?>"><?=L('אומדן תקציבי','Budget Cost Evaluation')?></a>
			</div>
			<?php if ($nb == 0) { ?>
				<div class="empty"><?=L('אין עדיין פרקים. לחצו על « + פרק חדש » כדי להוסיף. עד אז כל הסעיפים תחת « כללי ».','No chapters yet. Click « + New chapter » to add one. Until then all items are under « General ».')?></div>
			<?php } else { ?>
			<div class="bud-scroll"><table class="bud-t">
				<tr><th style="width:90px"><?=L('מס׳ פרק','Chapter no.')?></th><th><?=L('שם (עברית)','Name (Hebrew)')?></th><th><?=L('שם (אנגלית)','Name (English)')?></th><th class="num" style="width:90px"><?=L('סעיפים','Items')?></th><th class="act"></th></tr>
				<?php $k = 0; foreach ($chapters as $c) {
					$js = htmlspecialchars(json_encode(array('id'=>(int)$c->id,'code'=>$c->code,'he'=>$c->name_he,'en'=>$c->name_en,'nb'=>(int)$c->nb), JSON_UNESCAPED_UNICODE), ENT_QUOTES); ?>
				<tr class="<?=$k++ % 2 ? 'r-l' : 'r-d'?>">
					<td><?=htmlspecialchars($c->code)?></td>
					<td><?=htmlspecialchars($c->name_he)?></td>
					<td dir="ltr" style="text-align:<?=$is_en ? 'left' : 'right'?>"><?=htmlspecialchars($c->name_en)?></td>
					<td class="num"><?=(int)$c->nb?></td>
					<td class="act"><img src="images/edit-button.svg" class="cursor-pointer" title="<?=L('עריכה','Edit')?>" onclick="budChapOpen(<?=$js?>)" /><img src="images/delete.svg" class="cursor-pointer" title="<?=L('מחק','Delete')?>" onclick="budChapDel(<?=$js?>)" /></td>
				</tr>
				<?php } ?>
			</table></div>
			<?php } ?>
		</div>

		<div class="modal fade bud-modal dir-<?=$dir?>" id="m_chap" tabindex="-1" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered"><div class="modal-content">
				<div class="modal-header"><button type="button" class="btn-close btn-close-white-small" data-bs-dismiss="modal" aria-label="Close"></button><div class="modal-title" id="m_chap_title"></div></div>
				<div class="modal-body" dir="<?=$dir?>">
					<input type="hidden" id="ch_id" />
					<div class="lab"><?=L('מס׳ פרק (לדוגמה: 10)','Chapter no. (e.g. 10)')?></div><input type="text" id="ch_code" dir="ltr" />
					<div class="lab"><?=L('שם בעברית','Name in Hebrew')?></div><input type="text" id="ch_he" placeholder="<?=L('לדוגמה: עבודות ריצוף וחיפוי','e.g. עבודות ריצוף וחיפוי')?>" />
					<div class="lab"><?=L('שם באנגלית (אופציונלי)','Name in English (optional)')?></div><input type="text" id="ch_en" dir="ltr" />
					<div class="bud-err"></div>
					<hr class="hr-popup"/>
					<div class="marginTop15 marginBottom10 alignCenter" style="direction:rtl">
						<input type="button" class="btn btn-primary text-white font-weight-bold marginLeft10" value="<?=L('שמור','Save')?>" onclick="budChapSave()" />
						<input type="button" class="btn bg-dark text-white font-weight-bold" value="<?=L('ביטול','Cancel')?>" data-bs-dismiss="modal" />
					</div>
				</div>
			</div></div>
		</div>
	</body>
</html>

<script>
var BUD_T = {
	newC: <?=json_encode(L('פרק חדש','New chapter'), JSON_UNESCAPED_UNICODE)?>, editC: <?=json_encode(L('עריכת פרק','Edit chapter'), JSON_UNESCAPED_UNICODE)?>,
	sure: <?=json_encode(L('למחוק פרק זה?','Delete this chapter?'), JSON_UNESCAPED_UNICODE)?>,
	errors: {
		title: <?=json_encode(L('יש להזין שם בעברית','Please enter the Hebrew name'), JSON_UNESCAPED_UNICODE)?>,
		duplicate: <?=json_encode(L('מספר פרק זה כבר קיים','This chapter number already exists'), JSON_UNESCAPED_UNICODE)?>,
		code: <?=json_encode(L('מספר הפרק ארוך מדי','The chapter number is too long'), JSON_UNESCAPED_UNICODE)?>,
		used: <?=json_encode(L('לא ניתן למחוק: יש סעיפים בפרק זה','Cannot delete: some items use this chapter'), JSON_UNESCAPED_UNICODE)?>,
		auth: <?=json_encode(L('החיבור פג, יש להתחבר מחדש','Session expired, please log in again'), JSON_UNESCAPED_UNICODE)?>,
		other: <?=json_encode(L('אירעה שגיאה, נסו שוב','An error occurred, please try again'), JSON_UNESCAPED_UNICODE)?>
	}
};
function budPost(url, data, modalId) {
	var fd = new FormData();
	Object.keys(data).forEach(function(k){ if(data[k] !== undefined && data[k] !== null) fd.append(k, data[k]); });
	var box = modalId ? $('#' + modalId + ' .bud-err') : null;
	if(box) box.text('');
	$.ajax({ type: 'POST', url: url, data: fd, cache: false, processData: false, contentType: false,
		success: function(r){
			r = $.trim(r);
			if(r === 'ok') { location.reload(); return; }
			var code = r.indexOf('err:') === 0 ? r.substr(4) : r;
			var msg = BUD_T.errors[code] || BUD_T.errors.other;
			if(box) box.text(msg); else alert(msg);
		},
		error: function(){ var m = BUD_T.errors.other; if(box) box.text(m); else alert(m); }
	});
}
function budChapOpen(c) {
	$('#m_chap_title').text(c ? BUD_T.editC : BUD_T.newC);
	$('#ch_id').val(c ? c.id : 0); $('#ch_code').val(c ? c.code : ''); $('#ch_he').val(c ? c.he : ''); $('#ch_en').val(c ? c.en : '');
	$('#m_chap .bud-err').text('');
	bootstrap.Modal.getOrCreateInstance(document.getElementById('m_chap')).show();
}
function budChapSave() { budPost('bud_chapter_save.php', { id: $('#ch_id').val(), code: $('#ch_code').val(), name_he: $('#ch_he').val(), name_en: $('#ch_en').val() }, 'm_chap'); }
function budChapDel(c) {
	if(c.nb > 0) { alert(BUD_T.errors.used); return; }
	if(confirm(BUD_T.sure)) budPost('bud_chapter_delete.php', { id: c.id });
}
</script>

<style>
#a_project_title:hover { color: grey; }
</style>
