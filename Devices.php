<?php


interface Laptop {
    public function getInfo(): string;
}

interface Netbook {
    public function getInfo(): string;
}

interface EBook {
    public function getInfo(): string;
}

interface Smartphone {
    public function getInfo(): string;
}


class IProneLaptop implements Laptop {
    public function getInfo(): string { return "💻 Laptop: IProne MacBook Air (Стильний, швидкий)"; }
}
class IProneNetbook implements Netbook {
    public function getInfo(): string { return "📟 Netbook: IProne MiniBook (Компактний для подорожей)"; }
}
class IProneEBook implements EBook {
    public function getInfo(): string { return "📚 EBook: IProne iRead (Екран Retina e-ink)"; }
}
class IProneSmartphone implements Smartphone {
    public function getInfo(): string { return "📱 Smartphone: IProne 15 Pro (Титановий корпус)"; }
}


class KiaomiLaptop implements Laptop {
    public function getInfo(): string { return "💻 Laptop: Kiaomi Mi Notebook (Топ за свої гроші)"; }
}
class KiaomiNetbook implements Netbook {
    public function getInfo(): string { return "📟 Netbook: Kiaomi RedmiBook Mini (Тонкий та автономний)"; }
}
class KiaomiEBook implements EBook {
    public function getInfo(): string { return "📚 EBook: Kiaomi Mi Reader (Підтримка всіх форматів)"; }
}
class KiaomiSmartphone implements Smartphone {
    public function getInfo(): string { return "📱 Smartphone: Kiaomi 14 Ultra (Камера від Leica)"; }
}

class BalaxyLaptop implements Laptop {
    public function getInfo(): string { return "💻 Laptop: Balaxy Book Ultra (Потужний AMOLED екран)"; }
}
class BalaxyNetbook implements Netbook {
    public function getInfo(): string { return "📟 Netbook: Balaxy Go (Енергоефективний ARM процесор)"; }
}
class BalaxyEBook implements EBook {
    public function getInfo(): string { return "📚 EBook: Balaxy NoteRead (З підтримкою стилуса S-Pen)"; }
}
class BalaxySmartphone implements Smartphone {
    public function getInfo(): string { return "📱 Smartphone: Balaxy S24 Ultra (Штучний інтелект Galaxy AI)"; }
}