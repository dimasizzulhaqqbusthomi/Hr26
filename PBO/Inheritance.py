class Pohon:
    def __init__(self, nama, umur):
        self.nama = nama
        self.umur = umur
    
    def kriteria(self):
        return f"...."

class Anggur(Pohon):
    def __init__(self, nama, umur, buah):
        super().__init__(nama, umur)
        self.buah = buah
    
    def kriteria(self):
        return f"Pohon {self.nama}, Berumur {self.umur}, memiliki buah 10"

pohon = Anggur("Anggur", 18, 10)

print(pohon.kriteria())

# Mewarisi Object yang ada di Class Parent dan penulisan Syntax nya itu super().__init__(nama, umur) -> ini harus ditulis lagi sesuai yang ada di Class Parent