import sqlite3
from klaseak import Ordenagailua, Gela, Solairua

def sqlite_irakurri(ruta=r"C:\Users\iugarteburu\Desktop\oinarri_ariketa\datuak\solairua_2\ordenagailuak.db"):
    try:
        # SQLitera konektatu
        con = sqlite3.connect(ruta)
        cursor = con.cursor()

        #Taulako erregistroak irakurri
        select = "SELECT id, gela, ip, sistema_eragilea, egoera FROM ordenagailuak"
        cursor.execute(select)

        #Emaitza tratatu
        gelak = []

        for lerroa in cursor.fetchall(): 
            gelakod = lerroa[1]
            
            zerrendan_dago = False
            #Zerrendako gela guztiak begiratu, gela kodea dagoeneko badagoen ikusteko
            for zerrendako_gela in gelak: 
                if zerrendako_gela.kodea == gelakod:
                    zerrendan_dago = True
                    gela = zerrendako_gela
            
            #Zerrendan ez baldin badago gela berria sortu
            if zerrendan_dago == False:
                gela = Gela(gelakod,"")
                gelak.append(gela)

            ord = Ordenagailua(
                kodea=lerroa[0],
                ip_helbidea=lerroa[2],
                sistema_eragilea=lerroa[3],
                oharrak=lerroa[4]
            )
            gela.gehitu_ordenagailua(ord)

    except sqlite3.Error as e:
        print(f"Errorea datu basea irakurtzean: {e}")
    return gelak


if __name__ == "__main__":
    gelak = sqlite_irakurri()

    print("BUKAERAKO ZERRENDA SQLITE3")
    for g in gelak:
        print(g)
        for o in g.ordenagailuak: 
            print(o)
        

