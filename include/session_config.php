<?php
// Connexion gardee 60 jours (30 avant le 22/12/2026) (site, appli, Google) - a charger AVANT chaque session_start().
// Le serveur GoDaddy impose 24 h (86400 s) : sans ce reglage, n'importe quelle page effacait les connexions de plus d'un jour.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', '5184000');
}
