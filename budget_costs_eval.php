<?php
include 'include/header.php';
include 'functions/functions.php';

$project_id = (int)@$_GET['project_id'];
$lang_screen = @$_GET['lang_screen'];
$is_en = (@$lang_screen == 'EN');   // hebreu par defaut, comme les autres pages du budget
function L($he, $en) { global $is_en; return $is_en ? $en : $he; }
function bud_fmt($n) { if($n === null || $n === '') return ''; return (floor($n) == $n) ? number_format($n, 0, '.', ',') : number_format($n, 2, '.', ','); }

$query = $mysqli->prepare("SELECT * FROM dne_projects WHERE id = ?");
$query->bind_param("i",$project_id );
$query->execute();
$query->store_result();
$project = fetch_unique($query);

// ===== module budget v2 : סעיפים, offres, contrats, documents (tables dne_bud_*) =====
$chapters = array();
$q = $mysqli->prepare("SELECT id, code, name_he, name_en, sort_order FROM dne_bud_chapters ORDER BY sort_order, code");
$q->execute(); $q->store_result();
foreach (fetch($q) as $c) $chapters[(int)$c->id] = $c;

$items = array();
$q = $mysqli->prepare("SELECT * FROM dne_bud_items WHERE id_project = ? ORDER BY item_no, id");
$q->bind_param('i', $project_id); $q->execute(); $q->store_result();
foreach (fetch($q) as $it) { $it->offers = array(); $it->contract = null; $it->mat = array(); $it->ce = null; $items[(int)$it->id] = $it; }
$ids = array_keys($items);

if (count($ids) > 0) {
    $in = implode(',', array_map('intval', $ids));   // ids entiers venant de la base
    $q = $mysqli->prepare("SELECT o.*, s.name AS s_name, s.name_he AS s_name_he, s.nickname AS s_nick, s.nickname_he AS s_nick_he, s.phone, s.mobile, s.email_office, s.email_1
                           FROM dne_bud_offers o LEFT JOIN dne_suppliers s ON s.id = o.id_supplier
                           WHERE o.id_item IN ($in) ORDER BY o.id");
    $q->execute(); $q->store_result();
    foreach (fetch($q) as $o) $items[(int)$o->id_item]->offers[] = $o;

    $q = $mysqli->prepare("SELECT * FROM dne_bud_contracts WHERE id_item IN ($in) AND status = 'closed' ORDER BY id");
    $q->execute(); $q->store_result();
    foreach (fetch($q) as $c) $items[(int)$c->id_item]->contract = $c;

    $q = $mysqli->prepare("SELECT * FROM dne_bud_materials WHERE id_item IN ($in) ORDER BY id");
    $q->execute(); $q->store_result();
    foreach (fetch($q) as $m) $items[(int)$m->id_item]->mat[] = $m;

    // אומדן lie (formulaire add_cost_eval) : montant HT = somme des modules s'il y en a, sinon le montant saisi
    $q = $mysqli->prepare("SELECT bce.id, bce.pdf_evaluation, bce.evaluation_cost,
                                  (SELECT SUM(m.quantity * m.price) FROM dne_costs_eval_modul m WHERE m.id_budget_costs_eval = bce.id) AS modules_total,
                                  i.id AS id_item
                           FROM dne_bud_items i JOIN dne_budget_costs_eval bce ON bce.id = i.id_costs_eval
                           WHERE i.id IN ($in)");
    $q->execute(); $q->store_result();
    foreach (fetch($q) as $ce) {
        $ce->amount = ($ce->modules_total !== null && (float)$ce->modules_total > 0) ? (float)$ce->modules_total : (float)$ce->evaluation_cost;
        $items[(int)$ce->id_item]->ce = $ce;
    }
}
// montant de l'אומדן d'un סעיף (null = pas d'אומדן)
// nom du fournisseur selon la langue, avec repli (surnom, puis #id) pour ne jamais afficher une ligne vide
function bud_sup_name($o) { global $is_en; $c = $is_en ? array($o->s_name, $o->s_name_he, $o->s_nick, $o->s_nick_he) : array($o->s_name_he, $o->s_name, $o->s_nick_he, $o->s_nick); foreach ($c as $v) if (trim((string)$v) !== '') return $v; return '#' . (int)$o->id_supplier; }
function item_estimate($it) { if ($it->ce) return $it->ce->amount; return $it->estimate_amount === null ? null : (float)$it->estimate_amount; }

// groupes par פרק : כללי d'abord, puis l'ordre du catalogue
$groups = array(0 => array());
foreach ($chapters as $cid => $c) $groups[$cid] = array();
foreach ($items as $it) { $cid = (int)$it->id_chapter; if (!isset($groups[$cid])) $cid = 0; $groups[$cid][] = $it; }

// domaines (pour « הוסף ספק »)
$q = $mysqli->prepare("SELECT id, sup_type, name, name_he FROM dne_sup_field_of_work ORDER BY sup_type DESC, " . ($is_en ? 'name' : 'name_he'));
$q->execute(); $q->store_result();
$fields = fetch($q);

// ===== anciens אומדנים qui ne sont lies a aucun סעיף (liste d'avant, gardee telle quelle) =====
$query = $mysqli->prepare("SELECT bce.id AS id,bce.name AS name,bce.description AS description,
                          bce.pdf_evaluation AS pdf_evaluation,bce.evaluation_cost AS evaluation_cost,
                          bce.evaluation_date AS evaluation_date,sfow.name AS sfow_name,sfow.name_he AS sfow_name_he
                          FROM dne_budget_costs_eval bce
						  LEFT JOIN dne_sup_field_of_work sfow ON bce.id_field_of_work = sfow.id
						  WHERE bce.id_project = ?
						    AND bce.id NOT IN (SELECT i.id_costs_eval FROM dne_bud_items i WHERE i.id_costs_eval IS NOT NULL)
						  ORDER BY evaluation_date");
$query->bind_param("i",$project_id);
$query->execute();
$query->store_result();
$budget_costs_eval_num_rows = $query->num_rows;
$budget_costs_eval = fetch($query);

include 'menu_budget_reports.php';
$dir = $is_en ? 'ltr' : 'rtl';
?>
<link rel="stylesheet" href="css/bud_items.css?v=20261206i" />
<?php $bud_menu_current = 'budget_costs_eval.php'; include 'include/bud_menu.php'; ?>


        <form method="post" action="" class="form-inline" onsubmit="return false;">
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
                        <div class='fontSize26 font-weight-bold cursor-pointer'>Budget Cost Evaluation</div>
                        <?php } else { ?>
                        <div class='fontSize26 font-weight-bold font-family-david cursor-pointer'>אומדן תקציבי</div>
                        <?php } ?>
					</div>
			    </div>
				<!-- cadre des boutons : comme la maquette (fond vert pale, contour vert du budget, boutons arrondis) -->
				<div class="d-flex justify-content-center" style="margin-top:8px;" dir="<?=$dir?>">
					<div id="div_btns_eval" class="bud-box">
						<a class="bud-pill" href="add_cost_eval.php?id=0&project_id=<?=@$project_id?>&lang_screen=<?=@$lang_screen?>">
							<span class="bud-ic" style="background:#8e44ad"><i class="fa-solid fa-calculator"></i></span><span>+ <?=$is_en ? 'Cost Evaluation' : 'אומדן תקציבי'?></span>
						</a>
						<a class="bud-pill" href="budget_costs_eval_report.php?project_id=<?=@$project_id?>&lang_screen=<?=$is_en ? 'EN' : 'HE'?>" target="_blank">
							<i class="fa-solid fa-file-pdf bud-pdf-i"></i><span><?=$is_en ? 'Report PDF' : 'דו"ח PDF'?></span>
						</a>
					</div>
				</div>

				<!-- choix de la langue : meme fonctionnement que les autres pages du budget (session seulement), habillage de la maquette -->
				<div class="row marginTop20 alignCenter">
					<div class="col-12">
						<span class="bud-lang-box"><i class="fa-solid fa-globe"></i>
						<select id="lang" name="lang">
						   <option value="HE" <?php if(!$is_en) echo 'selected'?>>עברית</option>
						   <option value="EN" <?php if($is_en) echo 'selected'?>>English</option>
						</select></span>
					</div>
				</div>
			</div>

			<!-- ===== סעיפים (module budget v2) ===== -->
			<div class="bud <?=$dir?>" dir="<?=$dir?>">
				<div class="bud-tools"><span class="bud-btn prim" onclick="budItemOpen(0)">+ <?=L('סעיף חדש','New item')?></span>
					<a class="bud-btn" href="budget_synthese.php?project_id=<?=$project_id?>&lang_screen=<?=$is_en ? 'EN' : 'HE'?>"><?=L('תקציב מסכם','Budget summary')?></a>
					<a class="bud-btn" href="budget_suivi.php?project_id=<?=$project_id?>&lang_screen=<?=$is_en ? 'EN' : 'HE'?>"><?=L('מעקב תקציבי','Budget tracking')?></a>
					<a class="bud-btn" href="budget_chapters.php?project_id=<?=$project_id?>&lang_screen=<?=$is_en ? 'EN' : 'HE'?>"><?=L('פרקים','Chapters')?></a></div>
				<?php if (count($items) == 0) { ?>
					<div class="empty"><?=L('אין עדיין סעיפים. לחצו על « + סעיף חדש » כדי להתחיל.','No items yet. Click « + New item » to start.')?></div>
				<?php }
				foreach ($groups as $cid => $list) {
					if (count($list) == 0) continue;
					$cname = $cid == 0 ? L('כללי','General') : trim(($chapters[$cid]->code != '' ? L('פרק','Chapter').' '.$chapters[$cid]->code.' — ' : '').($is_en && $chapters[$cid]->name_en != '' ? $chapters[$cid]->name_en : $chapters[$cid]->name_he));
					?>
					<div class="bud-chap"><?=htmlspecialchars($cname)?></div>
					<?php foreach ($list as $it) {
						$est = item_estimate($it);
						$no = str_pad((int)$it->item_no, 2, '0', STR_PAD_LEFT);
						$nb_amount = 0; foreach ($it->offers as $o) if ($o->amount !== null) $nb_amount++;
						$item_js = htmlspecialchars(json_encode(array('id'=>(int)$it->id,'title'=>$it->title,'estimate'=>$it->estimate_amount,'chapter'=>(int)$it->id_chapter,'status'=>$it->status,'has_contract'=>false), JSON_UNESCAPED_UNICODE), ENT_QUOTES);
						?>
						<div class="bud-item" id="item_<?=(int)$it->id?>">
							<div class="bud-item-h">
								<span class="t"><?=$no?> | <?=htmlspecialchars($it->title)?></span>
								<span class="fold" onclick="budMatOpen(<?=(int)$it->id?>)" title="<?=L('חומר לתמחור','Pricing material')?>">📁 (<?=count($it->mat)?>)</span>
								<span class="menu" onclick="budItemMenu(event, <?=$item_js?>)" title="<?=L('תפריט סעיף','Item menu')?>">⋯</span>
							</div>
							<div class="bud-scroll">
							<?php if ($it->status === 'closed' && $it->contract) { $c = $it->contract; $hid = 'h'.(int)$it->id; ?>
								<table class="bud-t">
									<tr><th><?=L('ספק','Supplier')?></th><th class="num"><?=L('סכום סופי ₪','Final amount ₪')?></th><th><?=L('חוזה','Contract')?></th><th><?=L('היסטוריה','History')?></th></tr>
									<tr class="closed">
										<td><span class="sup"><?=htmlspecialchars($c->supplier_name_snapshot)?></span> 🔒 — <?=L('נבחר מתוך','chosen from')?> <?=(int)$c->nb_offers_snapshot?> <?=L('הצעות','quotes')?></td>
										<td class="num"><?=bud_fmt((float)$c->final_amount)?> ₪</td>
										<td><?php if ($c->pdf != '') { ?><a class="pdf" href="uploads/<?=rawurlencode($c->pdf)?>" target="_blank">PDF</a><?php } else { ?><span class="pdf none">—</span><?php } ?></td>
										<td><span class="add" onclick="budHist('<?=$hid?>', this)">⌄ (<?=count($it->offers) + ($est !== null ? 1 : 0)?>)</span></td>
									</tr>
									<?php if ($est !== null) { ?><tr class="hist" data-histof="<?=$hid?>" style="display:none"><td><?=L('אומדן','Estimate')?></td><td class="num">(<?=bud_fmt($est)?>)</td><td>—</td><td><?=L('היסטוריה','History')?></td></tr><?php } ?>
									<?php foreach ($it->offers as $o) { $sn = bud_sup_name($o); ?>
									<tr class="hist" data-histof="<?=$hid?>" style="display:none"><td><?=htmlspecialchars($sn)?></td><td class="num"><?=$o->amount === null ? '—' : bud_fmt((float)$o->amount)?></td><td><?php if ($o->pdf != '') { ?><a class="pdf" href="uploads/<?=rawurlencode($o->pdf)?>" target="_blank">PDF</a><?php } else echo '—'; ?></td><td><?=L('היסטוריה','History')?></td></tr>
									<?php } ?>
								</table>
							<?php } else { ?>
								<table class="bud-t">
									<tr><th style="width:56px"><?=L('בחירה','Pick')?></th><th><?=L('ספק / אומדן','Supplier / estimate')?></th><th class="num"><?=L('סכום ₪','Amount ₪')?></th><th><?=L('מסמך','Document')?></th><th><?=L('הערה','Note')?></th><th class="act"></th></tr>
									<?php $k = 0;
									if ($est !== null) { $sel = ($it->chosen_type === 'estimate'); ?>
									<tr class="est <?=$k++ % 2 ? 'r-l' : 'r-d'?> <?=$sel ? 'sel' : ''?>">
										<td><input type="radio" name="pick_<?=(int)$it->id?>" <?=$sel ? 'checked' : ''?> onclick="budChoose(<?=(int)$it->id?>,'estimate',0)" /></td>
										<td><?=L('אומדן','Estimate')?><?php if ($it->ce) { ?> <a class="small" href="add_cost_eval.php?id=<?=(int)$it->ce->id?>&project_id=<?=$project_id?>&lang_screen=<?=@$lang_screen?>"><?=L('(פתח)','(open)')?></a><?php } ?></td>
										<td class="num">(<?=bud_fmt($est)?>)</td>
										<td><?php if ($it->ce && $it->ce->pdf_evaluation != '') { ?><a class="pdf" href="uploads/<?=rawurlencode($it->ce->pdf_evaluation)?>" target="_blank">PDF</a><?php } else echo '—'; ?></td>
										<td></td>
										<td class="act"><?php if ($it->ce) { // אומדן du formulaire : memes actions qu'avant (meme formulaire, meme suppression) ?>
											<img src="images/edit-button.svg" class="cursor-pointer" title="<?=L('עריכה','Edit')?>" onclick="location.href='add_cost_eval.php?id=<?=(int)$it->ce->id?>&project_id=<?=$project_id?>&lang_screen=<?=@$lang_screen?>&id_item=<?=(int)$it->id?>'" />
											<img src="images/delete.svg" class="cursor-pointer" title="<?=L('מחק','Delete')?>" onclick="return removeCostEval(<?=(int)$it->ce->id?>);" />
										<?php } else { // אומדן tape dans le סעיף ?>
											<img src="images/edit-button.svg" class="cursor-pointer" title="<?=L('עריכה','Edit')?>" onclick="budItemOpen(<?=$item_js?>)" />
											<img src="images/delete.svg" class="cursor-pointer" title="<?=L('מחק','Delete')?>" onclick="budEstDel(<?=$item_js?>)" />
										<?php } ?></td>
									</tr>
									<?php }
									foreach ($it->offers as $o) {
										$sn = bud_sup_name($o);
										$sel = ($it->chosen_type === 'offer' && (int)$it->id_offer_chosen === (int)$o->id);
										$sup_js = htmlspecialchars(json_encode(array('offer'=>(int)$o->id,'item'=>(int)$it->id,'supplier'=>(int)$o->id_supplier,'name'=>$sn,'amount'=>$o->amount,'remark'=>$o->remark,
											'phone'=>trim($o->mobile != '' ? $o->mobile : $o->phone),'email'=>trim($o->email_1 != '' ? $o->email_1 : $o->email_office)), JSON_UNESCAPED_UNICODE), ENT_QUOTES); ?>
									<tr class="<?=$k++ % 2 ? 'r-l' : 'r-d'?> <?=$sel ? 'sel' : ''?>">
										<td><input type="radio" name="pick_<?=(int)$it->id?>" <?=$sel ? 'checked' : ''?> <?=$o->amount === null ? 'disabled title="'.L('ספק ללא סכום — אינו ניתן לבחירה','Supplier without amount — cannot be selected').'"' : ''?> onclick="budChoose(<?=(int)$it->id?>,'offer',<?=(int)$o->id?>)" /></td>
										<td><span class="dots" onclick="budSupMenu(event, <?=$sup_js?>)">⋮</span> <span class="sup" onclick="budSupMenu(event, <?=$sup_js?>)"><?=htmlspecialchars($sn)?></span></td>
										<td class="num"><?=$o->amount === null ? '—' : bud_fmt((float)$o->amount)?></td>
										<td><?php if ($o->pdf != '') { ?><a class="pdf" href="uploads/<?=rawurlencode($o->pdf)?>" target="_blank">PDF</a><?php } else { ?><span class="pdf none" onclick="budOfferOpen(<?=$sup_js?>)">+ PDF</span><?php } ?></td>
										<td><span class="note" title="<?=htmlspecialchars($o->remark)?>"><?=htmlspecialchars($o->remark)?></span></td>
										<td class="act"><img src="images/edit-button.svg" class="cursor-pointer" title="<?=L('עריכה','Edit')?>" onclick="budOfferOpen(<?=$sup_js?>)" /><img src="images/delete.svg" class="cursor-pointer" title="<?=L('מחק','Delete')?>" onclick="if(confirm(BUD_T.sureOffer)) budPost('bud_offer_delete.php', { id: <?=(int)$o->id?> });" /></td>
									</tr>
									<?php } ?>
									<tr class="addrow"><td colspan="6"><span class="add" onclick="budOfferOpen({item:<?=(int)$it->id?>})">+ <?=L('הוסף ספק','Add supplier')?></span></td></tr>
									<?php
									// resume du choix
									$sum = ''; $can_close = false;
									if ($it->chosen_type === 'offer') {
										foreach ($it->offers as $o) if ((int)$o->id === (int)$it->id_offer_chosen) {
											$sn = bud_sup_name($o);
											$sum = L('תקציב נבחר','Selected budget').': '.htmlspecialchars($sn).' — '.bud_fmt((float)$o->amount).' ₪ | '.L('נבחר מתוך','chosen from').' '.$nb_amount.' '.L('הצעות','quotes');
											$can_close = true;
											$close_js = htmlspecialchars(json_encode(array('item'=>(int)$it->id,'name'=>$sn,'amount'=>$o->amount), JSON_UNESCAPED_UNICODE), ENT_QUOTES);
										}
									} else if ($it->chosen_type === 'estimate' && $est !== null) {
										$sum = L('תקציב נבחר','Selected budget').': '.L('אומדן','Estimate').' — '.bud_fmt($est).' ₪';
									} else {
										$sum = L('עדיין לא נבחר תקציב','No budget selected yet');
									} ?>
									<tr class="sum"><td colspan="6"><?=$sum?><?php if ($can_close) { ?> <span class="bud-btn green" onclick="budCloseOpen(<?=$close_js?>)"><?=L('סגור התקשרות','Close contract')?></span><?php } ?></td></tr>
								</table>
							<?php } ?>
							</div>
						</div>
					<?php }
				} ?>
			</div>

			<!-- seuls les אומדנים rattaches a un סעיף sont affiches (demande de l'utilisateur) ; les autres restent en base, rien n'est efface -->
		</form>

		<!-- menus contextuels -->
		<div class="bud-pop" id="bud_itemmenu" dir="<?=$dir?>"></div>
		<div class="bud-pop" id="bud_supmenu" dir="<?=$dir?>"></div>

		<?php
		// gabarit d'un popup : en-tete vert du budget, croix du site, שמור bleu a droite / ביטול noir a gauche
		function bud_modal($id, $title, $body, $save_js) { global $dir; ?>
		<div class="modal fade bud-modal dir-<?=$dir?>" id="<?=$id?>" tabindex="-1" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered"><div class="modal-content">
				<div class="modal-header"><button type="button" class="btn-close btn-close-white-small" data-bs-dismiss="modal" aria-label="Close"></button><div class="modal-title"><?=$title?></div></div>
				<div class="modal-body" dir="<?=$dir?>"><?=$body?><div class="bud-err"></div>
					<?php if ($save_js !== '') { ?>
					<hr class="hr-popup"/>
					<div class="marginTop15 marginBottom10 alignCenter" style="direction:rtl">
						<input type="button" class="btn btn-primary text-white font-weight-bold marginLeft10" value="<?=L('שמור','Save')?>" onclick="<?=$save_js?>" />
						<input type="button" class="btn bg-dark text-white font-weight-bold" value="<?=L('ביטול','Cancel')?>" data-bs-dismiss="modal" />
					</div>
					<?php } ?>
				</div>
			</div></div>
		</div>
		<?php }
		$opt_ch = '<option value="0">'.L('כללי','General').'</option>';
		foreach ($chapters as $c) $opt_ch .= '<option value="'.(int)$c->id.'">'.htmlspecialchars(trim($c->code.' '.($is_en && $c->name_en != '' ? $c->name_en : $c->name_he))).'</option>';
		if (count($chapters) == 0) $opt_ch .= '<option value="0" disabled>'.L('אין עדיין פרקים — ניתן להוסיף במסך « פרקים »','No chapters yet — add them in the « Chapters » screen').'</option>';
		$opt_f = '<option value="0">—</option>';
		foreach ($fields as $f) $opt_f .= '<option value="'.(int)$f->id.'">'.htmlspecialchars($is_en ? ($f->name != '' ? $f->name : $f->name_he) : ($f->name_he != '' ? $f->name_he : $f->name)).'</option>';
		$pdf_input = function($id) { return '<div class="marginTop5"><label for="'.$id.'" class="custom-file-upload marginTop5">'.L('בחר קובץ PDF','Choose PDF file').'</label> <span id="'.$id.'_name" class="fontSize13"></span><input type="file" id="'.$id.'" accept="application/pdf,.pdf" hidden onchange="budFileName(this)" /></div>'; };

		bud_modal('m_item', '<span id="m_item_title"></span>',
			'<input type="hidden" id="it_id" /><div class="lab">'.L('תיאור','Description').'</div><input type="text" id="it_title" placeholder="'.L('לדוגמה: ריצוף סלון','e.g. Living room flooring').'" />'
			.'<div class="lab">'.L('אומדן ראשוני ₪ (אופציונלי)','Initial estimate ₪ (optional)').'</div><input type="text" id="it_estimate" inputmode="decimal" dir="ltr" />'
			.'<div class="lab">'.L('פרק (אופציונלי)','Chapter (optional)').'</div><select id="it_chapter">'.$opt_ch.'</select>', 'budItemSave()');
		bud_modal('m_offer', '<span id="m_offer_title"></span>',
			'<input type="hidden" id="of_id" /><input type="hidden" id="of_item" />'
			.'<div id="of_pick"><div class="lab">'.L('1. תחום (מאגר תחומי הספקים הקיים)','1. Field (existing list of supplier fields)').'</div><select id="of_field" onchange="budLoadSuppliers()">'.$opt_f.'</select>'
			.'<div class="lab">'.L('2. ספק המשויך לתחום (מאגר הספקים הקיים)','2. Supplier of this field (existing list of suppliers)').'</div><select id="of_supplier"><option value="0">—</option></select></div>'
			.'<div id="of_name_box" style="display:none"><div class="lab">'.L('ספק','Supplier').'</div><input type="text" id="of_name" readonly /></div>'
			.'<div class="lab">'.L('סכום ₪ (אפשר להשאיר ריק)','Amount ₪ (can be left empty)').'</div><input type="text" id="of_amount" inputmode="decimal" dir="ltr" />'
			.'<div class="lab">'.L('הערה','Note').'</div><input type="text" id="of_remark" />'
			.'<div class="lab">'.L('הצעת מחיר (PDF)','Quote (PDF)').'</div>'.$pdf_input('of_pdf'), 'budOfferSave()');
		bud_modal('m_close', L('סגירת התקשרות','Closing the contract'),
			'<input type="hidden" id="cl_item" /><div class="lab">'.L('ספק נבחר','Selected supplier').'</div><input type="text" id="cl_name" readonly />'
			.'<div class="lab">'.L('סכום חוזה סופי ₪ (ברירת מחדל: סכום ההצעה)','Final contract amount ₪ (default: quote amount)').'</div><input type="text" id="cl_amount" inputmode="decimal" dir="ltr" />'
			.'<div class="lab">'.L('חוזה / הזמנת עבודה (PDF, אפשר להשלים מאוחר יותר)','Contract / work order (PDF, can be added later)').'</div>'.$pdf_input('cl_pdf'), 'budCloseSave()');
		bud_modal('m_mat', L('חומר לתמחור','Pricing material'),
			'<input type="hidden" id="mt_item" /><div class="bud-mat" id="mt_list"></div>'
			.'<div class="lab">'.L('הוסף קובץ','Add a file').'</div>'.$pdf_input('mt_file').'<div class="marginTop5"><input type="button" class="btn btn-primary text-white font-weight-bold" value="+ '.L('הוסף קובץ','Add file').'" onclick="budMatAdd(\'file\')" /></div>'
			.'<div class="lab">'.L('הוסף קישור (https://...)','Add a link (https://...)').'</div><input type="text" id="mt_url" dir="ltr" placeholder="https://" /><input type="text" id="mt_label" placeholder="'.L('שם להצגה (אופציונלי)','Display name (optional)').'" />'
			.'<div class="marginTop5"><input type="button" class="btn btn-primary text-white font-weight-bold" value="+ '.L('הוסף קישור','Add link').'" onclick="budMatAdd(\'link\')" /></div>', '');
		?>
	</body>
</html>

<script>
var BUD_PROJECT = <?=(int)$project_id?>, BUD_LANG = '<?=$is_en ? 'EN' : 'HE'?>';
var BUD_MAT = <?php $mm = array(); foreach ($items as $it) { $mm[(int)$it->id] = array(); foreach ($it->mat as $m) $mm[(int)$it->id][] = array('id'=>(int)$m->id,'kind'=>$m->kind,'file'=>$m->file_name,'url'=>$m->url,'label'=>$m->label); } echo json_encode($mm, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
var BUD_T = {
	newItem: <?=json_encode(L('סעיף חדש','New item'), JSON_UNESCAPED_UNICODE)?>, editItem: <?=json_encode(L('עריכת סעיף','Edit item'), JSON_UNESCAPED_UNICODE)?>,
	addSup: <?=json_encode(L('הוסף ספק','Add supplier'), JSON_UNESCAPED_UNICODE)?>, editOffer: <?=json_encode(L('עריכת הצעה','Edit quote'), JSON_UNESCAPED_UNICODE)?>,
	edit: <?=json_encode(L('עריכה','Edit'), JSON_UNESCAPED_UNICODE)?>, del: <?=json_encode(L('מחק','Delete'), JSON_UNESCAPED_UNICODE)?>,
	reopen: <?=json_encode(L('פתיחה מחדש של ההתקשרות','Reopen the contract'), JSON_UNESCAPED_UNICODE)?>, addEst: <?=json_encode(L('הוספת אומדן (טופס)','Add estimate (form)'), JSON_UNESCAPED_UNICODE)?>,
	call: <?=json_encode(L('התקשר לספק','Call supplier'), JSON_UNESCAPED_UNICODE)?>, mail: <?=json_encode(L('שלח אימייל','Send email'), JSON_UNESCAPED_UNICODE)?>, card: <?=json_encode(L('פתח כרטיס ספק','Open supplier card'), JSON_UNESCAPED_UNICODE)?>,
	editQuote: <?=json_encode(L('עריכת ההצעה','Edit the quote'), JSON_UNESCAPED_UNICODE)?>, delQuote: <?=json_encode(L('מחק הצעה','Delete quote'), JSON_UNESCAPED_UNICODE)?>,
	sureItem: <?=json_encode(L('למחוק סעיף זה (כולל ההצעות והחומר)?','Delete this item (including quotes and material)?'), JSON_UNESCAPED_UNICODE)?>,
	sureOffer: <?=json_encode(L('למחוק הצעה זו?','Delete this quote?'), JSON_UNESCAPED_UNICODE)?>, sureReopen: <?=json_encode(L('לפתוח מחדש את ההתקשרות?','Reopen this contract?'), JSON_UNESCAPED_UNICODE)?>,
	sureMat: <?=json_encode(L('להסיר?','Remove?'), JSON_UNESCAPED_UNICODE)?>, remove: <?=json_encode(L('הסר','Remove'), JSON_UNESCAPED_UNICODE)?>, none: <?=json_encode(L('אין עדיין חומר','No material yet'), JSON_UNESCAPED_UNICODE)?>,
	errors: {
		title: <?=json_encode(L('יש להזין תיאור','Please enter a description'), JSON_UNESCAPED_UNICODE)?>, amount: <?=json_encode(L('סכום לא תקין','Invalid amount'), JSON_UNESCAPED_UNICODE)?>,
		supplier: <?=json_encode(L('יש לבחור ספק','Please choose a supplier'), JSON_UNESCAPED_UNICODE)?>, url: <?=json_encode(L('קישור חייב להתחיל ב-https://','The link must start with https://'), JSON_UNESCAPED_UNICODE)?>,
		upload: <?=json_encode(L('העלאת הקובץ נכשלה','The file upload failed'), JSON_UNESCAPED_UNICODE)?>, too_large: <?=json_encode(L('הקובץ גדול מדי','The file is too large'), JSON_UNESCAPED_UNICODE)?>,
		contract: <?=json_encode(L('לא ניתן למחוק סעיף שהייתה לו התקשרות','An item that had a contract cannot be deleted'), JSON_UNESCAPED_UNICODE)?>,
		auth: <?=json_encode(L('החיבור פג, יש להתחבר מחדש','Session expired, please log in again'), JSON_UNESCAPED_UNICODE)?>,
		other: <?=json_encode(L('אירעה שגיאה, נסו שוב','An error occurred, please try again'), JSON_UNESCAPED_UNICODE)?>
	}
};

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

// ===== module budget v2 : envoi au serveur (reponse texte 'ok' / 'err:...') =====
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
function budFile(id){ var f = document.getElementById(id); return (f && f.files && f.files[0]) ? f.files[0] : null; }
function budFileName(inp){ $('#' + inp.id + '_name').text(inp.files && inp.files[0] ? inp.files[0].name : ''); }
function budModal(id){ $('#' + id + ' .bud-err').text(''); bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).show(); }
function budResetFile(id){ var f = document.getElementById(id); if(f) f.value = ''; $('#' + id + '_name').text(''); }

// סעיף
function budItemOpen(it) {
	var e = (it && it.id) ? it : null;
	$('#m_item_title').text(e ? BUD_T.editItem : BUD_T.newItem);
	$('#it_id').val(e ? e.id : 0);
	$('#it_title').val(e ? e.title : '');
	$('#it_estimate').val(e && e.estimate !== null ? e.estimate : '');
	$('#it_chapter').val(e ? e.chapter : 0);
	budModal('m_item');
}
function budItemSave() {
	budPost('bud_item_save.php', { id: $('#it_id').val(), id_project: BUD_PROJECT, title: $('#it_title').val(), estimate_amount: $('#it_estimate').val(), id_chapter: $('#it_chapter').val() }, 'm_item');
}
// supprime l'אומדן tape dans un סעיף (le סעיף reste, son montant d'אומדן devient vide)
function budEstDel(it) {
	if(!confirm(<?=json_encode(L('האם למחוק אומדן זה?','Are you sure to remove this cost eval?'), JSON_UNESCAPED_UNICODE)?>)) return;
	budPost('bud_item_save.php', { id: it.id, id_project: BUD_PROJECT, title: it.title, estimate_amount: '', id_chapter: it.chapter });
}
function budItemMenu(ev, it) {
	ev.stopPropagation();
	var m = $('#bud_itemmenu').empty();
	$('<a>').text(BUD_T.edit).on('click', function(){ budPop(); budItemOpen(it); }).appendTo(m);
	$('<a>').text(BUD_T.addEst).attr('href', 'add_cost_eval.php?id=0&project_id=' + BUD_PROJECT + '&lang_screen=' + BUD_LANG + '&id_item=' + it.id).appendTo(m);
	if(it.status === 'closed') $('<a>').text(BUD_T.reopen).on('click', function(){ budPop(); if(confirm(BUD_T.sureReopen)) budPost('bud_contract_reopen.php', { id_item: it.id }); }).appendTo(m);
	else $('<a class="danger">').text(BUD_T.del).on('click', function(){ budPop(); if(confirm(BUD_T.sureItem)) budPost('bud_item_delete.php', { id: it.id }); }).appendTo(m);
	budPopAt(m, ev.currentTarget);
}

// offres
function budOfferOpen(o) {
	var e = (o && o.offer) ? o : null;
	$('#m_offer_title').text(e ? BUD_T.editOffer : BUD_T.addSup);
	$('#of_id').val(e ? e.offer : 0);
	$('#of_item').val(o.item);
	$('#of_pick').toggle(!e); $('#of_name_box').toggle(!!e); $('#of_name').val(e ? e.name : '');
	if(!e) { $('#of_field').val(0); $('#of_supplier').html('<option value="0">—</option>'); }
	$('#of_amount').val(e && e.amount !== null ? e.amount : '');
	$('#of_remark').val(e ? e.remark : '');
	budResetFile('of_pdf');
	budModal('m_offer');
}
function budLoadSuppliers() {
	var f = $('#of_field').val();
	if(f == 0) { $('#of_supplier').html('<option value="0">—</option>'); return; }
	$.post('bud_suppliers_by_field.php', { id_field_of_work: f, lang: BUD_LANG }, function(html){ $('#of_supplier').html('<option value="0">—</option>' + html); });
}
function budOfferSave() {
	var id = $('#of_id').val();
	if(id == 0 && $('#of_supplier').val() == 0) { $('#m_offer .bud-err').text(BUD_T.errors.supplier); return; }
	budPost('bud_offer_save.php', { id: id, id_item: $('#of_item').val(), id_supplier: $('#of_supplier').val(), amount: $('#of_amount').val(), remark: $('#of_remark').val(), pdf: budFile('of_pdf') }, 'm_offer');
}
function budSupMenu(ev, o) {
	ev.stopPropagation();
	var m = $('#bud_supmenu').empty();
	if(o.phone) $('<a>').text('📞 ' + BUD_T.call).attr('href', 'tel:' + o.phone).appendTo(m);
	if(o.email) $('<a>').text('✉️ ' + BUD_T.mail).attr('href', 'mailto:' + o.email).appendTo(m);
	$('<a>').text('📇 ' + BUD_T.card).attr({ href: 'add_supplier.php?id=' + o.supplier, target: '_blank' }).appendTo(m);
	$('<a>').text('✏️ ' + BUD_T.editQuote).on('click', function(){ budPop(); budOfferOpen(o); }).appendTo(m);
	$('<a class="danger">').text('🗑 ' + BUD_T.delQuote).on('click', function(){ budPop(); if(confirm(BUD_T.sureOffer)) budPost('bud_offer_delete.php', { id: o.offer }); }).appendTo(m);
	budPopAt(m, ev.currentTarget);
}
function budChoose(item, type, offer) { budPost('bud_choose.php', { id_item: item, type: type, id_offer: offer }); }

// fermeture du contrat
function budCloseOpen(c) {
	$('#cl_item').val(c.item); $('#cl_name').val(c.name); $('#cl_amount').val(c.amount !== null ? c.amount : '');
	budResetFile('cl_pdf');
	budModal('m_close');
}
function budCloseSave() { budPost('bud_contract_close.php', { id_item: $('#cl_item').val(), final_amount: $('#cl_amount').val(), pdf: budFile('cl_pdf') }, 'm_close'); }
function budHist(hid, el) {
	var rows = document.querySelectorAll('tr[data-histof="' + hid + '"]'), show = rows.length && rows[0].style.display === 'none';
	rows.forEach(function(r){ r.style.display = show ? 'table-row' : 'none'; });
	el.textContent = show ? el.textContent.replace('⌄', '⌃') : el.textContent.replace('⌃', '⌄');
}

// חומר לתמחור
function budMatOpen(item) {
	$('#mt_item').val(item); $('#mt_url').val(''); $('#mt_label').val(''); budResetFile('mt_file');
	var l = $('#mt_list').empty(), list = BUD_MAT[item] || [];
	if(!list.length) $('<div>').text(BUD_T.none).appendTo(l);
	list.forEach(function(m){
		var row = $('<div>'), a = $('<a target="_blank">').text((m.kind === 'link' ? '🔗 ' : '📄 ') + m.label).attr('href', m.kind === 'link' ? m.url : 'uploads/' + encodeURIComponent(m.file));
		row.append(a).append($('<span class="rm">').text(BUD_T.remove).on('click', function(){ if(confirm(BUD_T.sureMat)) budPost('bud_material_delete.php', { id: m.id }, 'm_mat'); }));
		l.append(row);
	});
	budModal('m_mat');
}
function budMatAdd(kind) {
	if(kind === 'file') { var f = budFile('mt_file'); if(!f) { $('#m_mat .bud-err').text(BUD_T.errors.upload); return; } budPost('bud_material_save.php', { id_item: $('#mt_item').val(), kind: 'file', file: f }, 'm_mat'); }
	else budPost('bud_material_save.php', { id_item: $('#mt_item').val(), kind: 'link', url: $('#mt_url').val(), label: $('#mt_label').val() }, 'm_mat');
}

// menus contextuels
function budPop(){ $('.bud-pop').removeClass('open'); }
function budPopAt(m, el) {
	var r = el.getBoundingClientRect();
	m.addClass('open');
	var left = r.left + window.scrollX - (BUD_LANG === 'EN' ? 0 : m.outerWidth() - r.width);
	m.css({ top: (r.bottom + window.scrollY + 4) + 'px', left: Math.max(8, left) + 'px' });
}
$(document).on('click', function(e){ if(!$(e.target).closest('.bud-pop').length) budPop(); });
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

.btn.bg-dark, .btn.bg-dark:hover { background-color: #000 !important; }

#a_project_title:hover {
	color: grey;
}

/* #div_btns_eval : largeur selon ses boutons (style .bud-box dans css/bud_items.css) */

.gap-3 {
	gap: 1rem;
}
</style>
