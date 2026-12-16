<?php
class Kwf_Util_Redirect
{
    public static function redirect($url)
    {
        $url = (string)$url;
        if (!$url) $url = '/';
        // browsers read "//host", "/\host" and "/<tab>/host" as another host
        $localUrlPattern = '#^' . preg_quote(Kwf_Setup::getBaseUrl(), '#') . '/(?![/\\\\\x00-\x20])#';
        if (!preg_match($localUrlPattern, $url)) throw new Kwf_Exception('Invalid Url');
        header('Location: ' . $url);
        exit;
    }
}
