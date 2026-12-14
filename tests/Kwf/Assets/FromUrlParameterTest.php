<?php
class Kwf_Assets_FromUrlParameterTest extends Kwf_Test_TestCase
{
    public function testPackageRejectsClassThatIsNoProviderList()
    {
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Package::fromUrlParameter('Kwf_Assets_Package', 'Kwf_Exception:Foo');
    }

    public function testLazyLoadRejectsClassThatIsNoProviderList()
    {
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Package_LazyLoad::fromUrlParameter('Kwf_Assets_Package_LazyLoad', 'Kwf_Exception:Foo:');
    }

    public function testTestPackageRejectsParentDirectory()
    {
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Package_TestPackage::fromUrlParameter('Kwf_Assets_Package_TestPackage', '.._.._x::Foo');
    }

    public function testTestPackageRejectsAbsolutePath()
    {
        $this->setExpectedException('Kwf_Exception_NotFound');
        Kwf_Assets_Package_TestPackage::fromUrlParameter('Kwf_Assets_Package_TestPackage', '_etc_x::Foo');
    }

    public function testTestPackageAcceptsTestDirectory()
    {
        $package = Kwf_Assets_Package_TestPackage::fromUrlParameter('Kwf_Assets_Package_TestPackage', 'Kwf_Assets_DependencyAtRequire::Foo');
        $this->assertInstanceOf('Kwf_Assets_Package_TestPackage', $package);
    }
}
