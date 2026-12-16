<?php
/**
 * @group Assets
 */
class Kwf_Assets_LoaderTest extends Kwf_Test_TestCase
{
    private $_requestUri;

    public function setUp()
    {
        parent::setUp();
        $this->_requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : null;
    }

    public function tearDown()
    {
        if (is_null($this->_requestUri)) {
            unset($_SERVER['REQUEST_URI']);
        } else {
            $_SERVER['REQUEST_URI'] = $this->_requestUri;
        }
        parent::tearDown();
    }

    public function testRejectsParentDirectorySegment()
    {
        // Kwf_js/About.js exists, so only the traversal check can reject this request
        $_SERVER['REQUEST_URI'] = '/assets/kwf/Kwf/../Kwf_js/About.js';
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Loader::load();
    }

    public function testRejectsAbsolutePath()
    {
        $_SERVER['REQUEST_URI'] = '/assets/'.realpath(dirname(__FILE__).'/../../../Kwf_js/About.js');
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Loader::load();
    }
}
