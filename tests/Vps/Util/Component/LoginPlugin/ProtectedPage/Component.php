<?php
class Vps_Util_Component_LoginPlugin_ProtectedPage_Component extends Vpc_Abstract
{
    public static function getSettings()
    {
        $ret = parent::getSettings();
        $ret['plugins'] = array('Vps_Util_Component_LoginPlugin_Plugin_Component');
        $ret['generators']['child'] = array(
            'class' => 'Vps_Component_Generator_Static',
            'component' => 'Vps_Util_Component_LoginPlugin_Child_Component',
        );
        return $ret;
    }
}
