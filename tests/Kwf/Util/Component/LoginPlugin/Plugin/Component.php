<?php
class Kwf_Util_Component_LoginPlugin_Plugin_Component extends Kwf_Component_Plugin_Abstract
    implements Kwf_Component_Plugin_Interface_Login
{
    public static $isLoggedIn = false;

    public static function getSettings()
    {
        $ret = parent::getSettings();
        $ret['generators']['loginForm'] = array(
            'class' => 'Kwf_Component_Generator_Static',
            'component' => 'Kwf_Util_Component_LoginPlugin_Child_Component',
        );
        return $ret;
    }

    public function isLoggedIn()
    {
        return self::$isLoggedIn;
    }
}
