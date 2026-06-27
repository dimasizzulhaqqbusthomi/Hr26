class Kucing:
    def bersuara(self):
        return "Meow!"


class Anjing:
    def bersuara(self):
        return "Guk guk!"


class Sapi:
    def bersuara(self):
        return "Moooo!"


# =========================
# POLYMORPHISM (DUCK TYPING)
# =========================

hewan_hewan = [
    Kucing(),
    Anjing(),
    Sapi()
]

for h in hewan_hewan:
    print(h.bersuara())

# Polymorphism tidak peduli Class penting miliki method yang sama dan cara manggilnya dengan cara menulis Class nya dan ditaruh dalam sebuah List, memanggilnya dengan cara menggunakan perulangan For/While