<?php
class Kwf_Assets_LoaderTest extends Kwf_Test_TestCase
{
    public function testRejectsParentDirectorySegment()
    {
        // trl.xml exists in the kwf root, so only the traversal check can reject this request
        $this->setExpectedException('Kwf_Assets_NotFoundException');
        $loader = new Kwf_Assets_Loader();
        $loader->getFileContents('kwf/Kwf/../trl.xml');
    }

    public function testRejectsAbsolutePath()
    {
        $this->setExpectedException('Kwf_Assets_NotFoundException');
        $loader = new Kwf_Assets_Loader();
        $loader->getFileContents(realpath(dirname(__FILE__).'/../../../trl.xml'));
    }
}
