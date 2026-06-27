class Bentuk:
    def luas(self):
        return 0

    def info(self):
        return f"Luasnya: {self.luas()}"

class Persegi(Bentuk):
    def __init__(self, sisi):
        self.sisi = sisi
    
    def luas(self):
        return self.sisi * 2

p = Persegi(4)

print(p.info())

# Mengganti nilai dari Class Parent