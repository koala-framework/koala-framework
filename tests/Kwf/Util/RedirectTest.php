<?php
/**
 * @group Util
 */
class Kwf_Util_RedirectTest extends PHPUnit_Framework_TestCase
{
    public function offSiteUrls()
    {
        return array(
            array('//evil.example'),
            array('/\\evil.example'),
            array("/\t/evil.example"),
            array('https://evil.example'),
        );
    }

    /**
     * @dataProvider offSiteUrls
     * @expectedException Kwf_Exception
     */
    public function testRejectsOffSiteUrl($url)
    {
        Kwf_Util_Redirect::redirect($url);
    }

    /**
     * @dataProvider offSiteUrls
     */
    public function testOffSiteUrlIsNotLocal($url)
    {
        $this->assertFalse(Kwf_Util_Redirect::isLocalUrl($url));
    }

    public function testLocalUrlIsLocal()
    {
        $this->assertTrue(Kwf_Util_Redirect::isLocalUrl(Kwf_Setup::getBaseUrl().'/foo?bar=1'));
    }

    public function testNonStringIsNotLocal()
    {
        $this->assertFalse(Kwf_Util_Redirect::isLocalUrl(array('/foo')));
    }
}
