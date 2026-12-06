<?php
// Module budget v2 (אומדן תקציבי) : outils communs aux endpoints bud_*.php
// - session (memes reglages 30 jours que le reste du site) + controle de connexion
// - journal dne_bud_log
// - enregistrement d'un PDF dans uploads/ avec un nom unique (ne jamais ecraser un fichier existant)
require_once __DIR__ . '/session_config.php';
if (session_status() == PHP_SESSION_NONE) session_start();
include_once dirname(__DIR__) . '/functions/functions.php';
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (empty($_SESSION['id_user'])) { echo 'auth'; exit; }
$bud_user = (int)$_SESSION['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES) && (int)@$_SERVER['CONTENT_LENGTH'] > 0) {
    echo 'too_large';   // fichier plus gros que la limite du serveur
    exit;
}

function bud_log($id_project, $id_item, $action, $before = '', $after = '') {
    global $mysqli, $bud_user;
    $q = $mysqli->prepare("INSERT INTO dne_bud_log (id_project,id_item,action,before_txt,after_txt,id_user,created_date) VALUES (?,?,?,?,?,?,NOW())");
    $q->bind_param('iisssi', $id_project, $id_item, $action, $before, $after, $bud_user);
    $q->execute();
}

// retourne la ligne du סעיף (ou null)
function bud_item($id_item) {
    global $mysqli;
    $q = $mysqli->prepare("SELECT * FROM dne_bud_items WHERE id = ?");
    $q->bind_param('i', $id_item);
    $q->execute();
    $q->store_result();
    $r = fetch_unique($q);
    return (isset($r->id) && $r->id) ? $r : null;
}

// enregistre le PDF envoye dans le champ $field ; retourne le nom du fichier ou '' (pas de fichier) ; 'err' si echec
function bud_save_pdf($field, $prefix) {
    if (!isset($_FILES[$field]) || empty($_FILES[$field]['name'])) return '';
    if ((int)$_FILES[$field]['error'] !== UPLOAD_ERR_OK) return 'err';
    $clean = preg_replace('/[^A-Za-z0-9._-]+/', '_', basename($_FILES[$field]['name']));
    if ($clean === '' || $clean === '_') $clean = 'document.pdf';
    $name = 'bud_' . $prefix . '_' . time() . '_' . mt_rand(1000, 9999) . '_' . $clean;
    $dest = dirname(__DIR__) . '/uploads/' . $name;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) return 'err';
    return $name;
}

// montant saisi : '' -> null (vide n'est pas 0), sinon nombre (virgules de milliers acceptees)
function bud_amount($v) {
    $v = trim(str_replace([',', '₪', ' '], '', (string)$v));
    if ($v === '') return null;
    if (!is_numeric($v) || (float)$v < 0) return false;
    return round((float)$v, 2);
}
