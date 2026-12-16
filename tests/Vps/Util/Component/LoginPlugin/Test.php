<?php
class Vps_Util_Component_LoginPlugin_Test extends Vpc_TestAbstract
{
    public function setUp()
    {
        parent::setUp('Vps_Util_Component_LoginPlugin_Root');
        Vps_Util_Component_LoginPlugin_Plugin_Component::$isLoggedIn = false;
    }

    public function testChildOfProtectedPageIsDenied()
    {
        $child = $this->_root->getComponentById('root_protectedPage-child');
        $this->assertTrue(Vps_Util_Component::isAccessDeniedByLoginPlugin($child));
    }

    public function testChildOfProtectedPageIsAllowedWhenLoggedIn()
    {
        Vps_Util_Component_LoginPlugin_Plugin_Component::$isLoggedIn = true;
        $child = $this->_root->getComponentById('root_protectedPage-child');
        $this->assertFalse(Vps_Util_Component::isAccessDeniedByLoginPlugin($child));
    }

    public function testLoginFormOfPluginIsAllowed()
    {
        $loginForm = $this->_root->getComponentById('root_protectedPage-loginForm');
        $this->assertFalse(Vps_Util_Component::isAccessDeniedByLoginPlugin($loginForm));
    }

    public function testProtectedPageIsDenied()
    {
        $page = $this->_root->getComponentById('root_protectedPage');
        $this->assertTrue(Vps_Util_Component::isAccessDeniedByLoginPlugin($page));
    }

    public function testPublicPageIsAllowed()
    {
        $page = $this->_root->getComponentById('root_publicPage');
        $this->assertFalse(Vps_Util_Component::isAccessDeniedByLoginPlugin($page));
    }
}
