from klaseak import Ordenagailua, Gela, Solairua
import csv

def csv_irakurri(ruta):
    gelak = []
    with open(ruta, newline='') as csvfile:
        reader = csv.DictReader(csvfile)
        for lerroa in reader:
            gelakod = lerroa ["Gela"]

            #lelengo buelta danez gelan zerbait sartu ebahr da
            if len(gelak) == 0:
                gela = Gela(gelakod, "")
                gelak.append(gela)
            
            zerrendan_dago = False
            #zerrendan ez badago sartu
            for zerrendako_gela in gelak:
                if zerrendako_gela.kodea == gelakod:
                    zerrendan_dago = True
                    gela = zerrendako_gela

                if zerrendan_dago == False:
                    gela = Gela(gelakod,"")
                    gelak.append(gela)

            #ordenagailuen atala

            ord = Ordenagailua(
                kodea= lerroa ["Ordenagailua"],
                ip_helbidea= lerroa ["IP Helbidea"],
                sistema_eragilea= lerroa ["Sistema Eragilea"],
                oharrak = lerroa ["Oharrak"]
            )
            gela.gehitu_ordenagailua(ord)

            ruta = csv_irakurri(r'C:\xampp\htdocs\ZiberVisualStudio\Python\baliabideak\datuak\solairua_1\ordenagailuak.csv')

            print("BUKAREAKO ZERRENDA")
            for g in gelak:
                print(g)
                for o in g.ordenagailuak:
                    print(o)


