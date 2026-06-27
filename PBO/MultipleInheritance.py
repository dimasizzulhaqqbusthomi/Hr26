from abc import ABC, abstractmethod

class Terbang(ABC):
    @classmethod
    def terbang(self):
        pass

class Berenang(ABC):
    @classmethod
    def berenang(self):
        pass

class Bebek(Terbang, Berenang):
    def terbang(self):
        return f"terbang"

    def berenang(self):
        return f"Berenang"

    def info(self):
        return f"Bebek itu bisa {self.terbang()} dan {self.berenang()}"

bebek = Bebek()

print(bebek.info())