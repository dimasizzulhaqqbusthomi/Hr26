class RekeningBank:
    def __init__(self, nama, saldo):
        self.nama = nama
        self.__saldo = saldo

    @property
    def saldo(self):
        return self.__saldo

    @saldo.setter
    def saldo(self, nilai):
        if nilai < 0:
            return "Saldo tidak sesuai"

        self.__saldo = nilai

    def tampilkanData(self):
        print(f"Nama: {self.nama}, Saldo Saat Ini: {self.__saldo}")

tabungan = RekeningBank("Dimas", 150000)

tabungan.tampilkanData()

tabungan.saldo = 70000

tabungan.tampilkanData()

# Pada Object yang di defisinikan di def init itu self.__ dan hanya bisa di akses oleh @property yang mereturn self.__ dan untuk mengubahnya itu menggunakan @setter dengan cara menulisnya @saldo.setter 