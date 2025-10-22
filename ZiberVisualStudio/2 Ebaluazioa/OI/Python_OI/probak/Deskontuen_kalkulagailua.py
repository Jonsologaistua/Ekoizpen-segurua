def kalkulatu(produktua,deskontua):
        produktu_finala = produktua - (produktua * deskontua / 100) 
        return produktu_finala
    
produktua = 1
while produktua!=0:
    produktua = float(input("produktuaren prezioa sartu: "))

    if produktua == 0:
        print("bale ba eskerrik asko")
    else:
        deskontua = float(input("sartu deskontuaren balioa: "))

    produktu_finala = kalkulatu(produktua,deskontua)

    print("deskontua aplikatu ondoren produkturaen prezioa: " + str(produktu_finala))