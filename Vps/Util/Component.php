<?php
class Vps_Util_Component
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
                    if (is_instance_of($c->componentClass, 'Vpc_Root_Abstract')) continue;
                    if (is_instance_of($c->componentClass, 'Vpc_Root_Category_Component')) continue;
                    if (is_instance_of($c->componentClass, 'Vpc_Root_DomainRoot_Domain_Component')) continue;
                    $n = Vpc_Abstract::getSetting($c->componentClass, 'componentName');
                    if ($n) {
                        $t[] = str_replace('.', ' ', $n);
                    }
                } while($c = $c->parent);
                if ($t) {
                    $msg .= "<br />".implode(' - ', array_reverse($t));
                } else {
                    $msg .= "<br />".trlVps("on multiple pages, eg. in a footer");
                }
            }
        }
        return $msg;
    }

    public static function duplicate(Vps_Component_Data $source, Vps_Component_Data $parentTarget)
    {
        $new = $source->generator->duplicateChild($source, $parentTarget);

        Vps_Component_Generator_Abstract::clearInstances();
        Vps_Component_Data_Root::reset();

        //TODO: schöner wär ein flag bei den komponenten ob es diese fkt im admin
        //gibt und dann für alle admins aufrufen
        //ändern sobald es für mehrere benötigt wird
        Vpc_Root_TrlRoot_Chained_Admin::duplicated($source, $new);

        return $new;
    }

    /**
     * Checks the login plugins of $data and its parents up to the page containing it.
     *
     * Needed wherever a child component is output by its id, as the parents' view plugins don't run then.
     */
    public static function isAccessDeniedByLoginPlugin(Vps_Component_Data $data)
    {
        $child = null;
        for ($c = $data; $c; $c = $c->isPage ? null : $c->parent) {
            foreach (Vpc_Abstract::getSetting($c->componentClass, 'plugins') as $pluginClass) {
                if (!is_instance_of($pluginClass, 'Vps_Component_Plugin_Interface_Login')) continue;
                // the plugin's own children (like -loginForm) must stay reachable, or nobody could log in
                if ($child && $child->generator->getClass() == $pluginClass) continue;
                $plugin = new $pluginClass($c->componentId);
                if ($plugin->isLoggedIn()) continue;

                // backend users may preview protected content, same as in Vpc_Basic_DownloadTag_Component::isValidMediaOutput()
                $userModel = Vps_Registry::get('userModel');
                $user = $userModel ? $userModel->getAuthedUser() : null;
                return !Vps_Registry::get('acl')->isAllowedComponentById($data->componentId, $data->componentClass, $user);
            }
            $child = $c;
        }
        return false;
    }
}
