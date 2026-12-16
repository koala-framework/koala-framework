<?php
class Kwf_Controller_Action_Component_PreviewController extends Kwf_Controller_Action
{
    public function indexAction()
    {
        $this->view->config = Kwf_Registry::get('config')->preview->toArray();
        $this->view->xtype = 'kwf.component.preview';
    }

    public function redirectAction()
    {
        if (!$this->_getParam('url')) throw new Kwf_Exception('No redirect url param found');
        // browsers read "//host", "/\host" and "/<tab>/host" as another host
        if (!preg_match('#^/(?![/\\\\\x00-\x20])#', $this->_getParam('url'))) throw new Kwf_Exception('Invalid Url');
        header('Location: ' . $this->_getParam('url'));
        exit;
    }
}
