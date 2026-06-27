class Mahasiswa:
    def __init__(self, nama, umur):
        self.nama = nama
        self.umur = umur

    def perkenalan(self):
        return f"{self.nama} berumur {self.umur}"

data_mahasiswa = []

for data in range(3):
    print(f"Masukkan data mahasiswa ke-{data+1}")
    nama = input("Masukkan Nama Kamu: ")
    umur = input("Masukkan Umur Kamu: ")

    mhs = Mahasiswa(nama, umur)
    data_mahasiswa.append(mhs)

for mahasiswa in data_mahasiswa:
    mahasiswa.perkenalan()