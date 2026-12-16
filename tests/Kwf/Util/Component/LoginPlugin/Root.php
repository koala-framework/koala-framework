<?php
class Kwf_Util_Component_LoginPlugin_Root extends Kwc_Abstract
{
    public static function getSettings()
    {
        $ret = parent::getSettings();
        $ret['generators']['protectedPage'] = array(
            'class' => 'Kwf_Component_Generator_Page_Static',
            'component' => 'Kwf_Util_Component_LoginPlugin_ProtectedPage_Component',
        );
        $ret['generators']['publicPage'] = array(
            'class' => 'Kwf_Component_Generator_Page_Static',
            'component' => 'Kwf_Util_Component_LoginPlugin_Child_Component',
        );
        return $ret;
    }
}
