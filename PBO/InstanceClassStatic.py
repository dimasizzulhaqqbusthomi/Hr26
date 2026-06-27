class Kopi:
    diskonKopi = 10

    def __init__(self, jenis, harga):
        self.jenis = jenis
        self.harga = harga

    def info(self):
        return f"{self.jenis}: Rp. {self.harga}"

    @classmethod
    def ubahDiskonKopi(cls, diskon):
        cls.diskonKopi = diskon
        
    @staticmethod
    def hitungDiskon(harga, diskon):
        return harga - (harga * diskon / 100)

print("===== MENU KOPI MADURA =====")
print("1. Capucino : Rp. 10.000")
print("2. Torabika : Rp. 15.000")
print("3. Nescafe : Rp. 18.000")

print("============================")
pilihan = int(input("Pilih Menu: "))

if pilihan == 1:
    pesanan = Kopi("Capucino", 10000)
elif pilihan == 2:
    pesanan = Kopi("Torabika", 15000)
elif pilihan == 3:
    pesanan = Kopi("Nescafe", 18000)

print("============================")
validasiDiskon = input("Apakah ada diskon?(y/n) ")

if validasiDiskon == "y":
    diskonBaru = int(input("Masukkan Diskon: "))

    # Mengubah diskon di Variable Global
    Kopi.ubahDiskonKopi(diskonBaru)

    # Menggunakan Diskon Kopi milik class Global
    hitungDiskon = Kopi.hitungDiskon(pesanan.harga, Kopi.diskonKopi)
    print("============================")
    print(f"Diskon Aktif: {diskonBaru}")
    print(f"Harga Setelah Diskon: {hitungDiskon}")

# Jadi disini cls itu untuk mengakses, mengubah data Class Global
# Static untuk menghitung