from produktua import Produktua


class InbentarioenKudeaketa:
    def __init__(self):
        self.produktuak = []

    def produktuakErakutsi(self):
        izena = ""
        prezioaTotala = 0
        while izena != "irten":
            izena = input("Sartu produktuaren izena edo 'irten' amaitzeko:")

            if izena != "irten":
                kopurua = int(input("Sartu produktu kopurua:"))
                prezioa = float(input("Sartu prezioa unitateko:"))
                p = Produktua(izena, kopurua, prezioa)
                self.produktuak.append(p)

                for produkt in self.produktuak:
                    print(produkt)
                    prezioaTotala += produkt.prezioa * produkt.kopurua

                print(f"\nGuztira guztia: {prezioaTotala} €\n")
                prezioaTotala = 0

            else:
                break


i = InbentarioenKudeaketa()
i.produktuakErakutsi()
class Produktua:
    def __init__(self, izena, kopurua, prezioa):
        self.izena = izena
        self.kopurua = kopurua
        self.prezioa = prezioa

    def __str__(self):
        return f"Izena: {self.izena}, Kopurua: {self.kopurua}, Prezioa: {self.prezioa} €"
