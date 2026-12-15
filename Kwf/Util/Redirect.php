<?php
class Kwf_Util_Redirect
{
    public static function redirect($url)
    {
        $url = (string)$url;
        if (!$url) $url = '/';
        // browsers read "//host", "/\host" and "/<tab>/host" as another host
        if (!preg_match('#^/(?![/\\\\\x00-\x20])#', $url)) throw new Kwf_Exception('Invalid Url');
        header('Location: ' . $url);
        exit;
    }
}
