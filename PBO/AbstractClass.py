from abc import ABC, abstractmethod

class KendaraanAbstrak(ABC):
    def __init__(self, merk, harga):
        self.harga = harga
        self.merk = merk

    @abstractmethod
    def berjalan(self):
        pass

    def info(self):
        return f"{self.merk} memilik harga Rp. {self.harga}"

class Sedan(KendaraanAbstrak):
    def __init__(self, merk, harga, nama):
        super().__init__(merk, harga)
        self.nama = nama
    
    def berjalan(self):
        return f"Mobil{self.nama} dengan merk {self.info()} berjalan kencang"

sedan = Sedan("Sedan", 100000000, "Kiyoti")

print(sedan.berjalan())

# Class pewaris harus menggunakan abstrakmethod yang ada di class parent

# Disini juga bisa memamnggil method yang ada di CLass dengan cara {self.info()} tetap dengan cara seperti memanggil fungsi