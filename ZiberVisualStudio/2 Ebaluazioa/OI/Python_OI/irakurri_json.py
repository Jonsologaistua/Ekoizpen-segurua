import json
from klaseak import Ordenagailua, Gela, Solairua

def json_irakurri(ruta=r"C:\Users\iugarteburu\Desktop\oinarri_ariketa\datuak\solairua_4\ordenagailuak.db"):
    with open(ruta, "r", encoding="utf-8") as f:
        lerroak =json.load(f)

    gelak  =[]
    for lerroa in lerroak:
        gelakod = lerroa["room"]

        zerrendan_dago = False
        
        for zerrendako_gela in gelak:
            if zerrendako_gela.kodea == gelakod:
                zerrendan_dago = True
                gela = zerrendako_gela
        
        if zerrendan_dago == False:
            gela = Gela(gelakod, "")
            gelak.append(gela)

        ord = Ordenagailua(
            kodea=lerroa["id"],
            ip_helbidea=lerroa["ip"],
            sistema_eragilea=lerroa["os"],
            erosketa_data=lerroa["buydate"],
            azken_errebisioa=lerroa["revisiondate"],
            oharrak=lerroa.get("notes")
        )

        gela.gehitu_ordenagailua(ord)
    return gelak

if __name__ == "__main__":
    gelak = json_irakurri()

    print("BUKAERAKO ZERRENDA SQLITE3")
    for g in gelak:
        print(g)
        for o in g.ordenagailuak: 
            print(o)