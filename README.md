# J.R.R. Tolkien Bibliográfiai Webalkalmazás

Ez a projekt a szakdolgozatom keretében készült bibliográfiai
webalkalmazás, amely J. R. R. Tolkien műveinek és a Tolkien-univerzumhoz
kapcsolódó kiadványoknak a rendszerezésére és bemutatására szolgál.

Az alkalmazás lehetővé teszi a könyvek böngészését, cím szerinti
keresését és kategória szerinti szűrését. A rendszerhez egy
adminisztrációs felület is tartozik, amelyen keresztül a könyvek adatai
karbantarthatók.

## Főbb funkciók

### Publikus felület

-   könyvek listázása kártyás elrendezésben;
-   cím szerinti keresés;
-   kategória szerinti szűrés;
-   részletes könyvadatok megjelenítése;
-   könyvborítók megjelenítése;
-   reszponzív megjelenés.

### Adminisztrációs felület

-   adminisztrátori bejelentkezés;
-   könyvek áttekintése;
-   új könyv hozzáadása;
-   könyvadatok módosítása;
-   könyvek törlése;
-   könyvborító feltöltése új könyv hozzáadásakor.

## Alkalmazott technológiák

-   **Frontend:** HTML5, CSS3, JavaScript
-   **Backend:** PHP 8.x
-   **Adatbázis:** MariaDB
-   **Adatbázis-kapcsolat:** PHP PDO
-   **Webszerver:** Apache
-   **Fejlesztési környezet:** XAMPP
-   **Végleges tesztelési környezet:** Debian GNU/Linux, Apache, MariaDB
    és PHP
-   **Adatbázis-kezelés:** phpMyAdmin

A webalkalmazás külső PHP framework alkalmazása nélkül készült.

## Projekt felépítése
```text
tolkien-bibliography/
│
├── admin/
│   ├── add_book.php
│   ├── dashboard.php
│   ├── delete_book.php
│   ├── edit_book.php
│   └── login.php
│
├── css/
│   └── style.css
│
├── images/
│   └── könyvborítók
│
├── includes/
│   ├── db.php
│   ├── footer.php
│   └── header.php
│
├── js/
│   └── main.js
│
├── book.php
├── index.php
├── tolkien_bibliography.sql
└── README.md
```

## Szükséges környezet

A projekt kétféle környezetben futtatható.

### 1. XAMPP környezet

Az egyszerű helyi futtatáshoz használható:

-   Windows;
-   XAMPP;
-   Apache;
-   MariaDB/MySQL-kompatibilis adatbázis-környezet;
-   PHP;
-   phpMyAdmin;
-   webböngésző.

### 2. Debian + LAMP környezet

A projekt végleges tesztelését Debian GNU/Linux virtuális gépen
végeztem. A környezet fő elemei:

-   Debian GNU/Linux;
-   Apache;
-   MariaDB;
-   PHP;
-   `php-mysql`;
-   OpenSSL;
-   VirtualBox.

A Debian környezetben az alkalmazás HTTPS-kapcsolaton keresztül, a
`tolkien-bibliography.hu` helyi domainnéven is tesztelhető.

------------------------------------------------------------------------

# Telepítés és futtatás XAMPP alatt

## 1. XAMPP telepítése

Telepítsd a XAMPP környezetet, majd indítsd el az Apache és az
adatbázis-szolgáltatást.

## 2. A projekt fájljainak elhelyezése

Másold a projekt mappáját a XAMPP `htdocs` könyvtárába, például:
C:\xampp\htdocs\tolkien-bibliography

## 3. Az adatbázis létrehozása

Nyisd meg a phpMyAdmin felületét, majd hozz létre egy:
tolkien_bibliography nevű adatbázist.

Ezután importáld a projekt gyökerében található:
tolkien_bibliography.sql fájlt.

Az SQL fájl létrehozza a szükséges `books` és `users` táblákat, valamint
tartalmazza a projekt indulásához szükséges adatokat.

## 4. Az adatbázis-kapcsolat beállítása

Nyisd meg: includes/db.php és állítsd be a saját XAMPP/MariaDB környezetednek megfelelő
adatbázis-felhasználót és jelszót.

Példa:
$host = 'localhost';
$db_name = 'tolkien_bibliography';
$username = 'AZ_ADATBÁZIS_FELHASZNÁLÓNEVE';
$password = 'AZ_ADATBÁZIS_JELSZAVA';


A repositoryban nem szerepel valódi személyes vagy környezeti
adatbázisjelszó.

## 5. Az alkalmazás indítása

Böngészőből nyisd meg a projektet: http://localhost/tolkien-bibliography/
A pontos URL az Apache konfigurációjától függ.

------------------------------------------------------------------------

# Telepítés és futtatás Debian + LAMP környezetben

A projekt végleges tesztelési környezetét Debian GNU/Linux alatt,
VirtualBox virtuális gépen alakítottam ki.

## 1. A rendszer frissítése

sudo apt-get update
sudo apt-get upgrade

## 2. Apache telepítése

sudo apt-get install apache2

## 3. PHP telepítése

sudo apt-get install php php-common

## 4. MariaDB telepítése

sudo apt-get install mariadb-server

## 5. PHP--MariaDB kapcsolat telepítése

sudo apt-get install php-mysql

## 6. Apache újraindítása

sudo systemctl restart apache2

## 7. A projekt elhelyezése

A projekt fájljait az Apache által kiszolgált dokumentumkönyvtárba kell
elhelyezni. A pontos elérési út a használt Apache virtual host
konfigurációjától függ.

## 8. Az adatbázis létrehozása és importálása

Hozd létre a:
tolkien_bibliography nevű MariaDB adatbázist, majd importáld a:
tolkien_bibliography.sql fájlt.
Ez elvégezhető phpMyAdmin segítségével vagy MariaDB parancssorból.

## 9. Az adatbázis-kapcsolat beállítása

A projekt az includes/db.php fájljában állítsd be a Debian rendszeren létrehozott MariaDB-felhasználó
adatait.

Például:
$host = 'localhost';
$db_name = 'tolkien_bibliography';
$username = 'AZ_ADATBÁZIS_FELHASZNÁLÓNEVE';
$password = 'AZ_ADATBÁZIS_JELSZAVA';

------------------------------------------------------------------------

# HTTPS és saját SSL/TLS-tanúsítvány beállítása Debian alatt

A projekt helyi teszteléséhez saját SSL/TLS-tanúsítványt hoztam létre
OpenSSL segítségével. A tanúsítvány a tolkien-bibliography.hu domainnévhez készült.

A következő lépések a helyi tesztelési környezet kialakítását
szolgálják. A tanúsítvány nem nyilvánosan hitelesített tanúsítvány.

## 1. A hosts fájl beállítása

A kliensgépen a `tolkien-bibliography.hu` domainnevet a Debian virtuális
gép IP-címére kell irányítani.

Windows alatt a hosts fájl helye:
C:\Windows\System32\drivers\etc\hosts

Például:
192.168.x.x    tolkien-bibliography.hu
A pontos IP-cím a virtuális gép hálózati beállításától függ.

## 2. Tanúsítványkönyvtár létrehozása

sudo mkdir -p /etc/ssl/localcerts/tolkien-bibliography.hu

## 3. Saját tanúsítvány létrehozása

sudo openssl req -new -x509 -days 365 -noenc \
-out /etc/ssl/localcerts/tolkien-bibliography.hu/cert.pem \
-keyout /etc/ssl/localcerts/tolkien-bibliography.hu/privkey.pem \
-subj "/C=HU/ST=Szabolcs-Szatmar-Bereg/L=Nyiregyhaza/O=J.R.R. Tolkien Bibliográfia/OU=Informatika/CN=tolkien-bibliography.hu" \
-addext "subjectAltName = DNS:tolkien-bibliography.hu"

## 4. A tanúsítványfájlok jogosultságainak beállítása

sudo chmod 600 /etc/ssl/localcerts/tolkien-bibliography.hu/*.pem

A tanúsítvány ellenőrzése:
sudo openssl x509 \
-in /etc/ssl/localcerts/tolkien-bibliography.hu/cert.pem \
-noout -text

## 5. Apache HTTPS virtual host

Hozz létre egy HTTPS virtual host konfigurációt az Apache számára,
például:
/etc/apache2/sites-available/tolkien-bibliography.hu-ssl.conf

A konfigurációban a projekt dokumentumgyökerét és a tanúsítványfájlokat
kell megadni.

A lényeges beállítások:
ServerName tolkien-bibliography.hu

SSLCertificateFile /etc/ssl/localcerts/tolkien-bibliography.hu/cert.pem
SSLCertificateKeyFile /etc/ssl/localcerts/tolkien-bibliography.hu/privkey.pem

## 6. SSL modul és virtual host engedélyezése

sudo a2ensite tolkien-bibliography.hu-ssl
sudo a2enmod ssl

## 7. HTTP → HTTPS átirányítás

A HTTP virtual host konfigurációjában az átirányítás például az alábbi
módon állítható be:
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [R=301,L]

Ehhez engedélyezni kell a rewrite modult:
sudo a2enmod rewrite

## 8. Apache konfiguráció ellenőrzése

sudo apache2ctl configtest

Ha a konfiguráció rendben van, indítsd újra az Apache-ot:

sudo systemctl reload apache2
sudo systemctl restart apache2

## 9. A tanúsítvány megbízhatóként történő importálása

Mivel a tanúsítvány helyi teszteléshez készült, a kliensgépen a
tanúsítványt a böngésző megbízható tanúsítványtárába kell importálni.

Windows és Chrome esetén a tanúsítvány a Windows tanúsítványkezelőjén
keresztül importálható a megbízható legfelső szintű
hitelesítésszolgáltatók közé.

Firefox esetén a tanúsítvány a böngésző saját tanúsítványkezelőjén
keresztül importálható, és engedélyezhető a webhelyek azonosítására.

A böngésző újraindítása után az alkalmazás az alábbi címen érhető el:

https://tolkien-bibliography.hu/

------------------------------------------------------------------------

# Az alkalmazás használata

## Publikus felület

A főoldalon a könyvek kártyás elrendezésben jelennek meg.

A keresőmező segítségével cím alapján lehet keresni. A
kategóriaválasztóval a könyvek kategória szerint szűrhetők.

Egy könyvre kattintva megnyitható a részletes adatlapja.

A keresés és kategóriaszűrés a már betöltött könyvkártyákon,
kliensoldali JavaScript segítségével történik.

## Adminisztrációs felület

Az adminisztrációs felület az alábbi útvonalon érhető el:
/admin/login.php

A projekt SQL fájlja tartalmaz egy teszt adminisztrátori felhasználót:

Felhasználónév: admin
Jelszó: password

A tesztfelhasználó kizárólag a projekt helyi futtatásának és
bemutatásának megkönnyítését szolgálja. Éles vagy nyilvánosan elérhető
környezetben a jelszó módosítása szükséges.

Sikeres bejelentkezés után elérhető a vezérlőpult, ahol a könyvek
hozzáadhatók, módosíthatók és törölhetők.

------------------------------------------------------------------------

# Adatbázis

Az alkalmazás két fő adatbázistáblát használ:

-   `books` -- a könyvek bibliográfiai adatait tartalmazza;
-   `users` -- az adminisztrációs felület felhasználói adatait
    tartalmazza.

Az adatbázis szerkezetét és a kezdő adatokat a:
tolkien_bibliography.sql fájl tartalmazza.

------------------------------------------------------------------------

# Megjegyzés

A projekt egy szakdolgozati célból készült bibliográfiai webalkalmazás.
Elsődleges célja a Tolkienhez kapcsolódó könyvek böngészhető formában
történő bemutatása és adminisztrációja, nem pedig online könyvvásárlás
biztosítása.

A Debian + LAMP + HTTPS környezet a projekt végleges teszteléséhez
használt környezetet tükrözi, míg az XAMPP környezet egyszerűbb helyi
fejlesztési és kipróbálási lehetőséget biztosít.
