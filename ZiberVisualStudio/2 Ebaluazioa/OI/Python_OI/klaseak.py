class Ordenagailua:
    def __init__(self, kodea, ip_helbidea=None, sistema_eragilea=None, erosketa_data=None, azken_errebisioa=None, oharrak=""):
        self.kodea = kodea
        self.ip_helbidea = ip_helbidea
        self.sistema_eragilea = sistema_eragilea
        self.erosketa_data = erosketa_data
        self.azken_errebisioa = azken_errebisioa
        self.oharrak = oharrak

    def __str__(self):
        return f"Ordenagailua: {self.kodea} - {self.ip_helbidea} ({self.sistema_eragilea})"


class Gela:
    def __init__(self, kodea, izena=None):
        self.kodea = kodea
        self.izena = izena
        self.ordenagailuak = []

    def gehitu_ordenagailua(self, ordenagailua):
        self.ordenagailuak.append(ordenagailua)

    def __str__(self):
        return f"Gela: {self.kodea} - {self.izena} ({len(self.ordenagailuak)} ordenagailu)"


class Solairua:
    def __init__(self, kodea, izena):
        self.kodea = kodea
        self.izena = izena
        self.gelak = []

    def gehitu_gela(self, gela):
        self.gelak.append(gela)

    def __str__(self):
        return f"Solairua: {self.kodea} - {self.izena} ({len(self.gelak)} gela)"


# ----------------------------
# Programa nagusia
# ----------------------------

if __name__ == "__main__":
    # Ordenagailuak sortu
    ord1 = Ordenagailua(
        kodea="1",
        ip_helbidea="192.168.74.1",
        sistema_eragilea="Windows 11"
    )

    ord2 = Ordenagailua(
        kodea="2",
        ip_helbidea="192.168.74.2",
        sistema_eragilea="Ubuntu 22.04"
    )

    # Gela sortu eta ordenagailuak gehitu
    gela1 = Gela("G001", "Informatika Laborategia")
    gela1.gehitu_ordenagailua(ord1)
    gela1.gehitu_ordenagailua(ord2)

    gela2 = Gela("G002", "Ziber")

    # Solairua sortu eta gela gehitu
    solairua1 = Solairua("S1", "Lehen solairua")
    solairua1.gehitu_gela(gela1)
    solairua1.gehitu_gela(gela2)

    # Emaitzak erakutsi
    print(solairua1)
    for gela in solairua1.gelak:
        print("  ", gela)
        for ord in gela.ordenagailuak:
            print("     ", ord)