<?php
// Module budget v2 : ecran « מעקב תקציבי » (maquette 71) - suivi : base, paye, reste, % de depassement (modifiable), prevision.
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
$closed = array(); $open = array();
foreach ($items as $it) { if ($it->kind === 'closed') $closed[] = $it; else $open[] = $it; }

// avancement financier
$T = array('base'=>0,'paid'=>0,'rem'=>0,'over'=>0,'fc'=>0); $closed_unpaid = 0; $open_total = 0;
foreach ($items as $it) { if ($it->base === null) continue;
	foreach (array('base','paid','rem','over','fc') as $k) $T[$k] += $it->$k;
	if ($it->kind === 'closed') $closed_unpaid += max(0, $it->base - $it->paid); else $open_total += $it->base; }
$bar_tot = $T['paid'] + $closed_unpaid + $open_total;
$pc = function($v) use ($bar_tot) { return $bar_tot > 0 ? round($v / $bar_tot * 100, 1) : 0; };

include 'menu_budget_reports.php';
$bud_menu_current = 'budget_costs_eval.php';
include 'include/bud_menu.php';
$dir = $is_en ? 'ltr' : 'rtl';
$q = 'project_id=' . $project_id . '&lang_screen=' . ($is_en ? 'EN' : 'HE');

function bud_row($it, $grp, $stripe) {
	$name = $it->base === null ? '<span style="color:#c62828">'.L('חסר','Missing').'</span>' : htmlspecialchars($it->sup_name);
	if ($it->sub !== '') $name .= ' <span class="small">'.htmlspecialchars($it->sub).'</span>';
	$open_amt = ($it->kind === 'estimate') ? '(' . bud_data_fmt($it->base) . ')' : (($it->kind === 'offer') ? bud_data_fmt($it->base) : '');
	$closed_amt = ($it->kind === 'closed') ? bud_data_fmt($it->base) : '';
	$b = $it->base === null ? 0 : $it->base; ?>
	<tr class="<?=$stripe?>" data-grp="<?=$grp?>" data-base="<?=$b?>" data-paid="<?=$it->paid?>" data-item="<?=(int)$it->id?>">
		<td><?=str_pad((int)$it->item_no, 2, '0', STR_PAD_LEFT)?> | <?=htmlspecialchars($it->title)?></td>
		<td><?=$name?></td>
		<td class="num"><?=$open_amt?></td>
		<td class="num"><?=$closed_amt?></td>
		<td class="num"><?=bud_data_fmt($it->paid)?></td>
		<td class="num rem"></td>
		<td class="num"><input class="pct" type="number" step="0.5" min="0" value="<?=htmlspecialchars((string)(0 + $it->pct))?>" <?=$it->base === null ? 'disabled' : ''?> /> % <span class="saved"></span></td>
		<td class="num over"></td>
		<td class="num fc"></td>
	</tr>
<?php }
?>
<link rel="stylesheet" href="css/bud_items.css?v=20261206g" />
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
                    <?php if($is_en){ ?><div class='fontSize26 font-weight-bold cursor-pointer'>Budget Tracking</div>
                    <?php } else { ?><div class='fontSize26 font-weight-bold font-family-david cursor-pointer'>מעקב תקציבי</div><?php } ?>
					<div class="small" style="color:#5b6b78"><?=L('סכומים בש״ח לפני מע״מ','Amounts in ₪ before VAT')?></div>
				</div>
		    </div>
		</div>

		<div class="bud <?=$dir?>" dir="<?=$dir?>" style="max-width:1120px">
			<div class="bud-tools">
				<a class="bud-btn" href="budget_costs_eval.php?<?=$q?>"><?=L('אומדן תקציבי','Budget Cost Evaluation')?></a>
				<a class="bud-btn" href="budget_synthese.php?<?=$q?>"><?=L('תקציב מסכם','Budget summary')?></a>
			</div>
			<?php if (count($items) == 0) { ?>
				<div class="empty"><?=L('אין עדיין סעיפים. יש ליצור סעיפים במסך « אומדן תקציבי ».','No items yet. Create items in the « Budget Cost Evaluation » screen.')?></div>
			<?php } else { ?>
			<div class="bud-kpi"><b><?=L('התקדמות כספית','Financial progress')?></b> — <?=count($closed)?> <?=L('מתוך','of')?> <?=count($items)?> <?=L('סעיפים בהתקשרות סגורה','items with a closed contract')?> (<?=count($items) ? round(count($closed) / count($items) * 100) : 0?>%)</div>
			<div class="bud-bar"><span style="width:<?=$pc($T['paid'])?>%;background:#2e7d32"></span><span style="width:<?=$pc($closed_unpaid)?>%;background:#9cc28a"></span><span style="width:<?=$pc($open_total)?>%;background:#c9d3dc"></span></div>
			<div class="bud-legend">
				<span><i style="background:#2e7d32"></i><?=L('שולם','Paid')?> <?=bud_data_fmt($T['paid'])?></span>
				<span><i style="background:#9cc28a"></i><?=L('סגור שלא שולם','Closed not paid')?> <?=bud_data_fmt($closed_unpaid)?></span>
				<span><i style="background:#c9d3dc"></i><?=L('פתוח','Open')?> <?=bud_data_fmt($open_total)?></span>
			</div>
			<div class="bud-scroll" style="margin-top:12px"><table class="bud-t" id="bud_suivi">
				<tr><th><?=L('סעיף','Item')?></th><th><?=L('ספק','Supplier')?></th><th class="num"><?=L('אומדן / הצעה פתוחה','Estimate / open quote')?></th><th class="num"><?=L('הזמנה סגורה','Closed order')?></th>
				    <th class="num"><?=L('שולם','Paid')?></th><th class="num"><?=L('יתרה','Remaining')?></th><th class="num"><?=L('חריגה %','Overrun %')?></th><th class="num"><?=L('חריגה ₪','Overrun ₪')?></th><th class="num"><?=L('תחזית סופית','Final forecast')?></th></tr>
				<?php if (count($closed)) { ?>
				<tr class="grp"><td colspan="9"><?=L('התקשרויות סגורות','Closed contracts')?></td></tr>
				<?php $k = 0; foreach ($closed as $it) bud_row($it, 'c', $k++ % 2 ? 'r-l' : 'r-d'); ?>
				<tr class="sub" data-subof="c"><td colspan="2"><?=L('סה״כ סגורים','Total closed')?></td><td></td><td class="num base"></td><td class="num paid"></td><td class="num rem"></td><td></td><td class="num over"></td><td class="num fc"></td></tr>
				<?php } if (count($open)) { ?>
				<tr class="grp"><td colspan="9"><?=L('סעיפים פתוחים','Open items')?></td></tr>
				<?php $k = 0; foreach ($open as $it) bud_row($it, 'o', $k++ % 2 ? 'r-l' : 'r-d'); ?>
				<tr class="sub" data-subof="o"><td colspan="2"><?=L('סה״כ פתוחים','Total open')?></td><td class="num base"></td><td></td><td class="num paid"></td><td class="num rem"></td><td></td><td class="num over"></td><td class="num fc"></td></tr>
				<?php } ?>
				<tr class="tot"><td colspan="2"><?=L('סה״כ','Total')?></td><td class="num base" colspan="2"></td><td class="num paid"></td><td class="num rem"></td><td></td><td class="num over"></td><td class="num fc"></td></tr>
			</table></div>
			<div class="bud-foot" id="bud_foot"></div>
			<div class="small" style="margin-top:8px"><?=L('חריגה = יתרה × אחוז / 100 ; תחזית = בסיס + חריגה. שולם = תשלומים לפני מע״מ לספק בפרויקט (כמו מסך התקציב). האחוז ניתן לעריכה ונשמר.','Overrun = remaining × % / 100 ; forecast = base + overrun. Paid = payments before VAT to the supplier in the project (as in the budget screen). The % can be edited and is saved.')?></div>
			<?php } ?>
		</div>
	</body>
</html>

<script>
var BUD_SAVED = <?=json_encode(L('נשמר','saved'), JSON_UNESCAPED_UNICODE)?>, BUD_ERR = <?=json_encode(L('שגיאה','error'), JSON_UNESCAPED_UNICODE)?>;
var BUD_L = <?=json_encode(array('base'=>L('תקציב ללא חריגות','Budget without overruns'),'paid'=>L('שולם','Paid'),'over'=>L('חריגות','Overruns'),'fc'=>L('תחזית','Forecast'),'rate'=>L('שיעור חריגה משוקלל','Weighted overrun rate')), JSON_UNESCAPED_UNICODE)?>;
function budFmt(n){ return (Math.round(n * 100) / 100).toLocaleString('en-US', { maximumFractionDigits: 2 }); }
// recalcul immediat de la ligne, des sous-totaux et du total (meme formule que include/bud_data.php)
function budRecalc(){
	var tb = document.getElementById('bud_suivi'); if(!tb) return;
	var G = {}, T = { base:0, paid:0, rem:0, over:0, fc:0 };
	tb.querySelectorAll('tr[data-base]').forEach(function(r){
		var base = +r.getAttribute('data-base'), paid = +r.getAttribute('data-paid'), g = r.getAttribute('data-grp');
		var p = parseFloat(r.querySelector('input.pct').value); if(isNaN(p) || p < 0) p = 0;
		var rem = Math.max(0, base - paid), over = rem * p / 100, fc = base + over;
		r.querySelector('.rem').textContent = budFmt(rem); r.querySelector('.over').textContent = budFmt(over); r.querySelector('.fc').textContent = budFmt(fc);
		G[g] = G[g] || { base:0, paid:0, rem:0, over:0, fc:0 };
		[['base',base],['paid',paid],['rem',rem],['over',over],['fc',fc]].forEach(function(x){ G[g][x[0]] += x[1]; T[x[0]] += x[1]; });
	});
	tb.querySelectorAll('tr[data-subof]').forEach(function(r){ var s = G[r.getAttribute('data-subof')] || {}; ['base','paid','rem','over','fc'].forEach(function(k){ var c = r.querySelector('.' + k); if(c) c.textContent = budFmt(s[k] || 0); }); });
	var t = tb.querySelector('tr.tot'); if(t) ['base','paid','rem','over','fc'].forEach(function(k){ var c = t.querySelector('.' + k); if(c) c.textContent = budFmt(T[k]); });
	var f = document.getElementById('bud_foot');
	if(f) f.textContent = BUD_L.base + ': ' + budFmt(T.base) + ' | ' + BUD_L.paid + ': ' + budFmt(T.paid) + ' | ' + BUD_L.over + ': ' + budFmt(T.over) + ' | ' + BUD_L.fc + ': ' + budFmt(T.fc) + ' | ' + BUD_L.rate + ': ' + (T.base ? (T.over / T.base * 100).toFixed(1) : '0') + '%';
}
// enregistrement du % (apres 0,6 s sans frappe)
var budTimers = {};
document.addEventListener('input', function(e){
	if(!e.target.classList || !e.target.classList.contains('pct')) return;
	budRecalc();
	var r = e.target.closest('tr'), id = r.getAttribute('data-item'), inp = e.target, mark = r.querySelector('.saved');
	clearTimeout(budTimers[id]);
	budTimers[id] = setTimeout(function(){
		if(inp.value === '' || isNaN(parseFloat(inp.value)) || parseFloat(inp.value) < 0) return;
		var fd = new FormData(); fd.append('id_item', id); fd.append('pct', inp.value);
		$.ajax({ type: 'POST', url: 'bud_overrun_save.php', data: fd, cache: false, processData: false, contentType: false,
			success: function(res){ mark.textContent = $.trim(res) === 'ok' ? '✓ ' + BUD_SAVED : BUD_ERR; setTimeout(function(){ mark.textContent = ''; }, 1500); },
			error: function(){ mark.textContent = BUD_ERR; } });
	}, 600);
});
budRecalc();
</script>
