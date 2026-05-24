<?php

include_once DOL_DOCUMENT_ROOT.'/core/boxes/modules_boxes.php';

class box_gestionconges extends ModeleBoxes
{
    public $boxcode = "gestionconges";
    public $boximg = "generic";
    public $boxlabel = "Congés";

    public function loadBox($max = 5)
    {
        $this->info_box_head = array(
            'text' => "CONGÉS"
        );

        // Direct link to external RH app to avoid issues with PHP redirect
        $link = 'http://localhost:3000';

        $this->info_box_contents[0][0] = array(
            'td' => 'class="nohover"',
            'text' => '<div style="display:flex; align-items:center; gap:12px;">'
                    . '<div style="width:54px; height:54px; border-radius:14px; background:#f7f2e6; display:flex; align-items:center; justify-content:center;">'
                    . '<i class="fa fa-umbrella-beach fa-lg" style="color:#ab7b3d;"></i>'
                    . '</div>'
                    . '<div style="text-align:left;">'
                    . '<div style="font-size:0.9rem; color:#2a65a5; font-weight:600; letter-spacing:0.05em;">Ouvrir</div>'
                    . '<div style="font-size:1rem; font-weight:500; color:#2d2d2d; margin-top:0.1rem;">Accéder à la gestion des congés</div>'
                    . '</div>'
                    . '</div>',
            'url' => 'http://localhost:5173/login',
            'target' => 'newtab',
        );
    }

    public function showBox($head = null, $contents = null, $nooutput = 0)
    {
        return parent::showBox($this->info_box_head, $this->info_box_contents, $nooutput);
    }
}