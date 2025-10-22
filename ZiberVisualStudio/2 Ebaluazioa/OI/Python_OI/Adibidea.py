class KontuKorrontea:
    def __init__(self,titularra,diru_kopurua):
        self.titularra=titularra
        self.diru_kopurua=diru_kopurua
    
    def diruaSartu(self):
        zenbat = int(input("Zenbat diru sartu nahi duzu?"))
        self.diru_kopurua += zenbat

    def diruaAtera(self):
        zenbat = int(input("Zenbat diru atera nahi duzu?"))
        self.diru_kopurua -= zenbat
    
    def diruaIkusi(self,diru_kopurua):
        print(diru_kopurua)
    
k1 = KontuKorrontea("iker",200000)
k1.diruaAtera()
k1.diruaIkusi(k1.diru_kopurua)
k1.diruaSartu()
k1.diruaIkusi(k1.diru_kopurua)