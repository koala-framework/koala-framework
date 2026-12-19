<?php
class Kwf_Util_Redirect
{
    public static function isLocalUrl($url)
    {
        if (!is_string($url)) return false;
        // browsers read "//host", "/\host" and "/<tab>/host" as another host
        $localUrlPattern = '#^' . preg_quote(Kwf_Setup::getBaseUrl(), '#') . '/(?![/\\\\\x00-\x20])#';
        return (bool)preg_match($localUrlPattern, $url);
    }

    public static function redirect($url)
    {
        $url = (string)$url;
        if (!$url) $url = '/';
        if (!self::isLocalUrl($url)) throw new Kwf_Exception('Invalid Url');
        header('Location: ' . $url);
        exit;
    }
}
