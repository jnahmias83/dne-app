<style id="maquette-estimations-lang">
/* ===== MAQUETTE - אומדן תקציבי (budget_costs_eval.php) : choix de langue HE/EN qui fonctionne dans la maquette =====
   Sur le site, la page se recharge dans la langue choisie (PHP). Ici rien n'est enregistre ni recharge :
   on garde les 2 versions de la page (copiees du site) et la liste #lang passe de l'une a l'autre. */
</style>
<input type="hidden" id="lang_screen" value="HE" /><!-- le code de design des maquettes rhabille la page apres un changement de langue quand ce champ existe -->
<template id="mq-est-HE">	
			<div class="container">
			    <div class="row alignCenter marginTop25">
					<div class="col-md-12">
						<a href="projects.php"><img src="images/davidnahmias_logo.png" width="170px" height="170px" /></a>
					</div>
			    </div>
			    <div class="row marginTop15 title">	
					<div class="col-md-12">
						<a id="a_project_title" class="text-decoration-none color-1A5276" href="budget.php?project_id=9&lang_screen=HE">
						    <strong class="fontSize33 line-height-1em">ALG</strong>
														<div class="fontSize26 font-weight-bold font-family-david cursor-pointer">פרוייקט חברת אלגרו , רח הנביאים, 29</div>
												    </a>
                                                <div class='fontSize26 font-weight-bold font-family-david cursor-pointer'>דו''ח אומדן תקציבי</div>
                        					</div>
			    </div>
				<div class="margin-top-10-x-auto d-flex justify-content-center dir-rtl">
					<div id="div_btns_eval" class="bgColorBrown pt-3 px-3 pb-3 rounded-4 d-flex flex-wrap justify-content-center gap-3">
						<a class="border-black borderRadius10 padding-4x-4y bgColorWhite d-flex flex-column align-items-center justify-content-center text-decoration-none cursor-pointer" onclick="location.href='add_cost_eval.php?id=0&project_id=9&lang_screen=HE'">
						  <i class='fa fa-plus'></i>
						  <div>אומדן תקציבי</div>
						</a>
						<a class="text-decoration-none d-flex flex-column align-items-center" href="budget_costs_eval_report.php?project_id=9" target="_blank">
						  <img src="images/file-pdf-solid.svg" width="70" height="40" /><strong class="font-family-david">דו''ח</strong>						</a>
					</div>
				</div>

				<!-- choix de la langue : meme fonctionnement que les autres pages du budget (session seulement) -->
				<div class="row marginTop20 alignCenter">
					<div class="col-12">
						<select id="lang" name="lang" class="width100 height35 border-color-initial" style="padding-left:10px;">
						   <option value="HE" selected>עברית</option>
						   <option value="EN" >English</option>
						</select>
					</div>
				</div>

			    		
				<div class="row fontSize14 marginTop15 alignCenter">
					<div align="center" class="col-md-12 mx-2">
												<table border="1" dir="rtl">
							<tr class="bgColorSilver height50">
								<th class="alignCenter" width="30px;">מס'</th>
								<th class="alignCenter" width="180px;">שם <br/> ספק</th>
								<th class="alignCenter" width="120px">תחום <br/> ספק</th>
								<th class="alignCenter" width="250px;">תאור</th>
								<th class="alignCenter" width="120px;">הערכת עלויות</th>
								<th class="alignCenter" width="90px;">תאריך <br/> הערכה</th>
								<th class="alignCenter" width="40px;">&nbsp;</th>
								<th class="alignCenter" width="40px;">&nbsp;</th>
							</tr>
		
															<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=39&project_id=9&lang_screen=HE">1</a></td>
									<td class="alignRight paddingRight5">20230824 -  - Eval - ALG</td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignRight paddingRight5"><span dir="ltr"></span></td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="עריכה" onclick="location.href='add_cost_eval.php?id=39&project_id=9&lang_screen=HE'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="מחק" onclick="return removeCostEval(39);" /></td>
								</tr>
																<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=40&project_id=9&lang_screen=HE">2</a></td>
									<td class="alignRight paddingRight5">20230824 -  - Eval - ALG</td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignRight paddingRight5"><span dir="ltr"></span></td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="עריכה" onclick="location.href='add_cost_eval.php?id=40&project_id=9&lang_screen=HE'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="מחק" onclick="return removeCostEval(40);" /></td>
								</tr>
																<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=47&project_id=9&lang_screen=HE">3</a></td>
									<td class="alignRight paddingRight5">20230831 -  - Eval - ALG</td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignRight paddingRight5"><span dir="ltr"></span></td>
									<td class="alignRight paddingRight5"></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="עריכה" onclick="location.href='add_cost_eval.php?id=47&project_id=9&lang_screen=HE'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="מחק" onclick="return removeCostEval(47);" /></td>
								</tr>
																<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=34&project_id=9&lang_screen=HE">4</a></td>
									<td class="alignRight paddingRight5">20221116 - Gardener - Eval - ALG</td>
									<td class="alignRight paddingRight5">גנן</td>
									<td class="alignRight paddingRight5">קיר ירוק + אדניות + גינון טרסות וקשטות</td>
									<td class="alignRight paddingRight5"><span dir="ltr">400,000&#8362;</span></td>
									<td class="alignRight paddingRight5">נוב 22</td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="עריכה" onclick="location.href='add_cost_eval.php?id=34&project_id=9&lang_screen=HE'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="מחק" onclick="return removeCostEval(34);" /></td>
								</tr>
														</table>		
					</div>
				</div>
						</div>
		</template>
<template id="mq-est-EN">	
			<div class="container">
			    <div class="row alignCenter marginTop25">
					<div class="col-md-12">
						<a href="projects.php"><img src="images/davidnahmias_logo.png" width="170px" height="170px" /></a>
					</div>
			    </div>
			    <div class="row marginTop15 title">	
					<div class="col-md-12">
						<a id="a_project_title" class="text-decoration-none color-1A5276" href="budget.php?project_id=9&lang_screen=EN">
						    <strong class="fontSize33 line-height-1em">ALG</strong>
														<div class="fontSize26 font-weight-bold cursor-pointer">Project Neviim 29 Jerusalem</div>
												    </a>
                                                <div class='fontSize26 font-weight-bold cursor-pointer'>Budget Costs Evaluation Report</div>
                        					</div>
			    </div>
				<div class="margin-top-10-x-auto d-flex justify-content-center dir-ltr">
					<div id="div_btns_eval" class="bgColorBrown pt-3 px-3 pb-3 rounded-4 d-flex flex-wrap justify-content-center gap-3">
						<a class="border-black borderRadius10 padding-4x-4y bgColorWhite d-flex flex-column align-items-center justify-content-center text-decoration-none cursor-pointer" onclick="location.href='add_cost_eval.php?id=0&project_id=9&lang_screen=EN'">
						  <i class='fa fa-plus'></i>
						  <div>Cost Evaluation</div>
						</a>
						<a class="text-decoration-none d-flex flex-column align-items-center" href="budget_costs_eval_report.php?project_id=9" target="_blank">
						  <img src="images/file-pdf-solid.svg" width="70" height="40" /><strong class="fontSize13">Report</strong>						</a>
					</div>
				</div>

				<!-- choix de la langue : meme fonctionnement que les autres pages du budget (session seulement) -->
				<div class="row marginTop20 alignCenter">
					<div class="col-12">
						<select id="lang" name="lang" class="width100 height35 border-color-initial" style="padding-left:10px;">
						   <option value="HE" >עברית</option>
						   <option value="EN" selected>English</option>
						</select>
					</div>
				</div>

			    		
				<div class="row fontSize14 marginTop15 alignCenter">
					<div align="center" class="col-md-12 mx-2">
												<table border="1" dir="ltr">
							<tr class="bgColorSilver height50">
								<th class="alignCenter" width="30px;">&#x2116;</th>
								<th class="alignCenter" width="180px;">Name</th>
								<th class="alignCenter" width="120px">Domain</th>
								<th class="alignCenter" width="250px;">Description</th>
								<th class="alignCenter" width="120px;">Evaluation Cost</th>
								<th class="alignCenter" width="90px;">Evaluation <br/> Date</th>
								<th class="alignCenter" width="40px;">&nbsp;</th>
								<th class="alignCenter" width="40px;">&nbsp;</th>
							</tr>
		
															<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=39&project_id=9&lang_screen=EN">1</a></td>
									<td class="alignLeft paddingLeft5">20230824 -  - Eval - ALG</td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignLeft paddingLeft5"><span dir="ltr"></span></td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="Edit" onclick="location.href='add_cost_eval.php?id=39&project_id=9&lang_screen=EN'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="Delete" onclick="return removeCostEval(39);" /></td>
								</tr>
																<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=40&project_id=9&lang_screen=EN">2</a></td>
									<td class="alignLeft paddingLeft5">20230824 -  - Eval - ALG</td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignLeft paddingLeft5"><span dir="ltr"></span></td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="Edit" onclick="location.href='add_cost_eval.php?id=40&project_id=9&lang_screen=EN'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="Delete" onclick="return removeCostEval(40);" /></td>
								</tr>
																<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=47&project_id=9&lang_screen=EN">3</a></td>
									<td class="alignLeft paddingLeft5">20230831 -  - Eval - ALG</td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignLeft paddingLeft5"><span dir="ltr"></span></td>
									<td class="alignLeft paddingLeft5"></td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="Edit" onclick="location.href='add_cost_eval.php?id=47&project_id=9&lang_screen=EN'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="Delete" onclick="return removeCostEval(47);" /></td>
								</tr>
																<tr height="60px;">
									<td class="alignCenter"><a href="add_cost_eval.php?id=34&project_id=9&lang_screen=EN">4</a></td>
									<td class="alignLeft paddingLeft5">20221116 - Gardener - Eval - ALG</td>
									<td class="alignLeft paddingLeft5">Gardener</td>
									<td class="alignLeft paddingLeft5">קיר ירוק + אדניות + גינון טרסות וקשטות</td>
									<td class="alignLeft paddingLeft5"><span dir="ltr">400,000&#8362;</span></td>
									<td class="alignLeft paddingLeft5">Nov 22</td>
									<td class="alignCenter"><img src="images/edit-button.svg" class="padding10 cursor-pointer" title="Edit" onclick="location.href='add_cost_eval.php?id=34&project_id=9&lang_screen=EN'" /></td>
									<td class="alignCenter"><img src="images/delete.svg" class="cursor-pointer" title="Delete" onclick="return removeCostEval(34);" /></td>
								</tr>
														</table>		
					</div>
				</div>
						</div>
		</template>
<script>
(function(){
  function swap(l){
    var t = document.getElementById('mq-est-' + l), f = document.querySelector('form.form-inline');
    if(!t || !f) return;
    f.innerHTML = t.innerHTML;
    var s = document.getElementById('lang'); if(s) s.value = l;
  }
  document.addEventListener('change', function(e){ if(e.target && e.target.id === 'lang') swap(e.target.value); });
  var q = new URLSearchParams(location.search).get('lang_screen');
  if(q === 'EN'){ swap('EN'); var s = document.getElementById('lang'); if(s) s.dispatchEvent(new Event('change', {bubbles:true})); }
})();
</script>