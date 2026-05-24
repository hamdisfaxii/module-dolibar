<?php

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modGestionConges extends DolibarrModules
{
    public function __construct($db)
    {
        global $langs;

        $this->db = $db;

        // Identifiant unique du module
        $this->numero = 105500;

        $this->rights_class = 'gestionconges';

        $this->family = "hr";
        $this->name = "gestionconges";
        $this->description = "Gestion des congés";
        $this->version = '1.0';

        $this->const_name = 'MAIN_MODULE_GESTIONCONGES';

        $this->picto = 'generic';

        $this->phpmin = array(7,0);
        $this->need_dolibarr_version = array(14,0);

        $this->langfiles = array();

        $this->module_parts = array();

        $this->dirs = array();
        $this->config_page_url = array();

        $this->depends = array();
        $this->requiredby = array();

        /*
         * =========================
         * MENU GAUCHE
         * =========================
         */
        $this->menu = array();

        $this->menu[] = array(
            'fk_menu' => 0,
            'type' => 'left',
            'titre' => 'Gestion des congés',
            'mainmenu' => 'hr',
            'leftmenu' => 'gestionconges',
            'url' => dol_buildpath('/custom/gestionconges/redirect.php', 1),
            'langs' => '',
            'position' => 100,
            'enabled' => '1',
            'perms' => '1',
            'target' => '',
            'user' => 0
        );

        /*
         * =========================
         * WIDGET DASHBOARD (BOX)
         * =========================
         */
        $this->boxes = array(
            0 => array(
                'file' => 'box_gestionconges@gestionconges',
                'note' => 'Gestion des congés Dashboard Box',
                'enabledbydefaulton' => 'Home'
            )
        );
    }
}