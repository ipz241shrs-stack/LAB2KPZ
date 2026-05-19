<?php
require_once 'Devices.php';

interface TechFactory {
    public function createLaptop(): Laptop;
    public function createNetbook(): Netbook;
    public function createEBook(): EBook;
    public function createSmartphone(): Smartphone;
}

class IProneFactory implements TechFactory {
    public function createLaptop(): Laptop { return new IProneLaptop(); }
    public function createNetbook(): Netbook { return new IProneNetbook(); }
    public function createEBook(): EBook { return new IProneEBook(); }
    public function createSmartphone(): Smartphone { return new IProneSmartphone(); }
}

class KiaomiFactory implements TechFactory {
    public function createLaptop(): Laptop { return new KiaomiLaptop(); }
    public function createNetbook(): Netbook { return new KiaomiNetbook(); }
    public function createEBook(): EBook { return new KiaomiEBook(); }
    public function createSmartphone(): Smartphone { return new KiaomiSmartphone(); }
}

class BalaxyFactory implements TechFactory {
    public function createLaptop(): Laptop { return new BalaxyLaptop(); }
    public function createNetbook(): Netbook { return new BalaxyNetbook(); }
    public function createEBook(): EBook { return new BalaxyEBook(); }
    public function createSmartphone(): Smartphone { return new BalaxySmartphone(); }
}