-- =====================================================================
-- Module budget v2 (SPEC_HE v2.0) : ecran אומדן תקציבי
-- 6 NOUVELLES tables. AUCUNE table existante n'est modifiee.
-- A lancer a la main dans phpMyAdmin :
--   1) base dne_beta       (serveur dev)
--   2) base dn-engineering (prod) - seulement apres validation sur dev
-- Sans risque si relance : CREATE TABLE IF NOT EXISTS.
-- =====================================================================

-- catalogue officiel des פרקים (commun a tous les projets). Vide tant que le client n'a pas envoye la liste.
CREATE TABLE IF NOT EXISTS `dne_bud_chapters` (
  `id` int(1) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `name_he` varchar(150) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `name_en` varchar(150) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- סעיפים d'un projet
CREATE TABLE IF NOT EXISTS `dne_bud_items` (
  `id` int(1) unsigned NOT NULL AUTO_INCREMENT,
  `id_project` int(1) unsigned NOT NULL,
  `id_chapter` int(1) unsigned DEFAULT NULL,             -- NULL = כללי
  `item_no` int(11) NOT NULL DEFAULT 0,
  `title` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `estimate_amount` decimal(12,2) DEFAULT NULL,          -- אומדן tape a la main ; NULL = pas d'אומדן (vide <> 0)
  `id_costs_eval` int(1) unsigned DEFAULT NULL,          -- lien vers dne_budget_costs_eval (אומדן du formulaire)
  `chosen_type` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,   -- 'estimate' / 'offer' / NULL
  `id_offer_chosen` int(1) unsigned DEFAULT NULL,
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'open',   -- 'open' / 'closed'
  `overrun_pct` decimal(5,2) NOT NULL DEFAULT 20.00,
  `overrun_manual` tinyint(1) NOT NULL DEFAULT 0,
  `remark` text COLLATE utf8_unicode_ci,
  `created_by` int(1) unsigned NOT NULL DEFAULT 0,
  `created_date` datetime NOT NULL,
  `updated_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_project` (`id_project`),
  KEY `id_chapter` (`id_chapter`),
  KEY `id_costs_eval` (`id_costs_eval`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- offres des fournisseurs pour un סעיף
CREATE TABLE IF NOT EXISTS `dne_bud_offers` (
  `id` int(1) unsigned NOT NULL AUTO_INCREMENT,
  `id_item` int(1) unsigned NOT NULL,
  `id_supplier` int(1) unsigned NOT NULL,
  `amount` decimal(12,2) DEFAULT NULL,                   -- NULL = pas de montant (offre non choisissable)
  `remark` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `pdf` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `created_by` int(1) unsigned NOT NULL DEFAULT 0,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_item` (`id_item`),
  KEY `id_supplier` (`id_supplier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- contrats fermes (jamais supprimes ; reouverture = status 'reopened')
CREATE TABLE IF NOT EXISTS `dne_bud_contracts` (
  `id` int(1) unsigned NOT NULL AUTO_INCREMENT,
  `id_item` int(1) unsigned NOT NULL,
  `id_supplier` int(1) unsigned NOT NULL,
  `id_offer` int(1) unsigned DEFAULT NULL,
  `final_amount` decimal(12,2) NOT NULL,
  `pdf` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'closed',   -- 'closed' / 'reopened'
  `supplier_name_snapshot` varchar(150) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `offer_amount_snapshot` decimal(12,2) DEFAULT NULL,
  `nb_offers_snapshot` int(11) NOT NULL DEFAULT 0,
  `closed_by` int(1) unsigned NOT NULL DEFAULT 0,
  `closed_date` datetime NOT NULL,
  `reopened_by` int(1) unsigned DEFAULT NULL,
  `reopened_date` datetime DEFAULT NULL,
  `id_order` int(1) unsigned DEFAULT NULL,               -- pour plus tard (« העבר להזמנה »)
  PRIMARY KEY (`id`),
  KEY `id_item` (`id_item`),
  KEY `id_supplier` (`id_supplier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- חומר לתמחור : fichiers ou liens d'un סעיף
CREATE TABLE IF NOT EXISTS `dne_bud_materials` (
  `id` int(1) unsigned NOT NULL AUTO_INCREMENT,
  `id_item` int(1) unsigned NOT NULL,
  `kind` varchar(10) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'file',   -- 'file' / 'link'
  `file_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `url` varchar(500) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `label` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `created_by` int(1) unsigned NOT NULL DEFAULT 0,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_item` (`id_item`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- journal des actions du module
CREATE TABLE IF NOT EXISTS `dne_bud_log` (
  `id` int(1) unsigned NOT NULL AUTO_INCREMENT,
  `id_project` int(1) unsigned NOT NULL DEFAULT 0,
  `id_item` int(1) unsigned DEFAULT NULL,
  `action` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `before_txt` text COLLATE utf8_unicode_ci,
  `after_txt` text COLLATE utf8_unicode_ci,
  `id_user` int(1) unsigned NOT NULL DEFAULT 0,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_project` (`id_project`),
  KEY `id_item` (`id_item`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
