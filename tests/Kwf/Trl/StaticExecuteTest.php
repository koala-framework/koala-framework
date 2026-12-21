<?php
class Kwf_Trl_StaticExecuteTest extends Kwf_Test_TestCase
{
    public function testTrlStaticExecuteRejectsObject()
    {
        $this->setExpectedException('Kwf_Exception');
        Kwf_Trl::getInstance()->trlStaticExecute('*trlserialized-'.serialize(new stdClass()).'-/trlserialized*');
    }

    public function testTrlStaticExecuteRejectsUnknownType()
    {
        $this->setExpectedException('Kwf_Exception');
        $data = serialize(array('type' => 'setLanguages', 'args' => array(array())));
        Kwf_Trl::getInstance()->trlStaticExecute('*trlserialized-'.$data.'-/trlserialized*');
    }
}
