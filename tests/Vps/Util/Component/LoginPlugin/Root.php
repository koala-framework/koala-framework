<?php
class Vps_Util_Component_LoginPlugin_Root extends Vpc_Abstract
{
    public static function getSettings()
    {
        $ret = parent::getSettings();
        $ret['generators']['protectedPage'] = array(
            'class' => 'Vps_Component_Generator_Page_Static',
            'component' => 'Vps_Util_Component_LoginPlugin_ProtectedPage_Component',
        );
        $ret['generators']['publicPage'] = array(
            'class' => 'Vps_Component_Generator_Page_Static',
            'component' => 'Vps_Util_Component_LoginPlugin_Child_Component',
        );
        return $ret;
    }
}
