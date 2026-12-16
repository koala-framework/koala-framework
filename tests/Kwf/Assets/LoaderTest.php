<?php
/**
 * @group Assets
 */
class Kwf_Assets_LoaderTest extends Kwf_Test_TestCase
{
    public function testRejectsParentDirectorySegment()
    {
        // Kwf_js/About.js exists, so only the traversal check can reject this request
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Loader::load('/assets/kwf/Kwf/../Kwf_js/About.js');
    }

    public function testRejectsAbsolutePath()
    {
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Loader::load('/assets/'.realpath(dirname(__FILE__).'/../../../Kwf_js/About.js'));
    }
}
