<?php
// PDF « אומדן תקציבי » : meme contenu que l'ecran budget_costs_eval.php (module budget v2) - סעיפים par פרק, אומדן, offres,
// choix, contrat ferme, puis recapitulatif (תקציב מסכם). Lecture seule : rien n'est ecrit en base.
require_once('tcpdf_min/config/tcpdf_config.php');
require_once('tcpdf_min/tcpdf.php');
include 'functions/functions.php';
include 'include/bud_data.php';

$project_id = (int)@$_GET['project_id'];
$is_en = (@$_GET['lang_screen'] === 'EN');
function L($he, $en) { global $is_en; return $is_en ? $en : $he; }
function E($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$query = $mysqli->prepare("SELECT * FROM dne_projects WHERE id = ?");
$query->bind_param("i",$project_id);
$query->execute();
$query->store_result();
$project = fetch_unique($query);

$query = $mysqli->prepare("SELECT logo_stread FROM dne_logos");
$query->execute();
$query->store_result();
$logo = fetch_unique($query);

$data = bud_load($mysqli, $project_id, $is_en);
$items = $data['items'];
$chapters = $data['chapters'];

// groupes par פרק : כללי d'abord, puis l'ordre du catalogue
$groups = array(0 => array());
foreach ($chapters as $cid => $c) $groups[$cid] = array();
foreach ($items as $it) { $cid = (int)$it->id_chapter; if (!isset($groups[$cid])) $cid = 0; $groups[$cid][] = $it; }

$dir = $is_en ? 'ltr' : 'rtl';
$al = $is_en ? 'left' : 'right';
$al_num = $is_en ? 'right' : 'left';
$date = date('d/m/Y');
$project_name = $is_en ? @$project->name : @$project->name_he;
$GLOBALS['bud_pdf_footer_project'] = ($is_en ? 'Project ' : 'פרוייקט ') . $project_name;
$GLOBALS['bud_pdf_footer_file'] = date('Ymd') . '-Budget Cost Evaluation-' . @$project->nickname . '.pdf';   // caracteres latins : pas de melange hebreu / chiffres dans le pied de page

function fmt($n) { if ($n === null) return '—'; return (floor($n) == $n) ? number_format($n, 0, '.', ',') : number_format($n, 2, '.', ','); }

class PDF extends TCPDF {
    public function Footer() {
        $this->SetFont('freesans', '', 10);
        $this->SetY(-25);
        $this->Ln(min($this->getLastH(), 5));
        $this->Cell(0, 0, '', 'T');
        $this->SetX($this->lMargin);
        $pagePagination = 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages();
        // 3 cases : projet au bord, pagination au centre (largeur de son texte), nom du fichier a l'autre bord (raccourci si trop long)
        $footer_w = $this->getPageWidth() - $this->lMargin - $this->rMargin;
        $footer_mid = $this->GetStringWidth('Page 999 of 999') + 10;
        $footer_side = ($footer_w - $footer_mid) / 2;
        $footer_al = $this->getRTL() ? array('R', 'L') : array('L', 'R');
        $this->budFooterCell($footer_side, $GLOBALS['bud_pdf_footer_project'], $footer_al[0]);
        $this->Cell($footer_mid, 10, $pagePagination, 0, 0, 'C');
        $this->budFooterCell($footer_side, $GLOBALS['bud_pdf_footer_file'], $footer_al[1]);
        $this->SetFont('freesans', '', 10);
    }
    function budFooterCell($w, $txt, $align) {
        $fs = 10;
        $this->SetFont('freesans', '', $fs);
        while ($fs > 6 && $this->GetStringWidth($txt) > $w - 8) { $fs -= 0.5; $this->SetFont('freesans', '', $fs); }
        if ($this->GetStringWidth($txt) > $w - 8) {
            while (mb_strlen($txt, 'UTF-8') > 4 && $this->GetStringWidth($txt . '…') > $w - 8) $txt = mb_substr($txt, 0, mb_strlen($txt, 'UTF-8') - 1, 'UTF-8');
            $txt .= '…';
        }
        $this->Cell($w, 10, $txt, 0, 0, $align);
        $this->SetFont('freesans', '', 10);
    }
}

$TH = 'background-color:#0E3C5D;color:#ffffff;font-weight:bold;border:1px solid #0E3C5D;';
$TD = 'border:1px solid #c5b8aa;';

$html = '<table width="100%"><tr><td style="text-align:center;"><img src="uploads/' . E(@$logo->logo_stread) . '" /><br/></td></tr>';
$html .= '<tr><td style="text-align:center;"><span dir="' . $dir . '"><strong><u>' . E($project_name) . '<br/>' . L('אומדן תקציבי', 'Budget Cost Evaluation') . '<br/>' . $date . '</u></strong></span></td></tr>';
$html .= '<tr><td style="text-align:center;font-size:9px;color:#5b6b78;">' . L('סכומים בש״ח לפני מע״מ', 'Amounts in ₪ before VAT') . '</td></tr></table>';

if (count($items) == 0) {
    $html .= '<p style="text-align:center;color:#5b6b78;">' . L('אין עדיין סעיפים בפרויקט זה.', 'No items in this project yet.') . '</p>';
} else {
    foreach ($groups as $cid => $list) {
        if (count($list) == 0) continue;
        $cname = $cid == 0 ? L('כללי', 'General')
            : trim(($chapters[$cid]->code != '' ? L('פרק', 'Chapter') . ' ' . $chapters[$cid]->code . ' — ' : '') . ($is_en && $chapters[$cid]->name_en != '' ? $chapters[$cid]->name_en : $chapters[$cid]->name_he));
        $html .= '<div dir="' . $dir . '" style="text-align:' . $al . ';font-size:11px;color:#5b6b78;font-weight:bold;">' . E($cname) . '</div>';
        foreach ($list as $it) {
            $no = str_pad((int)$it->item_no, 2, '0', STR_PAD_LEFT);
            $html .= '<div dir="' . $dir . '" style="text-align:' . $al . ';font-size:12px;color:#1a5276;font-weight:bold;">' . $no . ' | ' . E($it->title) . '</div>';
            $html .= '<table dir="' . $dir . '" cellpadding="4" style="font-size:10px;" width="100%">';
            if ($it->kind === 'closed') {
                $c = $it->contract;
                $html .= '<tr><th width="55%" style="' . $TH . 'text-align:' . $al . ';">' . L('ספק', 'Supplier') . '</th><th width="25%" style="' . $TH . 'text-align:center;">' . L('סכום סופי ₪', 'Final amount ₪') . '</th><th width="20%" style="' . $TH . 'text-align:center;">' . L('סטטוס', 'Status') . '</th></tr>';
                $html .= '<tr style="background-color:#e8f5e9;font-weight:bold;"><td style="' . $TD . 'text-align:' . $al . ';">' . E($c->supplier_name_snapshot) . '<br/><span style="font-weight:normal;font-size:9px;">' . E($it->sub) . '</span></td><td style="' . $TD . 'text-align:center;">' . fmt((float)$c->final_amount) . '</td><td style="' . $TD . 'text-align:center;">' . L('התקשרות סגורה', 'Closed contract') . '</td></tr>';
            } else {
                $html .= '<tr><th width="45%" style="' . $TH . 'text-align:' . $al . ';">' . L('ספק / אומדן', 'Supplier / estimate') . '</th><th width="20%" style="' . $TH . 'text-align:center;">' . L('סכום ₪', 'Amount ₪') . '</th><th width="35%" style="' . $TH . 'text-align:' . $al . ';">' . L('הערה', 'Note') . '</th></tr>';
                $k = 0;
                if ($it->est !== null) {
                    $sel = ($it->chosen_type === 'estimate');
                    $bg = $k++ % 2 ? '#d4e4f2' : '#a9c6e0';
                    $html .= '<tr style="background-color:' . $bg . ';color:#5b6b78;' . ($sel ? 'font-weight:bold;' : '') . '"><td style="' . $TD . 'text-align:' . $al . ';">' . ($sel ? '✓ ' : '') . L('אומדן', 'Estimate') . '</td><td style="' . $TD . 'text-align:center;">(' . fmt($it->est) . ')</td><td style="' . $TD . '"></td></tr>';
                }
                foreach ($it->offers as $o) {
                    $sel = ($it->chosen_type === 'offer' && (int)$it->id_offer_chosen === (int)$o->id);
                    $bg = $k++ % 2 ? '#d4e4f2' : '#a9c6e0';
                    $html .= '<tr style="background-color:' . $bg . ';' . ($sel ? 'font-weight:bold;' : '') . '"><td style="' . $TD . 'text-align:' . $al . ';">' . ($sel ? '✓ ' : '') . E(bud_data_sup_name($o, $is_en)) . '</td><td style="' . $TD . 'text-align:center;">' . ($o->amount === null ? '—' : fmt((float)$o->amount)) . '</td><td style="' . $TD . 'text-align:' . $al . ';">' . E($o->remark) . '</td></tr>';
                }
                if ($it->est === null && count($it->offers) == 0)
                    $html .= '<tr><td colspan="3" style="' . $TD . 'text-align:center;color:#5b6b78;">' . L('אין עדיין אומדן או הצעות', 'No estimate or quotes yet') . '</td></tr>';
                $sum = $it->base === null ? L('עדיין לא נבחר תקציב', 'No budget selected yet')
                     : L('תקציב נבחר', 'Selected budget') . ': ' . E($it->sup_name) . ' — ' . fmt($it->base) . ' ₪' . ($it->sub !== '' ? ' | ' . E($it->sub) : '');
                $html .= '<tr style="background-color:#dedede;color:#1a5276;font-weight:bold;"><td colspan="3" style="' . $TD . 'text-align:' . $al . ';">' . $sum . '</td></tr>';
            }
            $html .= '</table><br/>';
        }
    }

    // recapitulatif : תקציב מסכם
    $html .= '<div dir="' . $dir . '" style="text-align:' . $al . ';font-size:12px;color:#1a5276;font-weight:bold;">' . L('תקציב מסכם', 'Budget summary') . '</div>';
    $html .= '<table dir="' . $dir . '" cellpadding="4" style="font-size:10px;" width="100%">';
    $html .= '<tr><th width="40%" style="' . $TH . 'text-align:' . $al . ';">' . L('סעיף', 'Item') . '</th><th width="40%" style="' . $TH . 'text-align:' . $al . ';">' . L('קבלן / ספק', 'Contractor / supplier') . '</th><th width="20%" style="' . $TH . 'text-align:center;">' . L('סכום ₪', 'Amount ₪') . '</th></tr>';
    $tot = 0; $k = 0; $missing = 0;
    foreach ($items as $it) {
        if ($it->base === null) $missing++; else $tot += $it->base;
        $bg = $it->kind === 'closed' ? '#e8f5e9' : ($k++ % 2 ? '#d4e4f2' : '#a9c6e0');
        $st = $it->kind === 'estimate' ? 'color:#5b6b78;' : (($it->kind === 'offer' || $it->kind === 'closed') ? 'font-weight:bold;' : '');
        $amt = $it->base === null ? '—' : ($it->kind === 'estimate' ? '(' . fmt($it->base) . ')' : fmt($it->base));
        $who = $it->base === null ? '<span style="color:#c62828;">' . L('חסר', 'Missing') . '</span>' : E($it->sup_name);
        $html .= '<tr style="background-color:' . $bg . ';' . $st . '"><td style="' . $TD . 'text-align:' . $al . ';">' . str_pad((int)$it->item_no, 2, '0', STR_PAD_LEFT) . ' | ' . E($it->title) . '</td><td style="' . $TD . 'text-align:' . $al . ';">' . $who . '</td><td style="' . $TD . 'text-align:center;">' . $amt . '</td></tr>';
    }
    $html .= '<tr style="background-color:#dedede;color:#1a5276;font-weight:bold;"><td colspan="2" style="' . $TD . 'text-align:' . $al . ';">' . L('סה״כ', 'Total') . ($missing ? ' (' . $missing . ' ' . L('סעיפים ללא סכום', 'items without amount') . ')' : '') . '</td><td style="' . $TD . 'text-align:center;">' . fmt($tot) . '</td></tr>';
    $html .= '</table>';
}

$pdf = new PDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->SetPageOrientation('P');
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
$pdf->setFontSubsetting(true);
$pdf->SetFont('dejavusans', '', 11, '', true);
$pdf->SetTextColor(0, 0, 0);
$pdf->setPrintHeader(false);
$pdf->setRTL(!$is_en);
$pdf->AddPage();
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
if (ob_get_level()) ob_end_clean();
$pdf->Output(date('Ymd') . '-Budget_Costs_Eval-' . @$project->nickname . '.pdf', 'I');
