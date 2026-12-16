<?php
class Kwf_Util_Component_LoginPlugin_ProtectedPage_Component extends Kwc_Abstract
{
    public static function getSettings()
    {
        $ret = parent::getSettings();
        $ret['plugins'] = array('Kwf_Util_Component_LoginPlugin_Plugin_Component');
        $ret['generators']['child'] = array(
            'class' => 'Kwf_Component_Generator_Static',
            'component' => 'Kwf_Util_Component_LoginPlugin_Child_Component',
        );
        return $ret;
    }
}
