<?php
// Module budget v2 : calcul commun aux ecrans תקציב מסכם et מעקב תקציבי (SPEC §8)
//  base   = contrat ferme (montant final) ; sinon offre choisie ; sinon אומדן choisi ; sinon אומדן ; sinon null (« חסר », jamais 0)
//  paye   = contrat ferme : paiements HT deja faits a ce fournisseur dans le projet (meme calcul que budget.php),
//           repartis dans l'ordre entre ses contrats fermes ; סעיף ouvert : 0
//  reste  = max(0, base - paye) ; depassement = reste x % / 100 ; prevision = base + depassement
// Lecture seule : rien n'est ecrit en base.

function bud_load($mysqli, $project_id, $is_en) {
    $chapters = array();
    $q = $mysqli->prepare("SELECT id, code, name_he, name_en, sort_order FROM dne_bud_chapters ORDER BY sort_order, code");
    $q->execute(); $q->store_result();
    foreach (fetch($q) as $c) $chapters[(int)$c->id] = $c;

    $items = array();
    $q = $mysqli->prepare("SELECT * FROM dne_bud_items WHERE id_project = ? ORDER BY item_no, id");
    $q->bind_param('i', $project_id); $q->execute(); $q->store_result();
    foreach (fetch($q) as $it) { $it->offers = array(); $it->contract = null; $it->ce = null; $items[(int)$it->id] = $it; }
    if (count($items) > 0) {
        $in = implode(',', array_map('intval', array_keys($items)));   // ids entiers venant de la base
        $q = $mysqli->prepare("SELECT o.*, s.name AS s_name, s.name_he AS s_name_he, s.nickname AS s_nick, s.nickname_he AS s_nick_he
                               FROM dne_bud_offers o LEFT JOIN dne_suppliers s ON s.id = o.id_supplier WHERE o.id_item IN ($in) ORDER BY o.id");
        $q->execute(); $q->store_result();
        foreach (fetch($q) as $o) $items[(int)$o->id_item]->offers[] = $o;
        $q = $mysqli->prepare("SELECT * FROM dne_bud_contracts WHERE id_item IN ($in) AND status = 'closed' ORDER BY id");
        $q->execute(); $q->store_result();
        foreach (fetch($q) as $c) $items[(int)$c->id_item]->contract = $c;
        $q = $mysqli->prepare("SELECT bce.id, bce.evaluation_cost,
                                      (SELECT SUM(m.quantity * m.price) FROM dne_costs_eval_modul m WHERE m.id_budget_costs_eval = bce.id) AS modules_total, i.id AS id_item
                               FROM dne_bud_items i JOIN dne_budget_costs_eval bce ON bce.id = i.id_costs_eval WHERE i.id IN ($in)");
        $q->execute(); $q->store_result();
        foreach (fetch($q) as $ce) {
            $ce->amount = ($ce->modules_total !== null && (float)$ce->modules_total > 0) ? (float)$ce->modules_total : (float)$ce->evaluation_cost;
            $items[(int)$ce->id_item]->ce = $ce;
        }
    }

    // paiements HT par fournisseur du projet (meme source que budget.php : dne_accounts_payments -> dne_payments2)
    $paid_by_sup = array();
    $q = $mysqli->prepare("SELECT ps.id_supplier AS id_supplier, SUM(p.paid_amount_vat_excluded) AS paid
                           FROM dne_accounts_payments ap
                           LEFT JOIN dne_payments2 p ON ap.id_payment = p.id
                           LEFT JOIN dne_projects_suppliers ps ON ap.id_projects_suppliers = ps.id
                           WHERE ps.id_project = ? GROUP BY ps.id_supplier");
    $q->bind_param('i', $project_id); $q->execute(); $q->store_result();
    foreach (fetch($q) as $r) $paid_by_sup[(int)$r->id_supplier] = (float)$r->paid;

    foreach ($items as $it) {
        $est = $it->ce ? $it->ce->amount : ($it->estimate_amount === null ? null : (float)$it->estimate_amount);
        $it->est = $est;
        $it->nb_quotes = 0; foreach ($it->offers as $o) if ($o->amount !== null) $it->nb_quotes++;
        $it->base = null; $it->kind = 'missing'; $it->sup_name = ''; $it->sub = '';
        if ($it->status === 'closed' && $it->contract) {
            $it->base = (float)$it->contract->final_amount; $it->kind = 'closed';
            $it->sup_name = $it->contract->supplier_name_snapshot; $it->id_supplier = (int)$it->contract->id_supplier;
            $it->sub = ($is_en ? 'chosen from ' : 'נבחר מתוך ') . (int)$it->contract->nb_offers_snapshot . ($is_en ? ' quotes' : ' הצעות');
        } else {
            $chosen = null;
            if ($it->chosen_type === 'offer') foreach ($it->offers as $o) if ((int)$o->id === (int)$it->id_offer_chosen && $o->amount !== null) $chosen = $o;
            if ($chosen) {
                $it->base = (float)$chosen->amount; $it->kind = 'offer'; $it->sup_name = bud_data_sup_name($chosen, $is_en);
                $it->sub = ($is_en ? 'chosen from ' : 'נבחר מתוך ') . $it->nb_quotes . ($is_en ? ' quotes' : ' הצעות');
            } else if ($est !== null) {
                $it->base = $est; $it->kind = 'estimate'; $it->sup_name = $is_en ? 'Estimate' : 'אומדן';
            }
        }
        $it->paid = 0.0;
    }
    // repartition des paiements d'un fournisseur entre ses contrats fermes, dans l'ordre des סעיפים
    foreach ($items as $it) {
        if ($it->kind !== 'closed') continue;
        $left = isset($paid_by_sup[$it->id_supplier]) ? $paid_by_sup[$it->id_supplier] : 0.0;
        $last = true; foreach ($items as $o) if ($o !== $it && $o->kind === 'closed' && $o->id_supplier === $it->id_supplier && (int)$o->item_no > (int)$it->item_no) $last = false;
        $it->paid = $last ? $left : min($left, $it->base);   // le dernier contrat du fournisseur prend le reste
        $paid_by_sup[$it->id_supplier] = $left - $it->paid;
    }
    foreach ($items as $it) {
        $pct = (float)$it->overrun_pct;
        $it->pct = $pct;
        $it->rem = $it->base === null ? 0.0 : max(0.0, $it->base - $it->paid);
        $it->over = $it->rem * $pct / 100;
        $it->fc = $it->base === null ? null : $it->base + $it->over;
    }
    return array('chapters' => $chapters, 'items' => $items);
}

function bud_data_sup_name($o, $is_en) {
    $c = $is_en ? array($o->s_name, $o->s_name_he, $o->s_nick, $o->s_nick_he) : array($o->s_name_he, $o->s_name, $o->s_nick_he, $o->s_nick);
    foreach ($c as $v) if (trim((string)$v) !== '') return $v;
    return '#' . (int)$o->id_supplier;
}

function bud_data_fmt($n) { if ($n === null) return ''; return (floor($n) == $n) ? number_format($n, 0, '.', ',') : number_format($n, 2, '.', ','); }
