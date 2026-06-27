from abc import ABC, abstractmethod

class BisaDiskon(ABC):
    @abstractmethod
    def hitungDiskon(self, persen):
        pass

class Minuman(ABC):
    def __init__(self, nama, harga):
        self.nama = nama
        self.__harga = harga

    @abstractmethod
    def sajikan(self):
        pass

    @property
    def harga(self):
        return self.__harga

    @harga.setter
    def harga(self, nilai):
        if nilai < 0:
            return "invalid"
        self.__harga = nilai 

    def info(self):
        return f"{self.nama}: {self.harga}"

    def tambahKeStruk(self):
        print(f"+ {self.nama} Menu ditambahkan..")

    @classmethod
    def dariDick(cls, data):
        pass

    @staticmethod
    def cekTersedia(stok):
        if stok < 0:
            return f"Stok Habis"
        return "Stok Tersedia"

class Kopi(Minuman, BisaDiskon):
    def hitungDiskon(self, persen):
        return self.harga - (self.harga * persen / 100)

    def sajikan(self):
        return f"Menu Kopi Tersedia"

class Teh(Minuman):
    def sajikan(self):
        return f"Menu Teh Tersedia"

menu = [
    Kopi("Kopi Susu", 10000),
    Teh("Teh Sisri", 15000),
    Kopi("Kopi Capucino", 20000)
]

def tampilkanMenu(daftar):
    i = 1
    for m in menu:
        print(f"{i}. {m.info()}")
        i += 1

tampilkanMenu(menu)
pilihan = int(input("Pilih Menu: "))
if pilihan == 1:
    pilihan = pilihan - 1
    terpilih = menu[pilihan]
    diskon = int(input("Masukkan Diskon: "))
    hasil = terpilih.hitungDiskon(diskon)
    print(f"Harga {terpilih.nama}: {hasil}")
elif pilihan == 3:
    pilihan = pilihan - 1
    terpilih = menu[pilihan]
    diskon = int(input("Masukkan Diskon: "))
    hasil = terpilih.hitungDiskon(diskon)
    print(f"Harga {terpilih.nama}: {hasil}")
else:
    pilihan = pilihan - 1
    terpilih = menu[pilihan]
    print(f"Harga {terpilih.nama}:{terpilih.harga} ")