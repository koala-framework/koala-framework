<?php
class Kwf_Util_Component_LoginPlugin_Plugin_Component extends Kwf_Component_Plugin_Abstract
    implements Kwf_Component_Plugin_Interface_Login
{
    public static $isLoggedIn = false;

    public function isLoggedIn()
    {
        return self::$isLoggedIn;
    }
}
