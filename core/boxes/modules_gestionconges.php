<?php

include_once DOL_DOCUMENT_ROOT.'/core/boxes/modules_boxes.php';

class gestionconges_boxes extends ModeleBoxes
{
    public function loadBox()
    {
        return array(
            array(
                'file' => 'box_gestionconges.php',
                'note' => 'Widget Gestion des congés'
            )
        );
    }
}