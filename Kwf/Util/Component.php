<?php
class Kwf_Util_Component
{
    public static function getHtmlLocations($components)
    {
        $ids = array();
        $msg = '';
        foreach ($components as $c) {
            if ($c->getPage()) {
                if (in_array($c->getPage()->componentId, $ids)) continue;
                $ids[] = $c->getPage()->componentId;
                $url = $c->getPage()->url;
                $msg .= "<br /><a href=\"$url\" target=\"_blank\">".$c->getTitle()."</a>";
            } else {
                if (in_array($c->componentId, $ids)) continue;
                $ids[] = $c->componentId;
                $t = array();
                do {
                    if (is_instance_of($c->componentClass, 'Kwc_Root_Abstract')) continue;
                    if (is_instance_of($c->componentClass, 'Kwc_Root_Category_Component')) continue;
                    if (is_instance_of($c->componentClass, 'Kwc_Root_DomainRoot_Domain_Component')) continue;
                    $n = Kwf_Trl::getInstance()->trlStaticExecute(Kwc_Abstract::getSetting($c->componentClass, 'componentName'));
                    if ($n) {
                        $t[] = str_replace('.', ' ', $n);
                    }
                } while($c = $c->parent);
                if ($t) {
                    $msg .= "<br />".implode(' - ', array_reverse($t));
                } else {
                    $msg .= "<br />".trlKwf("on multiple pages, eg. in a footer");
                }
            }
        }
        return $msg;
    }

    public static function getDuplicateProgressSteps(Kwf_Component_Data $source)
    {
        return $source->generator->getDuplicateProgressSteps($source);
    }

    /**
     * Recursively duplicate components
     *
     * You need to call afterDuplicate afterwards!
     */
    public static function duplicate(Kwf_Component_Data $source, Kwf_Component_Data $parentTarget, Zend_ProgressBar $progressBar = null)
    {
        $new = $source->generator->duplicateChild($source, $parentTarget, $progressBar);

        if (!$new) {
            throw new Kwf_Exception("Failed duplicating '$source->componentId'");
        }

        Kwf_Component_Generator_Abstract::clearInstances();
        Kwf_Component_Data_Root::reset();

        //TODO: schöner wär ein flag bei den komponenten ob es diese fkt im admin
        //gibt und dann für alle admins aufrufen
        //ändern sobald es für mehrere benötigt wird
        Kwc_Root_TrlRoot_Chained_Admin::duplicated($source, $new);

        return $new;
    }

    /**
     * Needs to be called after (multiple) duplicate() calls with a common root
     */
    public static function afterDuplicate(Kwf_Component_Data $rootSource, Kwf_Component_Data $rootTarget)
    {
        foreach (Kwf_Component_Abstract::getComponentClasses() as $c) {
            $admin = Kwf_Component_Abstract_Admin::getInstance($c);
            $admin->afterDuplicate($rootSource, $rootTarget);
        }
    }

    public static function dispatchRender()
    {
        if ((!isset($_REQUEST['url']) || !$_REQUEST["url"]) && (!isset($_REQUEST['componentId']) || !$_REQUEST['componentId']) && (!isset($_REQUEST['dbId']) || !$_REQUEST['dbId'])) {
            throw new Kwf_Exception_NotFound();
        }
        if (isset($_REQUEST['componentId'])) {
            $data = Kwf_Component_Data_Root::getInstance()->getComponentById($_REQUEST['componentId']);
        } else if (isset($_REQUEST['dbId'])) {
            $data = Kwf_Component_Data_Root::getInstance()->getComponentByDbId($_REQUEST['dbId'], array('limit'=>1));
        } else {
            $url = $_REQUEST['url'];
            if (!is_string($url)) {
                throw new Kwf_Exception_NotFound();
            }
            $parsedUrl = parse_url($url);
            if (isset($parsedUrl['query'])) {
                foreach (explode('&' , $parsedUrl['query']) as $get) {
                    if (!$get) continue;
                    $pos = strpos($get, '=');
                    $_GET[substr($get, 0, $pos)] = substr($get, $pos+1); //ouch
                    $_REQUEST[substr($get, 0, $pos)] = substr($get, $pos+1); //ouch
                }
            }
            $data = Kwf_Component_Data_Root::getInstance()->getPageByUrl($url, null);
        }
        if (!$data) throw new Kwf_Exception_NotFound();
        // the renderer applies the plugins of $data itself, but not the ones of its parents
        $loginPlugins = self::_getLoginPlugins($data, false);
        if (self::_isAccessDenied($data, $loginPlugins)) {
            throw new Kwf_Exception_AccessDenied();
        }
        $contentSender = Kwc_Abstract::getSetting($data->componentClass, 'contentSender');
        $contentSender = new $contentSender($data);
        if ($loginPlugins) ob_start();
        $contentSender->sendContent(false);
        if ($loginPlugins) {
            // sendContent() sends output without dynamic parts as public, a shared cache would serve it to everyone
            header('Cache-Control: private, no-store');
            header('Pragma: no-cache');
            header_remove('Expires');
            ob_end_flush();
        }

        Kwf_Benchmark::shutDown();
        exit;
    }

    /**
     * Checks the login plugins of $data and its parents up to the page containing it.
     *
     * Needed wherever a child component is output by its id, as the parents' view plugins don't run then.
     */
    public static function isAccessDeniedByLoginPlugin(Kwf_Component_Data $data)
    {
        return self::_isAccessDenied($data, self::_getLoginPlugins($data, true));
    }

    private static function _getLoginPlugins(Kwf_Component_Data $data, $includeOwnPlugins)
    {
        $ret = array();
        $child = null;
        for ($c = $data; $c; $c = $c->isPage ? null : $c->parent) {
            if ($child || $includeOwnPlugins) {
                foreach ($c->getComponent()->getActiveViewPlugins() as $pluginClass) {
                    if (!is_instance_of($pluginClass, 'Kwf_Component_Plugin_Interface_Login')) continue;
                    // the plugin's own children (like -loginForm) must stay reachable, or nobody could log in
                    if ($child && $child->generator->getClass() == $pluginClass) continue;
                    $ret[] = Kwf_Component_Plugin_Abstract::getInstance($pluginClass, $c->componentId);
                }
            }
            $child = $c;
        }
        return $ret;
    }

    private static function _isAccessDenied(Kwf_Component_Data $data, array $loginPlugins)
    {
        foreach ($loginPlugins as $plugin) {
            if ($plugin->isLoggedIn()) continue;

            // backend users may preview protected content, same as in Kwf_Media_Output_Component::isValid()
            $userModel = Kwf_Registry::get('userModel');
            $user = $userModel ? $userModel->getAuthedUser() : null;
            return !Kwf_Registry::get('acl')->isAllowedComponentById($data->componentId, $data->componentClass, $user);
        }
        return false;
    }
}
