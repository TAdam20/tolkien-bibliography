# J.R.R. Tolkien Bibliográfiai Webalkalmazás

Ez a projekt egy szakdolgozat keretében készült webalkalmazás, amelynek célja J.R.R. Tolkien Gyűrűk Ura univerzumához (Középfölde) kapcsolódó irodalmi művek rendszerezése és bemutatása. A rendszer lehetővé teszi a könyvek böngészését, keresését, valamint egy adminisztrációs felületen keresztüli karbantartását.

### Publikus felület (Látogatók)
- Könyvek listázása: Reszponzív, kártyás elrendezésben.
- Keresés és Szűrés: Azonnali, JavaScript alapú keresés cím alapján és szűrés kategóriák szerint.
- Részletes adatlap: Az egyes könyvek borítójának, kiadási adatainak és fülszövegének megjelenítése.
- Reszponzivitás: Mobilra és asztali gépre optimalizált megjelenés.

### Adminisztrációs felület
- Biztonságos belépés: Jelszóval védett felület.
- Vezérlőpult (Dashboard): A könyvek áttekintése táblázatos formában.
- CRUD Műveletek:
  - Új könyv hozzáadása (Képfeltöltéssel).
  - Meglévő könyv adatainak szerkesztése.
  - Könyv törlése (Biztonsági megerősítő ablakkal).

## Technológiák

A projekt a klasszikus LAMP (Linux/Windows, Apache, MySQL, PHP) technológiai stackre épül:

- Frontend: HTML5, CSS3 (Flexbox, Grid), JavaScript (ES6)
- Backend: PHP 8.x (PDO adatbázis kapcsolat)
- Adatbázis: MySQL
- Fejlesztői környezet: XAMPP, Visual Studio Code

## Telepítés és Futtatás (XAMPP)
 
1. Fájlok másolása:
   Másold a projekt mappáját (`tolkien-bibliography`) a XAMPP `htdocs` könyvtárába (pl.: `C:\xampp\htdocs\tolkien-bibliography`).

2. Adatbázis létrehozása:
   - Nyisd meg a phpMyAdmin-t (`http://localhost:8080/phpmyadmin`).
   - Hozz létre egy új adatbázist `tolkien_bibliography` néven (UTF-8 hungarian illesztéssel).
   - Importáld be a `database.sql` fájlt (vagy futtasd le az SQL parancsokat).

3. Konfiguráció:
   Ellenőrizd a `includes/db.php` fájlt. Ha XAMPP alapbeállítást használsz, a következőket kell tartalmaznia:
   ```php
   $host = 'localhost'
   $db_name = 'tolkien_bibliography';
   $username = 'root';
   $password = '';