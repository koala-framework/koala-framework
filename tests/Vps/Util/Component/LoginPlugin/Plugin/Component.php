<?php
class Vps_Util_Component_LoginPlugin_Plugin_Component extends Vps_Component_Plugin_Abstract
    implements Vps_Component_Plugin_Interface_Login
{
    public static $isLoggedIn = false;

    public static function getSettings()
    {
        $ret = parent::getSettings();
        $ret['generators']['loginForm'] = array(
            'class' => 'Vps_Component_Generator_Static',
            'component' => 'Vps_Util_Component_LoginPlugin_Child_Component',
        );
        return $ret;
    }

    public function isLoggedIn()
    {
        return self::$isLoggedIn;
    }
}
